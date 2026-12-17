@extends('layouts.user', ['pageTitle' => 'Beranda'])

@section('content')
@php use App\Support\Fmt; @endphp
<h1 class="u-title">Halo, {{ Fmt::firstName($user->name) }}</h1>
<p class="u-sub">{{ Fmt::dateLong($today) }}</p>

<section class="u-card">
  <h2>Hasil Kerja Hari Ini</h2>
  <div class="u-today">
    <div><x-icon name="hat" /><span>Topi</span><strong>{{ Fmt::pcs($topiToday) }}</strong></div>
    <div><x-icon name="tie" /><span>Dasi</span><strong>{{ Fmt::pcs($dasiToday) }}</strong></div>
  </div>
</section>

<section class="u-card">
  <h2>Status Pengiriman</h2>
  <ul class="u-status">
    <li class="tone-gray"><x-icon name="clock" /><span>Belum dikirim</span><strong>{{ $drafts }}</strong></li>
    <li class="tone-orange"><x-icon name="clock" /><span>Menunggu verifikasi</span><strong>{{ $pending }}</strong></li>
    <li class="tone-green"><x-icon name="check" /><span>Terverifikasi bulan ini</span><strong>{{ $verifiedMonth }}</strong></li>
    @if ($rejectedMonth > 0)
      <li class="tone-red"><x-icon name="x" /><span>Ditolak bulan ini</span><strong>{{ $rejectedMonth }}</strong></li>
    @endif
  </ul>
</section>

<div class="u-actions">
  <a class="u-btn u-btn-primary" href="{{ route('user.hasil-kerja') }}"><x-icon name="plus" />CATAT HASIL KERJA</a>
  @if ($drafts > 0)
    <button class="u-btn u-btn-orange" type="button" data-modal-open="modal-send-drafts"><x-icon name="send" />KIRIM HASIL ({{ $drafts }})</button>
  @endif
  <a class="u-btn u-btn-light" href="{{ route('user.riwayat') }}"><x-icon name="history" />RIWAYAT HASIL KERJA</a>
</div>

@if ($drafts > 0)
  <div class="modal-overlay" id="modal-send-drafts" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Kirim hasil kerja?">
      <h2 class="modal-title">Kirim hasil kerja?</h2>
      <div class="modal-body">
        <p class="modal-text u-text">Semua hasil kerja yang belum dikirim akan dikirim ke Admin untuk diperiksa.</p>
      </div>
      <form method="POST" action="{{ route('user.produksi.send-drafts') }}">
        @csrf
        <div class="modal-actions">
          <button type="submit" class="btn btn-primary">YA, KIRIM</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>
@endif
@endsection
