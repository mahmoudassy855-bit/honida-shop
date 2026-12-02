@extends('layouts.app')
@section('body')
<div class="wrap adm"><h2>دخول لوحة التحكم</h2>
<form method="post" action="{{ route('admin.login') }}" style="max-width:320px">@csrf
<input type="password" name="password" placeholder="كلمة السر" required>
@error('password')<p class="err">{{ $message }}</p>@enderror
<button class="btn">دخول</button></form></div>
@endsection
