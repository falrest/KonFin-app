<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'KonveksiFin')</title>
  @yield('meta')
  <link rel="stylesheet" href="{{ asset('css/konveksifin.css') }}?v={{ filemtime(public_path('css/konveksifin.css')) }}">
</head>
<body class="@yield('bodyClass')" @if (session('open_modal')) data-open-modal="{{ session('open_modal') }}" @endif>
  @yield('body')

  @auth
    <div class="modal-overlay" id="modal-logout" hidden>
      <div class="modal" role="dialog" aria-modal="true" aria-label="Konfirmasi logout">
        <h2 class="modal-title">Apakah Anda ingin logout?</h2>
        <div class="modal-body">
          <p class="modal-text">Sesi Anda akan diakhiri dan Anda perlu login kembali untuk masuk ke sistem.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <div class="modal-actions">
            <button type="submit" class="btn btn-danger">YA, LOGOUT</button>
            <button type="button" class="btn btn-secondary" data-modal-close>BATAL</button>
          </div>
        </form>
      </div>
    </div>
  @endauth

  <x-toast />

  <script src="{{ asset('js/konveksifin-ui.js') }}?v={{ filemtime(public_path('js/konveksifin-ui.js')) }}"></script>
  @stack('scripts')
</body>
</html>
