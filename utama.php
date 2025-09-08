<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guest Zone - Buku Tamu</title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@900;700;400&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Montserrat', Arial, sans-serif;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

        body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Montserrat', Arial, sans-serif;
      background: linear-gradient(to top, #fff 40%, #fce4ec 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
    }

    /* Sakura background */
    .sakura {
      position: absolute;
      top: -10px;
      background: pink;
      border-radius: 50% 50% 50% 50%;
      opacity: 0.8;
      pointer-events: none;
      animation: fall linear infinite;
    }

    @keyframes fall {
      0% {
        transform: translateY(-10px) rotate(0deg);
        opacity: 1;
      }
      100% {
        transform: translateY(110vh) rotate(360deg);
        opacity: 0.5;
      }
    }

    /* Pohon Sakura Background */
    .sakura-tree {
      position: absolute;
      bottom: -100px;
      left: 50%;
      transform: translateX(-50%) scale(0.7);
      opacity: 0;
      animation: popUp 1.5s ease-out forwards;
      z-index: 1;
    }

    @keyframes popUp {
      0% {
        transform: translateX(-50%) translateY(100px) scale(0.5);
        opacity: 0;
      }
      100% {
        transform: translateX(-50%) translateY(0) scale(1);
        opacity: 1;
      }
    }

    /* Konten utama di atas pohon */
    .container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 40px;
      z-index: 10;
      position: relative;
    }

    .left { text-align: right; }

    .left h1 {
      font-size: 3.2rem;
      font-weight: 900;
      margin: 0 0 20px 0;
      line-height: 1.1;
      background: linear-gradient(90deg, #7ed6df, #e056fd);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 0 10px rgba(224, 86, 253, 0.3);
      animation: slideFade 1.2s ease-out;
    }

    .left p {
      color: #51ceffff;
      font-size: 1.3rem;
      font-weight: 400;
      margin: 0;
      animation: fadeIn 2s ease-in;
    }

    @keyframes slideFade {
      0% { opacity: 0; transform: translateX(-50px); }
      100% { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .divider {
      width: 8px;
      height: 160px;
      border-radius: 8px;
      background: linear-gradient(180deg, #7ed6df 0%, #e056fd 100%);
      margin: 0 40px;
    }

    .right {
      display: flex;
      gap: 24px;
      animation: fadeIn 1.5s ease-in;
    }

    .card {
      background: #f2f2f2;
      border-radius: 20px;
      width: 200px;
      height: 160px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      cursor: pointer;
      text-decoration: none;
      color: inherit;
    }

    .card:hover {
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      transform: translateY(-8px) scale(1.03);
    }

    .icon {
      font-size: 3rem;
      margin-bottom: 18px;
      color: #666;
    }

    .catat { color: #7ed6df; font-weight: 700; font-size: 1.1rem; }
    .login { color: #e056fd; font-weight: 700; font-size: 1.1rem; }

    @media (max-width: 900px) {
      .container {
        flex-direction: column;
        gap: 30px;
      }
      .divider {
        width: 160px;
        height: 8px;
        margin: 30px 0;
        background: linear-gradient(90deg, #7ed6df 0%, #e056fd 100%);
      }
      .left { text-align: center; }
    }
  </style>
</head>
<body>

      <!-- Sakura petals -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const body = document.body;
      for (let i = 0; i < 20; i++) {
        const petal = document.createElement("span");
        petal.classList.add("sakura");
        const size = Math.random() * 15 + 10 + "px";
        petal.style.width = size;
        petal.style.height = size;
        petal.style.left = Math.random() * window.innerWidth + "px";
        petal.style.animationDuration = Math.random() * 5 + 5 + "s";
        petal.style.animationDelay = Math.random() * 5 + "s";
        body.appendChild(petal);
      }
    });
  </script>

  <!-- Gambar Pohon Sakura -->
  <img src="sakura2.png" alt="Pohon Sakura" class="sakura-tree" width="600">

  <div class="container">
    <div class="left">
      <h1>Selamat Datang<br>di Guest Zone!</h1>
      <p>Apa yang akan<br>Anda lakukan hari ini?</p>
    </div>
    <div class="divider"></div>
    <div class="right">
      <a href="/buku_tamu/tamu/dashboard_tamu.php" class="card">
        <div class="icon"><i class="fa-solid fa-id-card"></i></div>
        <span class="catat">Catat Tamu</span>
      </a>
      <a href="/buku_tamu/admin/loginbuku.php" class="card">
        <div class="icon"><i class="fa-solid fa-key"></i></div>
        <span class="login">Login Admin</span>
      </a>
    </div>
  </div>

</body>
</html>
