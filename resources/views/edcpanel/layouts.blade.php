<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','EDC')</title>

  <!-- Fonts (faster than @import) -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

  {{-- Your compiled CSS/JS --}}
  @vite(['resources/css/edc.css', 'resources/js/edc.js'])
</head>
<body>
  {{-- Sidebar --}}
  @include('edcpanel.partials.sidebar')

  {{-- Main column --}}
  <div class="main-content">
    <header class="header">
      <div class="header-left">
        <button class="menu-toggle" aria-label="Toggle menu">
          <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
          </svg>
        </button>
        <div class="breadcrumb">@yield('breadcrumb')</div>
      </div>

      <div class="header-actions">
        <button class="theme-toggle" type="button" aria-pressed="false" title="Toggle theme">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M12 3v2m0 14v2m9-9h-2M5 12H3m14.95 6.95-1.414-1.414M6.464 6.464 5.05 5.05m12.728 0-1.414 1.414M6.464 17.536 5.05 18.95"/>
          </svg>
          Theme
        </button>
        <img src="{{ Vite::asset('resources/assets/footer-logo-plexus.png') }}" alt="Developed by Plexus Cloud" class="dev-logo" />
      </div>
    </header>

    <main>
      @yield('content')
    </main>
  </div>

  {{-- THIS IS THE FIX --}}
  {{-- This line tells Laravel where to put the JavaScript from the graph page. --}}
  @stack('scripts')

</body>
</html>

