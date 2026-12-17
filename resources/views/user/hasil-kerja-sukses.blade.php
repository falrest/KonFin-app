@extends('layouts.user', ['pageTitle' => 'Catat Hasil Kerja'])

@section('content')
@php
use App\Services\KonveksiService;
use App\Support\Fmt;
$sent = ($entry->status?->value ?? (string) $entry->status) === 'menunggu';
@endphp
<section class="u-card u-success">
  <span class="u-success-icon"><x-icon name="check" /></span>
  <h1>Data hasil kerja berhasil dicatat.</h1>
  <p class="u-big"><x-icon :name="$entry->produk === 'Topi' ? 'hat' : 'tie'" />{{ Fmt::pcs($entry->jumlah) }} {{ $entry->produk }}</p>
  <x-status-badge :status="$entry->status" :label-override="$sent ? 'Menunggu Verifikasi Admin' : null" />
  <p class="u-text">{{ $sent ? 'Admin akan memeriksa barang Anda.' : 'Jangan lupa tekan "Kirim Hasil" nanti agar diperiksa Admin.' }}</p>
</section>

<div class="u-actions">
  <a class="u-btn u-btn-primary" href="{{ route('user.hasil-kerja') }}"><x-icon name="plus" />CATAT LAGI</a>
  <a class="u-btn u-btn-light" href="{{ route('user.dashboard') }}"><x-icon name="home" />KEMBALI KE BERANDA</a>
</div>
@endsection
