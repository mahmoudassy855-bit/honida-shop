<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function loginForm() { return view('admin.login'); }

    public function login(Request $r)
    {
        $pw = (string) config('shop.admin_password');
        if ($pw !== '' && hash_equals($pw, (string) $r->input('password'))) {
            $r->session()->regenerate();
            $r->session()->put('admin', true);
            return redirect()->route('admin.orders');
        }
        return back()->withErrors(['password' => 'كلمة السر غلط']);
    }

    public function logout(Request $r)
    {
        $r->session()->forget('admin');
        return redirect()->route('admin.login');
    }

    public function orders(Request $r)
    {
        $q = Order::latest();
        if (in_array($r->query('status'), ['new', 'done', 'cancelled'], true)) {
            $q->where('status', $r->query('status'));
        }
        $stats = [
            'new' => Order::where('status', 'new')->count(),
            'today' => Order::whereDate('created_at', today())->count(),
            'all' => Order::count(),
            'revenue' => (int) Order::where('status', 'done')->sum('total'),
        ];
        return view('admin.orders', [
            'orders' => $q->get(), 'stats' => $stats,
            'lastId' => (int) Order::max('id'), 'filter' => $r->query('status'),
        ]);
    }

    // polled by the dashboard every 15s to play a sound on new orders
    public function poll(Request $r)
    {
        $after = (int) $r->query('after', 0);
        $new = Order::where('id', '>', $after)->orderBy('id')->get(['id', 'name', 'total']);
        return response()->json([
            'count' => $new->count(), 'last' => (int) ($new->last()->id ?? $after),
            'orders' => $new, 'pending' => Order::where('status', 'new')->count(),
        ]);
    }

    public function productUpdate(Request $r, Product $product)
    {
        $d = $r->validate([
            'category' => 'required|in:baby,handkerchief,slippers',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
        ]);
        if ($r->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $d['image'] = $r->file('image')->store('products', 'public');
        }
        $product->update($d);
        return back()->with('ok', 'تم الحفظ');
    }

    public function orderStatus(Request $r, Order $order)
    {
        $order->update($r->validate(['status' => 'required|in:new,done,cancelled']));
        return back();
    }

    public function products()
    {
        return view('admin.products', ['products' => Product::latest()->get()]);
    }

    public function productStore(Request $r)
    {
        $d = $r->validate([
            'category' => 'required|in:baby,handkerchief,slippers',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
        ]);
        if ($r->hasFile('image')) {
            $d['image'] = $r->file('image')->store('products', 'public');
        }
        Product::create($d);
        return back()->with('ok', 'تمت الإضافة');
    }

    public function productToggle(Product $product)
    {
        $product->update(['active' => ! $product->active]);
        return back();
    }

    public function productDestroy(Product $product)
    {
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return back();
    }
}
