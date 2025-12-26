<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'BSU - Sistem Informasi')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="{{ asset('logo-sambah.svg') }}">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Poppins', 'ui-sans-serif', 'system-ui'] },
          colors: {
            leaf: {
              50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac', 400: '#4ade80', 500: '#22c55e', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d'
            }
          }
        }
      }
    }
  </script>
  <style>
    /* Background theme matching the Sambah logo */
    body.site-bg {
      /* Layer 1: soft green gradient */
      background:
        radial-gradient(1200px 600px at -10% -10%, #f0fdf4 0%, rgba(240,253,244,0) 60%),
        radial-gradient(1200px 600px at 110% 110%, #dcfce7 0%, rgba(220,252,231,0) 60%),
        linear-gradient(180deg, #f7fff9 0%, #eefcf3 100%);
      /* Layer 2: subtle watermark using inline SVG derived from the logo */
      --wm: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'><g fill='%2316a34a' fill-opacity='0.06'><circle cx='60' cy='60' r='26'/><path d='M58 18h4l3 10h13c7 0 11 6 8 12l-5 14-13-5 2-6c1-3-1-5-4-5H56l-6-13 8-7z'/><path d='M28 78l14 5-6 16c-3 8 2 13 10 13h14l-5-14 14 5c8 3 16-2 16-10V78l-14 5 2 6c1 3-1 5-4 5H52l-8-18-16 7z'/></g></svg>");
      background-image:
        radial-gradient(1200px 600px at -10% -10%, #f0fdf4 0%, rgba(240,253,244,0) 60%),
        radial-gradient(1200px 600px at 110% 110%, #dcfce7 0%, rgba(220,252,231,0) 60%),
        linear-gradient(180deg, #f7fff9 0%, #eefcf3 100%),
        var(--wm);
      background-repeat: no-repeat, no-repeat, no-repeat, repeat;
      background-size: cover, cover, cover, 160px 160px;
      background-attachment: fixed, fixed, fixed, fixed;
      min-height: 100vh;
    }

    .badge-status { font-weight: 600; letter-spacing: .2px; }
    .badge-menunggu { background-color: #fde68a; color: #854d0e; }
    .badge-terdaftar { background-color: #bbf7d0; color: #14532d; }
    .badge-ditolak { background-color: #fecaca; color: #7f1d1d; }

    /* Font */
    body { font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; }

    /* Soft card look helpers for Tailwind + Bootstrap mix */
    .soft-card { box-shadow: 0 10px 30px rgba(0,0,0,.06); border-radius: 16px; }
    .soft-inner { box-shadow: inset 0 1px 0 rgba(255,255,255,.6); }

    /* Row hover highlight for tables */
    .row-hover:hover { background: rgba(34,197,94,.08) !important; transition: background .3s ease; }

    /* Recycle icon gentle spin */
    @keyframes slow-spin { from { transform: rotate(0deg);} to { transform: rotate(360deg);} }
    .spin-slow { animation: slow-spin 20s linear infinite; }

    /* Falling leaves */
    .leaves-layer { pointer-events: none; position: fixed; inset: 0; overflow: hidden; }
    .leaf { position: absolute; top: -40px; opacity: .0; will-change: transform, opacity; }
    @keyframes fall-leaf {
      0% { transform: translateY(-40px) translateX(0) rotate(0deg); opacity: 0; }
      10% { opacity: .4; }
      100% { transform: translateY(110vh) translateX(40px) rotate(180deg); opacity: 0; }
    }
    .leaf.fall { animation: fall-leaf var(--d, 9s) linear var(--delay, 0s) forwards; }

    /* Dark toggle (optional) */
    .dark .site-bg { filter: saturate(.9); }
  </style>
</head>
<body class="site-bg">
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
      <img src="{{ asset('logo-sambah.svg') }}" alt="Sambah" width="28" height="28">
      <span>Bank Sampah - Admin</span>
    </a>
    <div class="d-flex align-items-center gap-3 text-white">
      <button id="toggle-theme" type="button" class="btn btn-sm btn-outline-light d-none d-md-inline-flex align-items-center gap-1" title="Toggle theme">
        <i class="bi bi-brightness-high"></i>
      </button>
      <span>{{ session('admin_username') }}</span>
      <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button class="btn btn-sm btn-light" type="submit">Logout</button>
      </form>
    </div>
  </div>
</nav>
<main class="container my-4">
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="m-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif
  @if (session('info'))
    <div class="alert alert-info">{{ session('info') }}</div>
  @endif
  @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

<!-- Ambient environmental animations -->
<div class="leaves-layer" id="leaves-layer"></div>
<a href="#" class="position-fixed bottom-0 end-0 m-4 d-inline-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#16a34a;border-radius:9999px;box-shadow:0 10px 20px rgba(22,163,74,.3);" title="Daur ulang">
  <svg class="spin-slow" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f0fdf4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <path d="M21 12a9 9 0 1 1-9-9"/><polyline points="21 3 21 12 12 12"/>
  </svg>
  <span class="visually-hidden">Recycle</span>
  </a>

<script>
  // Theme toggle (optional)
  (function(){
    const btn = document.getElementById('toggle-theme');
    if(btn){
      btn.addEventListener('click', function(){
        document.documentElement.classList.toggle('dark');
      });
    }
  })();

  // Falling leaves on load
  (function(){
    const layer = document.getElementById('leaves-layer');
    if(!layer) return;
    const leafSVG = "<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'><path fill='%2316a34a' fill-opacity='.18' d='M12 2c5 0 10 5 10 10c-5 2-8 1-10 3s-1 5-3 7c-5 0-10-5-10-10S7 2 12 2Z'/></svg>";
    const count = 14;
    for(let i=0;i<count;i++){
      const span = document.createElement('span');
      span.className = 'leaf fall';
      span.style.left = Math.random()*100 + 'vw';
      span.style.setProperty('--delay', (Math.random()*3)+'s');
      span.style.setProperty('--d', (8+Math.random()*6)+'s');
      span.innerHTML = leafSVG;
      layer.appendChild(span);
    }
    // Clean after finish to avoid DOM bloat
    setTimeout(()=>{ layer.innerHTML=''; }, 20000);
  })();
</script>
</body>
</html>
