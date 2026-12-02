<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', config('shop.name'))</title>
<meta name="description" content="Honida | Handmade Embroidery. تطريز يدوي: أطقم مواليد، مناديل كتب كتاب وسلوبتات أطفال.">
<meta property="og:title" content="{{ config('shop.name') }}">
<meta property="og:description" content="Handmade Embroidery by Hend Assi">
<meta property="og:image" content="{{ asset('img/logo.png') }}">
<link rel="icon" href="{{ asset('img/logo.png') }}">
<script>(function(){var t=localStorage.getItem("theme")||(matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light");document.documentElement.dataset.theme=t})()</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Playfair+Display:wght@400;500&display=swap">
<link rel="stylesheet" href="{{ asset('css/honida.css') }}">
</head>
<body>
@yield('body')
<script>function toggleTheme(){var d=document.documentElement,n=d.dataset.theme==="dark"?"light":"dark";d.dataset.theme=n;localStorage.setItem("theme",n);document.querySelectorAll(".theme").forEach(b=>b.textContent=n==="dark"?"☀":"☾")}document.querySelectorAll(".theme").forEach(b=>{b.textContent=document.documentElement.dataset.theme==="dark"?"☀":"☾";b.onclick=toggleTheme})</script>
</body></html>
