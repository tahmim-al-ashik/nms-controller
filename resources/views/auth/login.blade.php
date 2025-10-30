<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Establishing Digital Connectivity</title>

  {{-- Google font --}}
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

  <style>
    :root{
      --primary-green:#4CAF50; --light-green-bg:#f5fcf5; --dark-text:#333; --light-text:#fff; --border-color:#ddd;
    }
    *{margin:0;padding:0;box-sizing:border-box}
    html,body{height:100%}
    body{
      font-family:'Nunito Sans',system-ui,Segoe UI,Roboto,Arial,sans-serif;
      background:var(--light-green-bg); color:var(--dark-text);
      min-height:100vh; display:flex; justify-content:center; align-items:center; overflow:hidden;
    }

    /* particles bg */
    #particles-js{position:fixed; inset:0; z-index:-1}

    /* ====== layout ====== */
    .login-container{
      display:flex; width:90%; max-width:1200px; min-height:70vh;
      background:transparent; border-radius:20px; overflow:hidden; z-index:1;
      gap:60px; align-items:center;
    }
    .illustration-panel{flex:1; padding:20px; display:flex; align-items:center; justify-content:center}
    .illustration-panel img{width:100%; max-width:560px; height:auto; display:block}

    .login-panel{flex:1; padding:10px; display:flex; flex-direction:column; align-items:center}
    .logo-container{text-align:center; margin-bottom:18px}
    .logo-container img{max-width:240px; height:auto}

    .form-wrap{width:100%; max-width:520px}
    .form-wrap h1{font-size:1.8rem; font-weight:800; margin-bottom:12px}

    .form-group{margin-bottom:16px}
    .form-group label{display:block; margin-bottom:8px; font-weight:700; font-size:.95rem}
    .form-group .req{color:#ef4444}

    .form-group input{
      width:100%; padding:12px 14px; border:1px solid var(--border-color); border-radius:10px; background:#fff;
      font-size:1rem; transition:border-color .25s, box-shadow .25s;
    }
    .form-group input:focus{
      outline:0; border-color:var(--primary-green);
      box-shadow:0 0 0 3px rgba(76,175,80,.2);
    }

    /* ====== password wrapper (fixed) ====== */
    .password-wrapper{position:relative}
    .password-wrapper input{padding-right:44px}
    #togglePassword{
      /* remove any default button styles */
      all:unset;
      position:absolute; right:10px; top:50%; transform:translateY(-50%);
      width:36px; height:36px; display:grid; place-items:center; cursor:pointer;
      line-height:0;
    }
    #togglePassword svg{width:20px; height:20px; opacity:.65}
    #togglePassword:hover svg{opacity:.9}
    #togglePassword:focus-visible{outline:2px solid rgba(76,175,80,.35); outline-offset:2px; border-radius:6px}

    .login-btn{
      width:100%; padding:14px; border:0; border-radius:10px; background:var(--primary-green); color:var(--light-text);
      font-size:1.05rem; font-weight:800; cursor:pointer; margin-top:6px; transition:transform .15s, filter .15s;
    }
    .login-btn:hover{transform:translateY(-2px); filter:brightness(.96)}

    .form-errors{
      background:#ffe8e8; border:1px solid #f5b5b5; color:#9b1c1c;
      border-radius:10px; padding:12px 14px; margin-bottom:16px; font-weight:700
    }

    .dev-footer{
      position:fixed; left:50%; bottom:18px; transform:translateX(-50%);
      display:flex; align-items:center; gap:10px; color:#555; font-size:.95rem; font-weight:700;
    }
    .dev-footer img{height:28px}

    .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

    /* responsive */
    @media (max-width:1100px){
      .login-container{flex-direction:column; gap:20px; width:100%; min-height:100vh; border-radius:0}
      .illustration-panel{display:none}
      .logo-container img{max-width:200px}
      .form-wrap{max-width:560px; padding:0 18px}
    }
  </style>
</head>
<body>

<div id="particles-js" aria-hidden="true"></div>

<main class="login-container">
  {{-- Left: illustration (rename your file to login-illustration.svg) --}}
  <section class="illustration-panel" aria-hidden="true">
    {{-- <img src="{{ asset('assets/login-illustration.svg') }}" alt="Login illustration"> --}}
    <img src="{{ Vite::asset('resources/assets/login animation.svg') }}" alt="Developed by Plexus Cloud" class="dev-logo" />
  </section>

  {{-- Right: form --}}
  <section class="login-panel" role="form" aria-labelledby="loginTitle">
    <div class="logo-container">

       <img src="{{ Vite::asset('resources/assets/edc-logo.png') }}" alt="Developed by Plexus Cloud" class="dev-logo" />
    </div>

    <div class="form-wrap">
      <h1 id="loginTitle" class="sr-only">Login</h1>

      @if ($errors->any())
        <div class="form-errors">
          @foreach ($errors->all() as $err)
            <div>{{ $err }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
          <label for="username">Username <span class="req">*</span></label>
          <input id="username" name="username" type="text" value="{{ old('username') }}"
                 placeholder="Type your username" required autocomplete="username" autofocus>
        </div>

        <div class="form-group">
          <label for="password">Password <span class="req">*</span></label>
          <div class="password-wrapper">
            <input id="password" name="password" type="password"
                   placeholder="Type your password" required autocomplete="current-password">
            <button type="button" id="togglePassword" aria-label="Toggle password visibility" title="Show/Hide password">
              <!-- eye (default: hidden password) -->
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="login-btn">Login</button>
      </form>
    </div>
  </section>
</main>

<footer class="dev-footer">
  <span>Developed by</span>
  {{-- <img src="{{ asset('assets/footer-logo-plexus.png') }}" alt="Plexus Cloud"> --}}
   <img src="{{ Vite::asset('resources/assets/footer-logo-plexus.png') }}" alt="Developed by Plexus Cloud" class="dev-logo" />
</footer>

{{-- password toggle --}}
<script>
  (function(){
    const btn = document.getElementById('togglePassword');
    const input = document.getElementById('password');
    function icon(type){
      return type === 'password'
        ? `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/><path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/></svg>`
        : `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588z"/><path d="M5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/><path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829L5.525 7.646z"/></svg>`;
    }
    btn.addEventListener('click', ()=>{
      const type = input.type === 'password' ? 'text' : 'password';
      input.type = type;
      btn.innerHTML = icon(type);
    });
  })();
</script>

{{-- particles background --}}
<script src="https://cdn.jsdelivr.net/npm/tsparticles@2/tsparticles.bundle.min.js"></script>
<script>
  tsParticles.load("particles-js", {
    particles: {
      number: { value: 80, density: { enable: true, value_area: 800 }},
      color: { value: "#4CAF50" },
      shape: { type: "circle" },
      opacity: { value: 0.5 },
      size: { value: 3, random: true },
      line_linked: { enable: true, distance: 150, color: "#8BC34A", opacity: 0.4, width: 1 },
      move: { enable: true, speed: 3, out_mode: "out" }
    },
    interactivity: {
      events: { onhover: { enable: true, mode: "repulse" }, onclick: { enable: true, mode: "push" }, resize: true },
      modes: { repulse: { distance: 100 }, push: { particles_nb: 4 } }
    },
    retina_detect: true
  });
</script>

</body>
</html>
