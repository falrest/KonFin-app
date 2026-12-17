@extends('layouts.admin', ['pageTitle' => 'Hasil Produksi'])

@section('content')
@php
use App\Enums\ProductionStatus;
use App\Services\KonveksiService;
use App\Support\Fmt;
@endphp
<div class="grid grid-4">
  <x-stat-card label="Dicatat Karyawan" :value="Fmt::pcs($stats['dicatat'])" icon="book" tone="blue" />
  <x-stat-card label="Terverifikasi (Fisik)" :value="Fmt::pcs($stats['terverifikasi'])" icon="check" tone="green" />
  <x-stat-card label="Menunggu Verifikasi" :value="Fmt::pcs($stats['menunggu'])" icon="clock" tone="orange" />
  <x-stat-card label="Selisih (Dicatat - Fisik)" :value="Fmt::pcs($stats['selisih'])" icon="alert" tone="red" />
</div>

<section class="card mt">
  <form class="filters" method="GET" action="{{ route('admin.produksi') }}">
    <label class="field">
      <span class="field-label">Bulan</span>
      <select name="month" data-auto-submit>
        <option value="" @selected($filters['month'] === '')>Semua bulan</option>
        @foreach ($periods as $key)
          <option value="{{ $key }}" @selected($filters['month'] === $key)>{{ Fmt::monthLabel($key) }}</option>
        @endforeach
      </select>
    </label>
    <label class="field">
      <span class="field-label">Karyawan</span>
      <select name="userId" data-auto-submit>
        <option value="">Semua</option>
        @foreach ($employees as $emp)
          <option value="{{ $emp->id }}" @selected((string) $filters['userId'] === (string) $emp->id)>{{ $emp->name }}</option>
        @endforeach
      </select>
    </label>
    <label class="field">
      <span class="field-label">Produk</span>
      <select name="produk" data-auto-submit>
        <option value="">Semua</option>
        @foreach ($products as $prod)
          <option value="{{ $prod }}" @selected($filters['produk'] === $prod)>{{ $prod }}</option>
        @endforeach
      </select>
    </label>
    <label class="field">
      <span class="field-label">Status</span>
      <select name="status" data-auto-submit>
        <option value="">Semua</option>
        <option value="{{ ProductionStatus::Pending->value }}" @selected($filters['status'] === ProductionStatus::Pending->value)>Menunggu Verifikasi</option>
        <option value="{{ ProductionStatus::Verified->value }}" @selected($filters['status'] === ProductionStatus::Verified->value)>Terverifikasi</option>
        <option value="{{ ProductionStatus::Rejected->value }}" @selected($filters['status'] === ProductionStatus::Rejected->value)>Ditolak</option>
        <option value="{{ ProductionStatus::Draft->value }}" @selected($filters['status'] === ProductionStatus::Draft->value)>Belum Dikirim</option>
      </select>
    </label>
  </form>

  @if ($list->isNotEmpty())
    <div class="table-wrap">
      <table class="table table-stack">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Karyawan</th>
            <th>Produk</th>
            <th class="num">Dicatat</th>
            <th class="num">Fisik</th>
            <th class="num">Selisih</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($list as $p)
            @php $gap = ($p->status?->value ?? (string) $p->status) === 'terverifikasi' ? ($p->jumlah - (int) $p->fisik) : null; @endphp
            <tr>
              <td data-label="Tanggal">{{ Fmt::date($p->tanggal) }}</td>
              <td data-label="Karyawan">{{ $p->user->name }}</td>
              <td data-label="Produk">
                <span class="with-icon">
                  <x-icon :name="$p->produk === 'Topi' ? 'hat' : 'tie'" />
                  {{ $p->produk }}
                </span>
              </td>
              <td data-label="Dicatat" class="num">{{ Fmt::pcs($p->jumlah) }}</td>
              <td data-label="Fisik" class="num">{{ ($p->status?->value ?? (string) $p->status) === 'terverifikasi' ? Fmt::pcs($p->fisik) : '-' }}</td>
              <td data-label="Selisih" class="num">
                @if ($gap === null)
                  -
                @else
                  <span class="{{ $gap > 0 ? 'text-orange' : '' }}">{{ Fmt::pcs($gap) }}</span>
                @endif
              </td>
              <td data-label="Status"><x-status-badge :status="$p->status" /></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <x-empty-state message="Belum ada data produksi untuk filter ini." />
  @endif
</section>
@endsection
