@extends('layouts.app')
@section('body')
<header class="top"><div class="wrap bar">
  <a class="logo" href="#top"><img src="{{ asset('img/logo.png') }}" alt="" class="logoimg" onerror="this.remove()"><span>{{ config('shop.name') }}</span></a>
  <nav><a href="#products">المنتجات</a><a href="#booking">طريقة الحجز</a><a href="#about">عنّا</a><a href="#contact">تواصل</a></nav>
  <button class="theme" aria-label="الوضع الداكن / الفاتح"></button>
  <button id="cartBtn" class="cartbtn" aria-label="السلة">السلة <span id="cartCount">0</span></button>
</div></header>

<section class="hero" id="top"><div class="wrap heroin">
  <p class="eyebrow">HANDMADE EMBROIDERY</p>
  <h1>Designed to make the<br>special things unforgettable</h1>
  <p class="sub">تطريز يدوي بحب: أطقم مواليد، مناديل كتب كتاب وسلوبتات أطفال. كل قطعة بتتفصّل على ذوقك ومناسبتك.</p>
  <div class="cta"><a class="btn" href="#products">شوف الشغل</a><a class="btn ghost" href="#booking">إزاي أحجز؟</a></div>
  <ul class="perks"><li>شغل يدوي 100%</li><li>تصميم حسب الطلب</li><li>شحن لكل المحافظات</li></ul>
</div></section>

<section id="products" class="wrap sec">
  <h2 class="title">المنتجات</h2>
  <div class="filters" role="tablist">
    <button data-f="all" class="on">الكل</button>
    <button data-f="baby">أطقم مواليد</button>
    <button data-f="handkerchief">مناديل كتب كتاب</button>
    <button data-f="slippers">سلوبتات أطفال</button>
  </div>
  <div id="grid" class="grid"></div>
  <p id="empty" class="muted center" hidden>لا توجد منتجات في هذا القسم حاليًا.</p>
</section>

<section id="booking" class="wrap sec">
  <h2 class="title">طريقة الحجز</h2>
  <div class="steps">
    <div><b>1</b><p>اختار المنتج أو ابعتلنا صورة التصميم اللي نفسك فيه</p></div>
    <div><b>2</b><p>اكتب تاريخ المناسبة واسم الطفل أو العروسين</p></div>
    <div><b>3</b><p>هنحدد معاكي تكلفة الشحن ومدة التوصيل حسب مكانك</p></div>
  </div>
  <p class="note center">يُفضّل حجز الأوردر قبل المناسبة بـ 40 يوم على الأقل.</p>
</section>

<section id="about" class="wrap sec about">
  <h2 class="title">عنّا</h2>
  <p>Honida | Handmade Embroidery by Hend Assi. Based in Egypt. كل قطعة بتتطرز بإيد صاحبتها بخامات ناعمة وتفاصيل بتفضل في الذكرى.</p>
</section>

<section id="contact" class="wrap sec about">
  <h2 class="title">تواصل</h2>
  <p>
    <a class="btn" href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener">واتساب</a>
    <a class="btn ghost" href="https://instagram.com/{{ config('shop.instagram') }}" target="_blank" rel="noopener">Instagram</a>
  </p>
</section>
<footer>© {{ date('Y') }} {{ config('shop.name') }} · Handmade Embroidery</footer>

<a class="wafab" href="https://wa.me/{{ config('shop.whatsapp') }}" target="_blank" rel="noopener" aria-label="واتساب">واتساب</a>
<div id="toast" class="toast" hidden></div>

<aside id="cart" class="cart" hidden aria-modal="true" role="dialog"><div class="cartin">
  <button id="closeCart" class="x" aria-label="إغلاق">×</button>
  <h3>سلة الطلبات</h3>
  <div id="items"></div>
  <p class="total">الإجمالي: <b id="total">0</b> {{ config('shop.currency') }}</p>
  <p class="muted">الشحن بيتحدد بعد تأكيد الطلب حسب مكانك.</p>
  <form id="orderForm" novalidate>
    <input name="name" placeholder="الاسم" required autocomplete="name">
    <input name="phone" placeholder="رقم الموبايل (واتساب)" required inputmode="tel" autocomplete="tel">
    <input name="address" placeholder="العنوان / المحافظة" required autocomplete="street-address">
    <label class="lbl" for="occ">تاريخ المناسبة (لو في)</label>
    <input id="occ" type="date" name="occasion_date">
    <label class="lbl" for="ref">صورة التصميم (اختياري)</label>
    <input id="ref" type="file" name="reference_image" accept="image/*">
    <textarea name="notes" placeholder="ملاحظات (اللون، الاسم المطلوب تطريزه، المقاس)" rows="3"></textarea>
    <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
    <button class="btn block" type="submit" id="submitBtn">ابعت الطلب</button>
    <p id="msg" role="status"></p>
  </form>
</div></aside>
<script>window.CUR=@json(config('shop.currency'));window.PRODUCTS=@json($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);window.ORDER_URL=@json(route('order'));</script>
<script src="{{ asset('js/shop.js') }}"></script>
@endsection
