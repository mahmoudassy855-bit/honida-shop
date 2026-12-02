<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>لوحة التحكم | {{ config('shop.name') }}</title>
<script>(function(){var t=localStorage.getItem("theme")||(matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light");document.documentElement.dataset.theme=t})()</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap">
<link rel="stylesheet" href="{{ asset('css/honida.css') }}">
</head>
<body class="adm">
<header class="top"><div class="wrap bar">
  <span class="logo">لوحة التحكم</span>
  <nav><a href="{{ route('admin.orders') }}">الطلبات</a><a href="{{ route('admin.products') }}">المنتجات</a><a href="{{ route('home') }}" target="_blank">الموقع</a></nav>
  <button class="theme" aria-label="theme"></button>
  <form method="post" action="{{ route('admin.logout') }}" style="margin:0">@csrf<button class="btn">خروج</button></form>
</div></header>
<main class="wrap">@yield('body')</main>
<script>function toggleTheme(){var d=document.documentElement,n=d.dataset.theme==="dark"?"light":"dark";d.dataset.theme=n;localStorage.setItem("theme",n);document.querySelectorAll(".theme").forEach(b=>b.textContent=n==="dark"?"☀":"☾")}document.querySelectorAll(".theme").forEach(b=>{b.textContent=document.documentElement.dataset.theme==="dark"?"☀":"☾";b.onclick=toggleTheme})</script>
@stack('scripts')
</body></html>
