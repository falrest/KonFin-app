@extends('layouts.user', ['pageTitle' => 'Riwayat'])

@section('content')
@php
use App\Services\KonveksiService;
use App\Support\Fmt;
@endphp
<h1 class="u-title">Riwayat Hasil Kerja</h1>

<section class="u-card u-wage">
  <span>Upah bulan ini (yang sudah diverifikasi)</span>
  <strong>{{ Fmt::rupiah($myWage['total']) }}</strong>
  <small>{{ Fmt::pcs($myWage['terverifikasi']) }} diterima Admin</small>
</section>

<div class="u-filters" role="group" aria-label="Pilih status">
  @foreach ($filters as $value => $label)
    <a class="u-chip chip-link {{ $filter === $value ? 'is-active' : '' }}" href="{{ $value === '' ? route('user.riwayat') : route('user.riwayat', ['status' => $value]) }}">
      {{ $label }}
    </a>
  @endforeach
</div>

@forelse ($list as $p)
  <article class="u-card u-entry">
    <div class="u-entry-head">
      <span class="u-entry-product"><x-icon :name="$p->produk === 'Topi' ? 'hat' : 'tie'" />{{ $p->produk }}</span>
      <span class="u-entry-date">{{ Fmt::date($p->tanggal) }}</span>
    </div>
    <p class="u-entry-qty">{{ Fmt::pcs($p->jumlah) }} dicatat</p>
    @if (($p->status?->value ?? (string) $p->status) === 'terverifikasi')
      <p class="u-entry-note">Diterima Admin: <strong>{{ Fmt::pcs($p->fisik) }}</strong></p>
    @elseif (($p->status?->value ?? (string) $p->status) === 'ditolak')
      <p class="u-entry-note text-red">{{ $p->alasan ?: 'Ditolak oleh Admin.' }}</p>
    @endif
    @if ($p->catatan)
      <p class="u-entry-note">Catatan: {{ $p->catatan }}</p>
    @endif
    <x-status-badge :status="$p->status" />

    @if (($p->status?->value ?? (string) $p->status) === 'belum_dikirim')
      <div class="u-entry-actions">
        <button class="u-btn u-btn-orange" type="button" data-modal-open="modal-send-{{ $p->code }}"><x-icon name="send" />KIRIM HASIL</button>
        <button class="u-btn u-btn-light" type="button" data-modal-open="modal-delete-{{ $p->code }}"><x-icon name="trash" />HAPUS</button>
      </div>

      <div class="modal-overlay" id="modal-send-{{ $p->code }}" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-label="Kirim hasil kerja?">
          <h2 class="modal-title">Kirim hasil kerja?</h2>
          <div class="modal-body">
            <p class="modal-text u-text">Catatan ini akan dikirim ke Admin untuk diperiksa.</p>
          </div>
          <form method="POST" action="{{ route('user.produksi.send', $p->code) }}">
            @csrf
            <div class="modal-actions">
              <button type="submit" class="btn btn-primary">YA, KIRIM</button>
              <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
            </div>
          </form>
        </div>
      </div>

      <div class="modal-overlay" id="modal-delete-{{ $p->code }}" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-label="Hapus catatan ini?">
          <h2 class="modal-title">Hapus catatan ini?</h2>
          <div class="modal-body">
            <p class="modal-text u-text">Catatan yang belum dikirim akan dihapus.</p>
          </div>
          <form method="POST" action="{{ route('user.produksi.destroy', $p->code) }}">
            @csrf
            @method('DELETE')
            <div class="modal-actions">
              <button type="submit" class="btn btn-danger">YA, HAPUS</button>
              <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
            </div>
          </form>
        </div>
      </div>
    @endif
  </article>
@empty
  <x-empty-state message="Belum ada catatan." />
@endforelse
@endsection
