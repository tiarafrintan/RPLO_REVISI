<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Bank Sampah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Match dashboard/site background */
    body.site-bg {
      background:
        radial-gradient(1200px 600px at -10% -10%, #f0fdf4 0%, rgba(240,253,244,0) 60%),
        radial-gradient(1200px 600px at 110% 110%, #dcfce7 0%, rgba(220,252,231,0) 60%),
        linear-gradient(180deg, #f7fff9 0%, #eefcf3 100%),
        url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120' viewBox='0 0 120 120'><g fill='%2316a34a' fill-opacity='0.06'><circle cx='60' cy='60' r='26'/><path d='M58 18h4l3 10h13c7 0 11 6 8 12l-5 14-13-5 2-6c1-3-1-5-4-5H56l-6-13 8-7z'/><path d='M28 78l14 5-6 16c-3 8 2 13 10 13h14l-5-14 14 5c8 3 16-2 16-10V78l-14 5 2 6c1 3-1 5-4 5H52l-8-18-16 7z'/></g></svg>");
      background-repeat: no-repeat, no-repeat, no-repeat, repeat;
      background-size: cover, cover, cover, 160px 160px;
      background-attachment: fixed, fixed, fixed, fixed;
      min-height: 100vh;
    }
    .orn-layer { pointer-events:none; position:fixed; inset:0; overflow:hidden; }
    .corner { position:absolute; opacity:.16; }
    .corner.tl { top:16px; left:16px; }
    .corner.tr { top:16px; right:16px; transform:scaleX(-1); }
    .corner.bl { bottom:16px; left:16px; transform:scaleY(-1); }
    .corner.br { bottom:16px; right:16px; transform:scale(-1); }
    @keyframes slow-spin { from { transform:rotate(0deg);} to { transform:rotate(360deg);} }
    .spin-slow { animation: slow-spin 20s linear infinite; }
    .leaf { position:absolute; top:-40px; opacity:0; }
    @keyframes fall-leaf { 0%{ transform:translateY(-40px) translateX(0) rotate(0); opacity:0;} 10%{opacity:.4;} 100%{ transform:translateY(110vh) translateX(40px) rotate(180deg); opacity:0;} }
    .leaf.fall { animation: fall-leaf var(--d,9s) linear var(--delay,0s) forwards; }
  </style>
</head>
<body class="site-bg d-flex align-items-center" style="min-height: 100vh;">
  <div class="orn-layer" id="orn-login">
    <svg class="corner tl" width="96" height="96" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="#16a34a" d="M12 2c5.5 0 10 4.5 10 10c-5 2-8 1-10 3s-1 5-3 7C3.5 22  -1 17.5 -1 12S6.5 2 12 2Z"/></svg>
    <svg class="corner tr" width="96" height="96" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="#16a34a" d="M12 2c5.5 0 10 4.5 10 10c-5 2-8 1-10 3s-1 5-3 7C3.5 22  -1 17.5 -1 12S6.5 2 12 2Z"/></svg>
    <svg class="corner bl" width="96" height="96" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="#16a34a" d="M12 2c5.5 0 10 4.5 10 10c-5 2-8 1-10 3s-1 5-3 7C3.5 22  -1 17.5 -1 12S6.5 2 12 2Z"/></svg>
    <svg class="corner br" width="96" height="96" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path fill="#16a34a" d="M12 2c5.5 0 10 4.5 10 10c-5 2-8 1-10 3s-1 5-3 7C3.5 22  -1 17.5 -1 12S6.5 2 12 2Z"/></svg>
  </div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-3">Login Admin</h5>
            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="m-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            <form action="{{ route('login.submit') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button class="btn btn-success w-100" type="submit">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <a href="#" class="position-fixed bottom-0 end-0 m-4 d-inline-flex align-items-center justify-content-center" style="width:56px;height:56px;background:#16a34a;border-radius:9999px;box-shadow:0 10px 20px rgba(22,163,74,.3);">
    <svg class="spin-slow" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f0fdf4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9"/><polyline points="21 3 21 12 12 12"/></svg>
  </a>
  <script>
    (function(){
      const layer = document.getElementById('orn-login');
      if(!layer) return;
      const leafSVG = "<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'><path fill='%2316a34a' fill-opacity='.18' d='M12 2c5 0 10 5 10 10c-5 2-8 1-10 3s-1 5-3 7c-5 0-10-5-10-10S7 2 12 2Z'/></svg>";
      const count = 12;
      for(let i=0;i<count;i++){
        const span = document.createElement('span');
        span.className = 'leaf fall';
        span.style.left = Math.random()*100 + 'vw';
        span.style.setProperty('--delay', (Math.random()*3)+'s');
        span.style.setProperty('--d', (8+Math.random()*6)+'s');
        span.innerHTML = leafSVG;
        layer.appendChild(span);
      }
      setTimeout(()=>{ layer.querySelectorAll('.leaf').forEach(el=>el.remove()); }, 20000);
    })();
  </script>
</body>
</html>
