<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang di Sistem Tiket Wisata</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      text-align: center;
      overflow: hidden;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background: radial-gradient(circle at 50% 20%, #2b1055, #000);
    }

    canvas {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
    }

    h1 {
      font-size: 2.5em;
      margin-bottom: 10px;
      text-shadow: 0 0 10px #a855f7, 0 0 20px #60a5fa;
    }

    p {
      margin-bottom: 20px;
      font-size: 1.2em;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    li {
      margin: 10px 0;
    }

    a {
      color: #fff;
      background: rgba(255, 255, 255, 0.1);
      padding: 10px 20px;
      border-radius: 12px;
      text-decoration: none;
      transition: 0.3s;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    a:hover {
      background: linear-gradient(135deg, #7e22ce, #22d3ee);
      color: #fff;
      box-shadow: 0 0 15px #7e22ce, 0 0 30px #22d3ee;
    }
  </style>
</head>
<body>
  <canvas id="stars"></canvas>

  <h1>Selamat Datang di Sistem Tiket Wisata</h1>
  <p>Gunakan URL berikut untuk mencoba route parameter:</p>
  <ul>
    <li><a href="/tiket/Papuma/20000">Tiket Papuma (Rp 20.000)</a></li>
    <li><a href="/tiket/WatuUlo/15000">Tiket Watu Ulo (Rp 15.000)</a></li>
    <li><a href="/tiket/PancerPuger/10000">Tiket Pancer Puger (Rp 10.000)</a></li>
  </ul>

  <script>
    const canvas = document.getElementById('stars');
    const ctx = canvas.getContext('2d');
    let stars = [];

    function resizeCanvas() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
      stars = [];
      for (let i = 0; i < 200; i++) {
        stars.push({
          x: Math.random() * canvas.width,
          y: Math.random() * canvas.height,
          radius: Math.random() * 1.5,
          alpha: Math.random(),
          speed: Math.random() * 0.02
        });
      }
    }

    function drawStars() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      for (let s of stars) {
        ctx.beginPath();
        ctx.arc(s.x, s.y, s.radius, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(255,255,255,${s.alpha})`;
        ctx.fill();
        s.alpha += s.speed;
        if (s.alpha <= 0 || s.alpha >= 1) s.speed = -s.speed;
      }
      requestAnimationFrame(drawStars);
    }

    window.addEventListener('resize', resizeCanvas);
    resizeCanvas();
    drawStars();
  </script>
</body>
</html>
