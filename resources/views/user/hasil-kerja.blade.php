@extends('layouts.user', ['pageTitle' => 'Catat Hasil Kerja'])

@section('content')
@php use App\Support\Fmt; @endphp
<h1 class="u-title">Catat Hasil Kerja</h1>
<p class="u-sub">Isi data di bawah, lalu tekan tombol simpan.</p>

<form class="u-form" id="workForm" method="POST" action="{{ route('user.hasil-kerja.store') }}" novalidate>
  @csrf
  <input type="hidden" name="action" id="workAction" value="send">

  <fieldset>
    <legend>1. Pilih barang</legend>
    <div class="u-choice">
      @foreach ($products as $p)
        <label class="u-choice-item">
          <input type="radio" name="produk" value="{{ $p }}" @checked(old('produk') === $p)>
          <span><x-icon :name="$p === 'Topi' ? 'hat' : 'tie'" /><b>{{ $p }}</b></span>
        </label>
      @endforeach
    </div>
  </fieldset>

  <fieldset>
    <legend>2. Berapa jumlahnya?</legend>
    <div class="u-stepper">
      <button type="button" class="u-step" data-step="-1" aria-label="Kurangi 1"><x-icon name="minus" /></button>
      <input id="qty" name="jumlah" type="number" inputmode="numeric" min="1" max="9999" placeholder="0" value="{{ old('jumlah') }}" aria-label="Jumlah barang">
      <button type="button" class="u-step" data-step="1" aria-label="Tambah 1"><x-icon name="plus" /></button>
    </div>
    <div class="u-quick">
      <button type="button" class="u-chip" data-step="10">+10</button>
      <button type="button" class="u-chip" data-step="50">+50</button>
      <button type="button" class="u-chip" data-step="clear">Ulang dari 0</button>
    </div>
  </fieldset>

  <fieldset>
    <legend>3. Tanggal</legend>
    <p class="u-date"><x-icon name="clock" />{{ Fmt::dateLong() }} <small>(otomatis)</small></p>
  </fieldset>

  <fieldset>
    <legend>4. Catatan <small>(boleh dikosongkan)</small></legend>
    <textarea name="catatan" rows="2" maxlength="140" placeholder="Contoh: ada 2 yang cacat">{{ old('catatan') }}</textarea>
  </fieldset>

  <p class="u-error" id="workError" role="alert" @if (!$errors->any()) hidden @endif>{{ $errors->first() }}</p>
  <button class="u-btn u-btn-primary" type="submit" id="workConfirmBtn"><x-icon name="check" />SIMPAN HASIL KERJA</button>
</form>

<div class="modal-overlay" id="modal-confirm-work" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-label="Periksa dulu">
    <h2 class="modal-title">Periksa dulu</h2>
    <div class="modal-body">
      <p class="modal-text u-text">Anda akan menyimpan:</p>
      <p class="u-big" id="workConfirmSummary"></p>
      <p class="modal-text u-text">Apakah sudah benar?</p>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn btn-primary" data-work-submit="send">YA, SIMPAN DAN KIRIM</button>
      <button type="button" class="btn btn-secondary" data-work-submit="draft">SIMPAN SAJA, KIRIM NANTI</button>
      <button type="button" class="btn btn-secondary" data-modal-close>PERIKSA LAGI</button>
    </div>
  </div>
</div>
@endsection
