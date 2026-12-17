@extends('layouts.base')

@section('bodyClass', 'admin-body')
@section('title', ($pageTitle ?? 'Dashboard') . ' - KonveksiFin')

@section('body')
@php
$menu = [
    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
    ['route' => 'admin.kas', 'label' => 'Buku Kas', 'icon' => 'wallet'],
    ['route' => 'admin.anggaran', 'label' => 'Anggaran', 'icon' => 'target'],
    ['route' => 'admin.produksi', 'label' => 'Produksi', 'icon' => 'box'],
    ['route' => 'admin.verifikasi', 'label' => 'Verifikasi', 'icon' => 'check'],
    ['route' => 'admin.gaji', 'label' => 'Rekap Gaji', 'icon' => 'money'],
    ['route' => 'admin.karyawan', 'label' => 'Karyawan', 'icon' => 'users'],
    ['route' => 'admin.laporan', 'label' => 'Laporan', 'icon' => 'report'],
    ['route' => 'admin.pengaturan', 'label' => 'Pengaturan', 'icon' => 'settings'],
];
@endphp
<div class="layout">
  <aside class="sidebar" id="sidebar" aria-label="Menu Admin">
    <div class="sidebar-head">
      <span class="logo logo-light"><x-icon name="shield" />KonveksiFin</span>
    </div>
    <nav class="sidebar-nav">
      @foreach ($menu as $item)
        @php $active = request()->routeIs($item['route'] . '*'); @endphp
        <a class="nav-link {{ $active ? 'is-active' : '' }}" href="{{ route($item['route']) }}" @if ($active) aria-current="page" @endif>
          <x-icon :name="$item['icon']" />
          <span>{{ $item['label'] }}</span>
          @if ($item['route'] === 'admin.verifikasi' && ($pendingVerifikasiCount ?? 0) > 0)
            <span class="nav-dot" aria-label="ada yang menunggu"></span>
          @endif
        </a>
      @endforeach
    </nav>
    <div class="sidebar-foot">
      <p class="sidebar-user"><x-icon name="user" /><span>{{ auth()->user()->name }}</span></p>
      <button class="nav-link nav-button" type="button" data-modal-open="modal-logout"><x-icon name="logout" /><span>Keluar</span></button>
    </div>
  </aside>

  <div class="scrim" id="scrim"></div>

  <div class="main-wrap">
    <header class="topbar">
      <button class="icon-btn menu-btn" type="button" id="menuBtn" aria-label="Buka menu"><x-icon name="menu" /></button>
      <h1 class="page-title">{{ $pageTitle ?? 'Dashboard' }}</h1>
    </header>
    <main class="content" id="content">
      @yield('content')
    </main>
  </div>
</div>
@endsection
