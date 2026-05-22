<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign in</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/app.css">

  <style>
    body{ margin:0; }

    .auth-wrap{
      min-height:100vh;
      position:relative;
      overflow:hidden;
      display:grid;
      place-items:center;
      background:#0b0d10;
    }

    #space{
      position:absolute;
      inset:0;
      width:100%;
      height:100%;
      z-index:0;
    }

    .auth-overlay{
      position:absolute;
      inset:0;
      background:
        radial-gradient(circle at 30% 20%, rgba(201,168,106,.12), transparent 40%),
        linear-gradient(180deg, rgba(11,13,16,.55), rgba(11,13,16,.85));
      z-index:1;
    }

    .auth-shell{
      position:relative;
      z-index:2;
      width:min(980px,100%);
      background:rgba(15,19,26,.75);
      backdrop-filter:blur(10px);
      border:1px solid rgba(255,255,255,.10);
      border-radius:20px;
      box-shadow:0 30px 80px rgba(0,0,0,.55);
      overflow:hidden;
    }

    .auth-grid{
      display:grid;
      grid-template-columns:1.1fr .9fr;
      min-height:520px;
    }

    @media(max-width:900px){
      .auth-grid{ grid-template-columns:1fr; }
      .auth-left{ display:none; }
    }

    .auth-left{
      padding:44px;
      border-right:1px solid rgba(255,255,255,.08);
      background:
        linear-gradient(180deg, rgba(201,168,106,.10), rgba(15,19,26,0)),
        radial-gradient(900px 650px at 20% 30%, rgba(201,168,106,.14), transparent 60%);
    }

    .auth-kicker{
      text-transform:uppercase;
      letter-spacing:.14em;
      font-size:.78rem;
      color:rgba(255,255,255,.65);
    }

    .auth-title{
      font-weight:800;
      font-size:clamp(2.1rem,3vw,3rem);
      line-height:1.05;
      margin:12px 0;
      color:rgba(255,255,255,.92);
    }

    .auth-sub{
      color:rgba(255,255,255,.70);
      max-width:42ch;
    }

    .auth-badges{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:18px;
    }

    .auth-badge{
      border:1px solid rgba(255,255,255,.10);
      background:rgba(255,255,255,.04);
      color:rgba(255,255,255,.78);
      border-radius:999px;
      padding:6px 10px;
      font-size:.85rem;
    }

    .auth-right{
      padding:44px;
      background:rgba(15,19,26,.55);
    }

    .auth-right h2{
      margin:0 0 6px;
      font-weight:800;
      color:rgba(255,255,255,.92);
    }

    .auth-right p{
      margin:0 0 22px;
      color:rgba(255,255,255,.70);
    }

    .auth-links{
      display:flex;
      justify-content:space-between;
      margin-top:14px;
    }

    .auth-links a{
      color:rgba(185,214,255,.92);
    }
    .auth-links a:hover{
      color:#d7e8ff;
    }
  </style>
</head>

<body class="app-body">
  <div class="auth-wrap">

    <!-- SPACE BACKGROUND -->
    <canvas id="space"></canvas>
    <div class="auth-overlay"></div>

    <!-- LOGIN CARD -->
    <div class="auth-shell">
      <div class="auth-grid">

        <div class="auth-left">
          <div class="auth-kicker">Repair Service Portal</div>
          <div class="auth-title">Welcome back.</div>
          <div class="auth-sub">
            Manage repairs, track appointments, and keep everything under control.
          </div>

          <div class="auth-badges">
            <div class="auth-badge">Secure access</div>
            <div class="auth-badge">Live updates</div>
            <div class="auth-badge">Team management</div>
          </div>
        </div>

        <div class="auth-right">
          <h2>Sign in</h2>
          <p>Use your email and password.</p>

          <form method="POST" action="/login">
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input class="form-control" type="password" name="password" required>
            </div>

            <div class="d-grid mt-4">
              <button class="btn btn-primary" type="submit">Sign in</button>
            </div>

            <div class="auth-links">
              <a href="/register">Create account</a>
              <a href="#">Need help?</a>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- SPACE PARTICLES SCRIPT -->
  <script>
    const canvas = document.getElementById('space');
    const ctx = canvas.getContext('2d');

    let w, h, stars;

    function resize(){
      w = canvas.width = window.innerWidth;
      h = canvas.height = window.innerHeight;
      stars = Array.from({length: Math.floor((w*h)/12000)}, () => ({
        x: Math.random()*w,
        y: Math.random()*h,
        z: Math.random()*0.6 + 0.4,
        r: Math.random()*1.2 + 0.3,
        vx: (Math.random()-0.5)*0.05,
        vy: (Math.random()-0.5)*0.05
      }));
    }

    window.addEventListener('resize', resize);
    resize();

    function draw(){
      ctx.clearRect(0,0,w,h);
      for(const s of stars){
        s.x += s.vx * s.z;
        s.y += s.vy * s.z;

        if(s.x < 0) s.x = w;
        if(s.x > w) s.x = 0;
        if(s.y < 0) s.y = h;
        if(s.y > h) s.y = 0;

        ctx.beginPath();
        ctx.arc(s.x, s.y, s.r*s.z, 0, Math.PI*2);
        ctx.fillStyle = `rgba(255,255,255,${0.6*s.z})`;
        ctx.fill();
      }
      requestAnimationFrame(draw);
    }

    draw();
  </script>
</body>
</html>
