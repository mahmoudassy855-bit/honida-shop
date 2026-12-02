@extends('layouts.admin')
@section('body')
<div id="alertbar" class="alertbar" hidden></div>
<div class="toolbar">
  <h2>الطلبات</h2>
  <button id="soundBtn" class="btn">فعّل تنبيه الصوت</button>
</div>
<div class="stats">
  <div><span>{{ $stats['new'] }}</span>طلبات جديدة</div>
  <div><span>{{ $stats['today'] }}</span>طلبات النهارده</div>
  <div><span>{{ $stats['all'] }}</span>كل الطلبات</div>
  <div><span>{{ number_format($stats['revenue']) }}</span>إيراد الطلبات المكتملة ({{ config('shop.currency') }})</div>
</div>
<div class="filters">
  <a href="{{ route('admin.orders') }}"><button class="{{ !$filter ? 'on' : '' }}">الكل</button></a>
  <a href="{{ route('admin.orders', ['status'=>'new']) }}"><button class="{{ $filter==='new' ? 'on' : '' }}">جديد</button></a>
  <a href="{{ route('admin.orders', ['status'=>'done']) }}"><button class="{{ $filter==='done' ? 'on' : '' }}">تم</button></a>
  <a href="{{ route('admin.orders', ['status'=>'cancelled']) }}"><button class="{{ $filter==='cancelled' ? 'on' : '' }}">ملغي</button></a>
</div>
@forelse($orders as $o)
<div class="order st-{{ $o->status }}">
  <div class="ohead"><b>#{{ $o->id }} {{ $o->name }}</b>
    <a href="tel:{{ $o->phone }}">{{ $o->phone }}</a>
    <a href="https://wa.me/{{ $o->whatsapp }}" target="_blank">واتساب</a>
    <span class="muted">{{ $o->created_at->format('Y-m-d H:i') }}</span></div>
  <div>{{ $o->address }}</div>
  <ul>@foreach($o->items as $i)<li>{{ $i['name'] }} × {{ $i['qty'] }}</li>@endforeach</ul>
  @if($o->occasion_date)<div>تاريخ المناسبة: {{ $o->occasion_date->format('Y-m-d') }}</div>@endif
  @if($o->reference_image)<div><a href="{{ asset('storage/'.$o->reference_image) }}" target="_blank">صورة التصميم</a></div>@endif
  @if($o->notes)<div><i>{{ $o->notes }}</i></div>@endif
  <div class="ofoot"><b>الإجمالي: {{ $o->total }} {{ config('shop.currency') }}</b>
    <form method="post" action="{{ route('admin.orders.status', $o) }}">@csrf
      <select name="status" onchange="this.form.submit()">
        @foreach(['new'=>'جديد','done'=>'تم','cancelled'=>'ملغي'] as $k=>$v)
        <option value="{{ $k }}" @selected($o->status===$k)>{{ $v }}</option>@endforeach
      </select></form></div>
</div>
@empty
<p class="muted">لا توجد طلبات.</p>
@endforelse
@endsection
@push('scripts')
<script>
(function(){
  var last={{ $lastId }}, soundOn=localStorage.getItem('sound')==='1', ctx=null, baseTitle=document.title;
  var btn=document.getElementById('soundBtn'), bar=document.getElementById('alertbar');
  function beep(){
    try{ctx=ctx||new (window.AudioContext||window.webkitAudioContext)();
      [0,0.25,0.5].forEach(function(t,i){var o=ctx.createOscillator(),g=ctx.createGain();
        o.frequency.value=i==2?1046:784;o.connect(g);g.connect(ctx.destination);
        g.gain.setValueAtTime(0.0001,ctx.currentTime+t);g.gain.exponentialRampToValueAtTime(0.4,ctx.currentTime+t+0.02);
        g.gain.exponentialRampToValueAtTime(0.0001,ctx.currentTime+t+0.22);o.start(ctx.currentTime+t);o.stop(ctx.currentTime+t+0.25)})}catch(e){}
  }
  function label(){btn.textContent=soundOn?'التنبيه شغال':'فعّل تنبيه الصوت'}
  btn.onclick=function(){soundOn=!soundOn;localStorage.setItem('sound',soundOn?'1':'0');
    if(soundOn){beep();if('Notification' in window&&Notification.permission==='default')Notification.requestPermission()}label()};
  label();
  function tick(){
    fetch('{{ route('admin.poll') }}?after='+last,{headers:{'Accept':'application/json'}}).then(r=>r.json()).then(function(j){
      if(j.count>0){
        last=j.last;
        bar.hidden=false;bar.textContent='طلب جديد! '+j.orders.map(o=>'#'+o.id+' '+o.name).join('، ')+' (اضغط لتحديث الصفحة)';
        bar.onclick=function(){location.reload()};
        document.title='('+j.pending+') طلب جديد';
        if(soundOn)beep();
        if('Notification' in window&&Notification.permission==='granted'){new Notification('طلب جديد',{body:j.orders[0].name+' - '+j.orders[0].total})}
      }
    }).catch(function(){});
  }
  setInterval(tick,15000);
})();
</script>
@endpush
