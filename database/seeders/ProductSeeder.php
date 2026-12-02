<?php
namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['baby', 'طقم مواليد مطرز (بالاسم)', 'تطريز يدوي بالاسم وورود، قطن ناعم ودانتيل.', 1500],
            ['baby', 'طاقية وبيبي بالتطريز اليدوي', 'تصميم رقيق بشريطة وورود، يتفصّل حسب طلبك.', 700],
            ['handkerchief', 'منديل كتب كتاب ساتان', 'ساتان مطرز بالاسم والتاريخ، اختيار اللون.', 350],
            ['handkerchief', 'منديل كتب كتاب دانتيل', 'دانتيل بتطريز يدوي وحواف مشغولة.', 450],
            ['handkerchief', 'منديل كتب كتاب بالخرز', 'خرز ولؤلؤ، بيتفصل حسب الطلب.', 600],
            ['slippers', 'سلوبت أطفال قطن', 'ناعم ومريح، مقاسات 20 إلى 30.', 120],
            ['slippers', 'سلوبت أطفال بشكل حيوان', 'أرنب أو دبدوب، كروشيه يدوي.', 150],
            ['slippers', 'سلوبت أطفال بالاسم', 'مطرز باسم الطفل، اختيار اللون والمقاس.', 170],
        ];
        foreach ($rows as [$c, $n, $d, $p]) {
            Product::firstOrCreate(['name' => $n], ['category' => $c, 'description' => $d, 'price' => $p]);
        }
    }
}
