@extends('layouts.optifit-user')
@section('title', 'المفضلة | OptiFit  ')
@section('eyebrow', 'USER / FAVORITES')
@section('page-heading', 'النوادي المفضلة')
@section('content')
<section class="apx-page-hero"><div><span class="apx-eyebrow">SAVED FOR LATER</span><h1>نواديك <em>المحفوظة.</em></h1>
</div></section>
@if($gyms->isEmpty())<section class="apx-panel apx-empty"><svg><use href="#apx-heart"/></svg><h2>المفضلة فارغة</h2><a class="apx-primary" href="{{ route('gyms.index') }}">استكشف النوادي</a></section>@else<div class="apx-cards">@foreach($gyms as $gym)<article class="apx-gym-tile"><div class="apx-tile-media"><img src="{{ $gym->primaryImageUrl() }}" alt="صورة {{ $gym->gym_name }}" onerror="this.onerror=null;this.src='{{ asset('assets/gym-card.webp') }}'"></div><div class="apx-tile-body"><span class="apx-eyebrow">{{ $gym->city }}</span><h2>{{ $gym->gym_name }}</h2><p>{{ \Illuminate\Support\Str::limit($gym->description ?: 'لا يوجد وصف.',100) }}</p><div class="apx-tile-footer"><a class="apx-primary" href="{{ route('gyms.show',$gym) }}">التفاصيل</a><form method="POST" action="{{ route('favorites.destroy',$gym) }}">@csrf @method('DELETE')<button class="apx-danger" type="submit">إزالة</button></form></div></div></article>@endforeach</div>@endif
@endsection
