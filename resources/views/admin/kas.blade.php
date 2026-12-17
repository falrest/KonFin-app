@extends('layouts.admin', ['pageTitle' => 'Buku Kas'])

@section('content')
@php use App\Support\Fmt; @endphp
<div class="toolbar">
  <button class="btn btn-success" type="button" data-modal-open="modal-add-in"><x-icon name="plus" />Catat Pemasukan</button>
  <button class="btn btn-primary" type="button" data-modal-open="modal-add-out"><x-icon name="minus" />Catat Pengeluaran</button>
</div>

<div class="grid grid-3" id="kasStats">
  <x-stat-card label="Saldo Saat Ini" :value="Fmt::rupiah($cash['saldo'])" icon="wallet" tone="blue" />
  <x-stat-card label="Pemasukan" :value="Fmt::rupiah($cash['masuk'])" icon="trend" tone="green" />
  <x-stat-card label="Pengeluaran" :value="Fmt::rupiah($cash['keluar'])" icon="download" tone="orange" />
</div>

<section class="card mt">
  <form class="filters" method="GET" action="{{ route('admin.kas') }}">
    <label class="field">
      <span class="field-label">Cari</span>
      <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari keterangan...">
    </label>
    <label class="field">
      <span class="field-label">Jenis</span>
      <select name="jenis" data-auto-submit>
        <option value="">Semua</option>
        <option value="masuk" @selected($filters['jenis'] === 'masuk')>Pemasukan</option>
        <option value="keluar" @selected($filters['jenis'] === 'keluar')>Pengeluaran</option>
      </select>
    </label>
    <label class="field">
      <span class="field-label">Kategori / Sumber</span>
      <select name="label" data-auto-submit>
        <option value="">Semua</option>
        @foreach ($labels as $lbl)
          <option value="{{ $lbl }}" @selected($filters['label'] === $lbl)>{{ $lbl }}</option>
        @endforeach
      </select>
    </label>
    <label class="field">
      <span class="field-label">Dari tanggal</span>
      <input type="date" name="from" value="{{ $filters['from'] }}" data-auto-submit>
    </label>
    <label class="field">
      <span class="field-label">Sampai tanggal</span>
      <input type="date" name="to" value="{{ $filters['to'] }}" data-auto-submit>
    </label>
    <div class="field field-end">
      <div class="btn-row btn-row-start">
        <button class="btn btn-secondary btn-sm" type="submit">Filter</button>
        @if (array_filter($filters))
          <a class="btn btn-ghost btn-sm" href="{{ route('admin.kas') }}">Reset</a>
        @endif
      </div>
    </div>
  </form>

  @if ($transactions->isNotEmpty())
    <div class="table-wrap">
      <table class="table table-stack">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Kategori / Sumber</th>
            <th>Jenis</th>
            <th class="num">Nominal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($transactions as $t)
            @php $txLabel = ($t->jenis?->value ?? $t->jenis) === 'masuk' ? $t->sumber : $t->kategori; @endphp
            <tr>
              <td data-label="Tanggal">{{ Fmt::date($t->tanggal) }}</td>
              <td data-label="Keterangan">{{ $t->keterangan }}</td>
              <td data-label="Kategori / Sumber">{{ $txLabel }}</td>
              <td data-label="Jenis">
                @if (($t->jenis?->value ?? $t->jenis) === 'masuk')
                  <span class="badge badge-green">Pemasukan</span>
                @else
                  <span class="badge badge-orange">Pengeluaran</span>
                @endif
              </td>
              <td data-label="Nominal" class="num">
                <strong class="{{ ($t->jenis?->value ?? $t->jenis) === 'masuk' ? 'text-green' : 'text-orange' }}">
                  {{ ($t->jenis?->value ?? $t->jenis) === 'masuk' ? '+' : '-' }}{{ Fmt::rupiah($t->nominal) }}
                </strong>
              </td>
              <td data-label="" class="actions">
                <button class="icon-btn" type="button" data-modal-open="modal-delete-{{ $t->code }}" aria-label="Hapus transaksi">
                  <x-icon name="trash" />
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <p class="table-foot">{{ $transactions->count() }} transaksi &middot; Pemasukan {{ Fmt::rupiah($filteredSummary['masuk']) }} &middot; Pengeluaran {{ Fmt::rupiah($filteredSummary['keluar']) }}</p>
  @else
    <x-empty-state message="Tidak ada transaksi yang cocok." />
  @endif
</section>

{{-- Modal Catat Pemasukan --}}
<div class="modal-overlay" id="modal-add-in" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Catat Pemasukan">
    <h2 class="modal-title">Catat Pemasukan</h2>
    <form class="form" method="POST" action="{{ route('admin.kas.store') }}" novalidate>
      @csrf
      <input type="hidden" name="jenis" value="masuk">
      <label class="field">
        <span class="field-label">Tanggal</span>
        <input type="date" name="tanggal" value="{{ session('open_modal') === 'modal-add-in' ? old('tanggal', now()->toDateString()) : now()->toDateString() }}">
      </label>
      <label class="field">
        <span class="field-label">Keterangan</span>
        <input name="keterangan" value="{{ session('open_modal') === 'modal-add-in' ? old('keterangan') : '' }}" autocomplete="off" placeholder="Contoh: Pesanan pelanggan">
      </label>
      <label class="field">
        <span class="field-label">Sumber</span>
        <input name="label" list="sumberList" value="{{ session('open_modal') === 'modal-add-in' ? old('label') : '' }}" autocomplete="off" placeholder="Contoh: Pesanan Pelanggan">
        <datalist id="sumberList">
          @foreach ($incomeSources as $src)
            <option value="{{ $src }}"></option>
          @endforeach
        </datalist>
      </label>
      <label class="field">
        <span class="field-label">Nominal (Rp)</span>
        <input type="number" name="nominal" min="1" step="1" inputmode="numeric" value="{{ session('open_modal') === 'modal-add-in' ? old('nominal') : '' }}" placeholder="0">
      </label>
      @if (session('open_modal') === 'modal-add-in' && $errors->modal->any())
        <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
      @endif
      <div class="modal-actions">
        <button type="submit" class="btn btn-success">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Catat Pengeluaran --}}
<div class="modal-overlay" id="modal-add-out" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Catat Pengeluaran">
    <h2 class="modal-title">Catat Pengeluaran</h2>
    <form class="form" method="POST" action="{{ route('admin.kas.store') }}" novalidate>
      @csrf
      <input type="hidden" name="jenis" value="keluar">
      <label class="field">
        <span class="field-label">Tanggal</span>
        <input type="date" name="tanggal" value="{{ session('open_modal') === 'modal-add-out' ? old('tanggal', now()->toDateString()) : now()->toDateString() }}">
      </label>
      <label class="field">
        <span class="field-label">Keterangan</span>
        <input name="keterangan" value="{{ session('open_modal') === 'modal-add-out' ? old('keterangan') : '' }}" autocomplete="off" placeholder="Contoh: Beli kain katun">
      </label>
      <label class="field">
        <span class="field-label">Kategori</span>
        <select name="label">
          @foreach ($expenseCategories as $cat)
            <option value="{{ $cat }}" @selected(session('open_modal') === 'modal-add-out' && old('label') === $cat)>{{ $cat }}</option>
          @endforeach
        </select>
      </label>
      <label class="field">
        <span class="field-label">Nominal (Rp)</span>
        <input type="number" name="nominal" min="1" step="1" inputmode="numeric" value="{{ session('open_modal') === 'modal-add-out' ? old('nominal') : '' }}" placeholder="0">
      </label>
      @if (session('open_modal') === 'modal-add-out' && $errors->modal->any())
        <p class="form-error" role="alert">{{ $errors->modal->first() }}</p>
      @endif
      <div class="modal-actions">
        <button type="submit" class="btn btn-primary">SIMPAN</button>
        <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
      </div>
    </form>
  </div>
</div>

{{-- Modal Konfirmasi Hapus --}}
@foreach ($transactions as $t)
  <div class="modal-overlay" id="modal-delete-{{ $t->code }}" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Hapus transaksi?">
      <h2 class="modal-title">Hapus transaksi?</h2>
      <div class="modal-body">
        <p class="modal-text">Transaksi ini akan dihapus dan saldo kas akan dihitung ulang.</p>
      </div>
      <form method="POST" action="{{ route('admin.kas.destroy', $t->code) }}">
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
