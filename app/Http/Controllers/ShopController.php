<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $products = Product::where('active', true)->latest()->get()
            ->map(fn ($p) => [
                'id' => $p->id, 'category' => $p->category, 'name' => $p->name,
                'description' => $p->description, 'price' => $p->price, 'image' => $p->image_url,
            ]);
        return view('home', ['products' => $products]);
    }

    public function order(Request $request)
    {
        // honeypot
        if ($request->filled('website')) {
            return response()->json(['ok' => false], 422);
        }
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:300',
            'notes' => 'nullable|string|max:1000',
            'occasion_date' => 'nullable|date|after_or_equal:today',
            'reference_image' => 'nullable|image|max:5120',
            'items' => 'required|json',
        ]);
        $items = json_decode($data['items'], true);
        if (! is_array($items) || ! $items) {
            return response()->json(['ok' => false, 'error' => 'السلة فاضية'], 422);
        }
        $items = collect($items)->map(fn ($i) => ['id' => (int) ($i['id'] ?? 0), 'qty' => max(1, min(50, (int) ($i['qty'] ?? 1)))])->all();

        // prices come from the database, never from the browser
        $products = Product::whereIn('id', collect($items)->pluck('id'))
            ->where('active', true)->get()->keyBy('id');
        $lines = []; $total = 0;
        foreach ($items as $it) {
            $p = $products->get($it['id']);
            if (! $p) continue;
            $lines[] = ['id' => $p->id, 'name' => $p->name, 'qty' => $it['qty'], 'price' => $p->price];
            $total += $p->price * $it['qty'];
        }
        if (! $lines) {
            return response()->json(['ok' => false, 'error' => 'السلة فاضية'], 422);
        }
        $order = Order::create([
            'name' => $data['name'], 'phone' => $data['phone'], 'address' => $data['address'],
            'notes' => $data['notes'] ?? null, 'occasion_date' => $data['occasion_date'] ?? null,
            'reference_image' => $request->hasFile('reference_image') ? $request->file('reference_image')->store('references', 'public') : null, 'items' => $lines, 'total' => $total,
        ]);
        return response()->json(['ok' => true, 'id' => $order->id]);
    }
}
