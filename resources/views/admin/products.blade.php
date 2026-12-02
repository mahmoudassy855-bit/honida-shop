@extends('layouts.admin')
@section('body')
<h2>المنتجات</h2>
@if(session('ok'))<p class="flash">{{ session('ok') }}</p>@endif
@if($errors->any())<p class="err">{{ $errors->first() }}</p>@endif
<div class="order"><b>إضافة منتج جديد</b>
<form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">@csrf
 <div class="row">
  <select name="category"><option value="baby">طقم مواليد</option><option value="handkerchief">منديل كتب كتاب</option><option value="slippers">سلوبت أطفال</option></select>
  <input name="name" placeholder="الاسم" required>
  <input name="price" type="number" min="0" placeholder="السعر" required>
  <input name="image" type="file" accept="image/*">
 </div>
 <textarea name="description" placeholder="الوصف" rows="2"></textarea>
 <button class="btn">إضافة</button>
</form></div>
@foreach($products as $p)
<div class="order {{ $p->active ? '' : 'off' }}">
 <form method="post" action="{{ route('admin.products.update', $p) }}" enctype="multipart/form-data">@csrf
  <div class="prow"><img src="{{ $p->image_url }}" width="70" height="70" style="object-fit:cover;border-radius:6px">
  <div class="row" style="flex:1">
   <select name="category">@foreach(['baby'=>'طقم مواليد','handkerchief'=>'منديل كتب كتاب','slippers'=>'سلوبت أطفال'] as $k=>$v)<option value="{{ $k }}" @selected($p->category===$k)>{{ $v }}</option>@endforeach</select>
   <input name="name" value="{{ $p->name }}" required>
   <input name="price" type="number" min="0" value="{{ $p->price }}" required>
   <input name="image" type="file" accept="image/*">
  </div></div>
  <textarea name="description" rows="2">{{ $p->description }}</textarea>
  <button class="btn">حفظ</button>
 </form>
 <div class="ofoot">
  <form method="post" action="{{ route('admin.products.toggle', $p) }}">@csrf<button class="btn ghost">{{ $p->active ? 'ظاهر (اضغط للإخفاء)' : 'مخفي (اضغط للإظهار)' }}</button></form>
  <form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('حذف المنتج؟')">@csrf @method('DELETE')<button class="btn ghost">حذف</button></form>
 </div>
</div>
@endforeach
@endsection
