@extends('layouts.base')

@section('title', 'Masuk - KonveksiFin')
@section('bodyClass', 'login-body')

@section('body')
  <main class="login-card">
    <a class="login-back" href="{{ route('home') }}">&larr; Beranda</a>
    <p class="logo logo-big"><x-icon name="shield" />KonveksiFin</p>
    <p class="tagline">Kelola Keuangan. Validasi Produksi.</p>

    <form id="loginForm" class="form login-form" method="POST" action="{{ route('login.post') }}" novalidate>
      @csrf
      <label class="field">
        <span class="field-label">Email / Username</span>
        <input name="username" value="{{ old('username') }}" autocomplete="username" autocapitalize="none" placeholder="Contoh: karyawan">
      </label>
      <label class="field">
        <span class="field-label">Password</span>
        <input name="password" type="password" autocomplete="current-password" placeholder="Kata sandi">
      </label>
      @if ($errors->any())
        <p class="form-error" id="loginError" role="alert">{{ $errors->first() }}</p>
      @endif
      <button class="btn btn-primary btn-lg btn-block" type="submit">MASUK</button>
    </form>

    <div class="demo">
      <p class="demo-title">Akun demo (tekan untuk mengisi otomatis)</p>
      <div class="demo-list">
        <button type="button" class="demo-item" data-demo-user="admin" data-demo-pass="admin123"><strong>Admin</strong><span>admin / admin123</span></button>
        <button type="button" class="demo-item" data-demo-user="karyawan" data-demo-pass="user123"><strong>Karyawan</strong><span>karyawan / user123</span></button>
      </div>
    </div>
  </main>
@endsection
