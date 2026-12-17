@extends('layouts.user', ['pageTitle' => 'Profil Saya'])

@section('content')
@php use App\Support\Fmt; @endphp
<h1 class="u-title">Profil Saya</h1>

<section class="u-card u-profile">
  <span class="u-avatar"><x-icon name="user" /></span>
  <h2>{{ $user->name }}</h2>
  <p>Karyawan &middot; {{ $user->username }}</p>
</section>

<section class="u-card">
  <h2>Bulan ini</h2>
  <ul class="u-status">
    <li class="tone-green"><x-icon name="check" /><span>Diterima Admin</span><strong>{{ Fmt::pcs($row['terverifikasi']) }}</strong></li>
    <li class="tone-orange"><x-icon name="clock" /><span>Masih menunggu</span><strong>{{ Fmt::pcs($row['menunggu']) }}</strong></li>
  </ul>
</section>

<div class="u-actions">
  <button class="u-btn u-btn-light" type="button" data-modal-open="modal-password"><x-icon name="edit" />UBAH KATA SANDI</button>
  <button class="u-btn u-btn-danger" type="button" data-modal-open="modal-logout"><x-icon name="logout" />KELUAR</button>
</div>

<div class="modal-overlay" id="modal-password" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Ubah kata sandi">
    <h2 class="modal-title">Ubah kata sandi</h2>
    <form class="form" method="POST" action="{{ route('user.profil.password') }}" novalidate>
      @csrf
      <label class="field">
        <span class="field-label">Kata sandi lama</span>
        <input type="password" name="old_password" autocomplete="current-password">
      </label>
      <label class="field">
        <span class="field-label">Kata sandi baru</span>
        <input type="password" name="new_password" autocomplete="new-password">
        <small>Minimal 6 huruf atau angka.</small>
      </label>
      @if (session('open_modal') === 'modal-password' && $errors->modal->any())
        <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
      @endif
      <div class="modal-actions">
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>
@endsection
