@extends('layouts.admin', ['pageTitle' => 'Pelacak Anggaran'])

@section('content')
@php use App\Support\Fmt; @endphp
<div class="toolbar">
  @if (count($availableForCreate))
    <button class="btn btn-primary" type="button" data-modal-open="modal-budget-create"><x-icon name="plus" />Buat Anggaran</button>
  @endif
  <form method="GET" action="{{ route('admin.anggaran') }}">
    <label class="inline-field">
      <span>Bulan</span>
      <select name="month" data-auto-submit>
        @foreach ($periods as $key)
          <option value="{{ $key }}" @selected($key === $month)>{{ Fmt::monthLabel($key) }}</option>
        @endforeach
      </select>
    </label>
  </form>
</div>

@if ($items->isNotEmpty())
  <div class="grid grid-3">
    <x-stat-card label="Total Anggaran" :value="Fmt::rupiah($total)" icon="target" tone="blue" />
    <x-stat-card label="Sudah Digunakan" :value="Fmt::rupiah($used)" icon="download" tone="orange" />
    <x-stat-card label="Sisa Anggaran" :value="Fmt::rupiah($total - $used)" icon="check" tone="green" />
  </div>

  <div class="grid grid-3 mt">
    @foreach ($items as $item)
      @php
        $b = $item['budget'];
        $s = $item['status'];
      @endphp
      <article class="card budget budget-{{ $s['level'] }}">
        <div class="row-between">
          <h3>{{ $b->kategori }}</h3>
          <x-budget-note :level="$s['level']" />
        </div>
        <p class="budget-amount"><strong>{{ Fmt::rupiah($s['used']) }}</strong> / {{ Fmt::rupiah($b->nominal) }}</p>
        <x-progress-bar :percent="$s['percent']" :level="$s['level']" />
        <p class="budget-meta">
          <span>{{ $s['percent'] }}% digunakan</span>
          <span>{{ $s['remaining'] >= 0 ? 'Sisa: ' . Fmt::rupiah($s['remaining']) : 'Lebih: ' . Fmt::rupiah(-$s['remaining']) }}</span>
        </p>
        <div class="card-actions">
          <button class="btn btn-secondary btn-sm" type="button" data-modal-open="modal-budget-edit-{{ $b->code }}"><x-icon name="edit" />Ubah</button>
          <button class="btn btn-ghost btn-sm" type="button" data-modal-open="modal-budget-delete-{{ $b->code }}"><x-icon name="trash" />Hapus</button>
        </div>
      </article>
    @endforeach
  </div>
@else
  <x-empty-state message='Belum ada anggaran. Tekan "Buat Anggaran" untuk memulai.' />
@endif

{{-- Modal Buat Anggaran --}}
@if (count($availableForCreate))
  <div class="modal-overlay" id="modal-budget-create" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Buat Anggaran">
      <h2 class="modal-title">Buat Anggaran</h2>
      <form class="form" method="POST" action="{{ route('admin.anggaran.store') }}" novalidate>
        @csrf
        <label class="field">
          <span class="field-label">Kategori anggaran</span>
          <select name="kategori">
            @foreach ($availableForCreate as $cat)
              <option value="{{ $cat }}" @selected(session('open_modal') === 'modal-budget-create' && old('kategori') === $cat)>{{ $cat }}</option>
            @endforeach
          </select>
        </label>
        <label class="field">
          <span class="field-label">Nominal anggaran per bulan (Rp)</span>
          <input type="number" name="nominal" min="1" step="1" inputmode="numeric" value="{{ session('open_modal') === 'modal-budget-create' ? old('nominal') : '' }}" placeholder="0">
        </label>
        @if (session('open_modal') === 'modal-budget-create' && $errors->modal->any())
          <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
        @endif
        <div class="modal-actions">
          <button type="submit" class="btn btn-primary">SIMPAN</button>
          <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
        </div>
      </form>
    </div>
  </div>
@endif

{{-- Modal Ubah & Hapus per Anggaran --}}
@foreach ($items as $item)
  @php
    $b = $item['budget'];
    $editModalId = 'modal-budget-edit-' . $b->code;
    $editCategories = array_values(array_filter($allCategories, fn ($c) => !in_array($c, $takenCategories, true) || $c === $b->kategori));
  @endphp
  <div class="modal-overlay" id="{{ $editModalId }}" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Ubah Anggaran">
      <h2 class="modal-title">Ubah Anggaran</h2>
      <form class="form" method="POST" action="{{ route('admin.anggaran.update', $b->code) }}" novalidate>
        @csrf
        @method('PUT')
        <label class="field">
          <span class="field-label">Kategori anggaran</span>
          <select name="kategori">
            @foreach ($editCategories as $cat)
              <option value="{{ $cat }}" @selected((session('open_modal') === $editModalId ? old('kategori') : $b->kategori) === $cat)>{{ $cat }}</option>
            @endforeach
          </select>
        </label>
        <label class="field">
          <span class="field-label">Nominal anggaran per bulan (Rp)</span>
          <input type="number" name="nominal" min="1" step="1" inputmode="numeric" value="{{ session('open_modal') === $editModalId ? old('nominal') : (int) $b->nominal }}" placeholder="0">
        </label>
        @if (session('open_modal') === $editModalId && $errors->modal->any())
          <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
        @endif
        <div class="modal-actions">
          <button type="submit" class="btn btn-primary">SIMPAN</button>
          <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal-overlay" id="modal-budget-delete-{{ $b->code }}" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Hapus anggaran?">
      <h2 class="modal-title">Hapus anggaran?</h2>
      <div class="modal-body">
        <p class="modal-text">Anggaran ini akan dihapus. Catatan pengeluaran tidak ikut terhapus.</p>
      </div>
      <form method="POST" action="{{ route('admin.anggaran.destroy', $b->code) }}">
        @csrf
        @method('DELETE')
        <div class="modal-actions">
          <button type="submit" class="btn btn-danger">YA, HAPUS</button>
          <button type="button" class="btn btn-secondary" data-modal-close>KEMBALI</button>
        </div>
      </form>
    </div>
  </div>
@endforeach
@endsection
