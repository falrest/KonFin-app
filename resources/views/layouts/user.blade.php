@extends('layouts.base')

@section('bodyClass', 'user-body')
@section('title', ($pageTitle ?? 'Beranda') . ' - KonveksiFin')

@section('body')
@php
$menu = [
    ['route' => 'user.dashboard', 'label' => 'Beranda', 'icon' => 'home'],
    ['route' => 'user.hasil-kerja', 'label' => 'Hasil Kerja', 'icon' => 'plus'],
    ['route' => 'user.riwayat', 'label' => 'Riwayat', 'icon' => 'history'],
    ['route' => 'user.profil', 'label' => 'Profil', 'icon' => 'user'],
];
@endphp
<header class="u-header">
  <div class="u-bar">
    <span class="logo"><x-icon name="shield" />KonveksiFin</span>
    <span class="u-hello"><x-icon name="user" />{{ \App\Support\Fmt::firstName(auth()->user()->name) }}</span>
  </div>
  <nav class="u-nav" aria-label="Menu Karyawan">
    @foreach ($menu as $item)
      @php $active = request()->routeIs($item['route'] . '*'); @endphp
      <a class="nav-link {{ $active ? 'is-active' : '' }}" href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif>
        <x-icon :name="$item['icon']" />
        <span>{{ $item['label'] }}</span>
      </a>
    @endforeach
  </nav>
</header>
<main class="u-content" id="content">
  @yield('content')
</main>
@endsection
