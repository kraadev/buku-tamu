<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Tamu</title>
  
  <!-- Google Font Modern -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    /* --- Global --- */
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 0;
      background: #f5f7fa;
      color: #333;
      overflow-x: hidden;
      position: relative;
    }

    a { text-decoration: none; }

    /* --- Particle Canvas --- */
    #particleCanvas {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 50vh;
      pointer-events: none;
      z-index: 1;
    }

    /* --- Main Background --- */
    .main-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 50vh;
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      border-bottom-right-radius: 150px 100px;
      z-index: 0;
      filter: blur(1px);
      animation: fadeSlideDown 1s ease forwards;
    }

    /* --- Dashboard Container --- */
    .dashboard-container {
      position: relative;
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      align-items: flex-start;
      width: 100%;
      min-height: 100vh;
      padding: 60px 5vw;
      box-sizing: border-box;
      z-index: 2;
    }

    /* --- Left Content --- */
    .left-content {
      max-width: 500px;
      animation: fadeSlideLeft 1s ease forwards;
    }

    .dashboard-title {
      font-size: 4rem;
      font-weight: 700;
      color: #fff;
      line-height: 1.1;
      margin-bottom: 1rem;
      text-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .dashboard-subtitle {
      font-size: 1.1rem;
      color: rgba(255,255,255,0.9);
      margin-bottom: 2.5rem;
      line-height: 1.5;
    }

    .btn-gradient {
      display: inline-block;
      padding: 15px 40px;
      font-size: 1.3rem;
      font-weight: 600;
      color: #fff;
      border-radius: 50px;
      background: linear-gradient(90deg, #2575fc 0%, #6a11cb 100%);
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      transition: all 0.4s ease;
    }

    .btn-gradient:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 12px 24px rgba(0,0,0,0.25);
      background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
    }

    /* --- Clock Section --- */
    .clock-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2rem;
      animation: fadeSlideRight 1s ease forwards;
    }

    .clock-icon {
      width: 220px;
      height: 220px;
      border-radius: 50%;
      background: linear-gradient(145deg, #e0f7ff, #a1c4fd);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      padding: 15px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .clock-icon:hover {
      transform: scale(1.07) rotate(1deg);
      box-shadow: 0 14px 40px rgba(0,0,0,0.15);
    }

    .clock-svg { width: 120px; height: 120px; }

    #digitalClock {
      margin-top: 12px;
      font-size: 1.5rem;
      font-weight: 700;
      color: #2575fc;
      text-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    /* --- Hanging Visit Card --- */
    .visit-card-hanging {
      position: relative;
      display: inline-block;
      transform-origin: top center; /* papan tergantung dari atas */
      transition: transform 0.1s ease-out;
      cursor: pointer;
    }

    .visit-string {
      position: absolute;
      top: -20px;
      left: 50%;
      transform: translateX(-50%);
      width: 2px;
      height: 20px;
      background: #555;
    }

    .visit-card {
      background: #fff;
      border-radius: 20px;
      padding: 25px 40px;
      box-shadow: 0 12px 28px rgba(0,0,0,0.1);
      text-align: center;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .visit-card:hover {
      transform: scale(1.03);
      box-shadow: 0 16px 36px rgba(0,0,0,0.15);
    }

    .visit-title { font-size: 1.3rem; font-weight: 700; color: #6a11cb; margin-bottom: 1rem; }
    .visit-time { font-size: 1.25rem; font-weight: 600; margin: 0.5rem 0; color: #333; }

    /* --- Animations --- */
    @keyframes fadeSlideDown { 0% { opacity: 0; transform: translateY(-50px);} 100% { opacity: 1; transform: translateY(0);} }
    @keyframes fadeSlideLeft { 0% { opacity: 0; transform: translateX(-50px);} 100% { opacity: 1; transform: translateX(0);} }
    @keyframes fadeSlideRight { 0% { opacity: 0; transform: translateX(50px);} 100% { opacity: 1; transform: translateX(0);} }

    /* --- Responsive --- */
    @media (max-width: 900px) {
      .dashboard-container {
        flex-direction: column;
        align-items: center;
        padding: 40px 5vw;
      }
      .left-content { text-align: center; margin-bottom: 2rem; }
    }
  </style>
</head>
<body>
  <!-- Particle Canvas -->
  <canvas id="particleCanvas"></canvas>

  <div class="main-bg"></div>

  <div class="dashboard-container">
    <!-- Left Panel -->
    <div class="left-content" data-aos="fade-right" data-aos-duration="1000">
      <div class="dashboard-title">Dashboard<br>Tamu</div>
      <div class="dashboard-subtitle">
        Catat kunjunganmu secara cepat dan mudah tanpa ribet
      </div>
      <a href="input_tamu.php" class="btn-gradient">Mulai Catat</a>
    </div>

    <!-- Clock & Visit -->
    <div class="clock-section" data-aos="fade-left" data-aos-duration="1000">
      <div class="clock-icon">
        <!-- Jam Analog -->
        <svg class="clock-svg" viewBox="0 0 100 100">
          <circle cx="50" cy="50" r="48" fill="#a1c4fd" />
          <rect id="hourHand" x="48.5" y="20" width="3" height="25" rx="1.5" fill="#2575fc" />
          <rect id="minuteHand" x="49" y="10" width="2" height="35" rx="1" fill="#2575fc" />
          <rect id="secondHand" x="49.5" y="5" width="1" height="40" rx="0.5" fill="#ff4c4c" />
          <circle cx="50" cy="50" r="2" fill="#2575fc" />
        </svg>
        <div id="digitalClock"></div>
      </div>

      <!-- Hanging Visit Card -->
      <div class="visit-card-hanging" id="hangingCard">
        <div class="visit-string"></div>
        <div class="visit-card">
          <div class="visit-title">Waktu Ideal Kunjungan :</div>
          <div class="visit-time">08.00 - 09.30</div>
          <div class="visit-time">10.00 - 12.00</div>
          <div class="visit-time">13.00 - 14.30</div>
        </div>
      </div>
    </div>
  </div>

  <!-- JS Clock -->
  <script>
    function updateClock() {
      const now = new Date();
      const hours = now.getHours();
      const minutes = now.getMinutes();
      const seconds = now.getSeconds();

      const hourDeg = ((hours % 12) + minutes / 60) * 30;
      const minuteDeg = (minutes + seconds / 60) * 6;
      const secondDeg = seconds * 6;

      document.getElementById('hourHand').setAttribute('transform', `rotate(${hourDeg} 50 50)`);
      document.getElementById('minuteHand').setAttribute('transform', `rotate(${minuteDeg} 50 50)`);
      document.getElementById('secondHand').setAttribute('transform', `rotate(${secondDeg} 50 50)`);

      const pad = n => n.toString().padStart(2, '0');
      document.getElementById('digitalClock').textContent =
        `${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
  </script>

  <!-- Particle JS -->
  <script>
    const canvas = document.getElementById('particleCanvas');
    const ctx = canvas.getContext('2d');
    let particlesArray;

    function initParticles() {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight / 2;
      particlesArray = [];
      for(let i=0;i<100;i++){
        particlesArray.push({
          x: Math.random()*canvas.width,
          y: Math.random()*canvas.height,
          size: Math.random()*3+1,
          speed: Math.random()*1+0.5
        });
      }
    }

    function animateParticles(){
      ctx.clearRect(0,0,canvas.width,canvas.height);
      particlesArray.forEach(p=>{
        p.x += p.speed;
        if(p.x>canvas.width) p.x=0;
        ctx.beginPath();
        ctx.arc(p.x,p.y,p.size,0,Math.PI*2);
        ctx.fillStyle='rgba(255,255,255,0.7)';
        ctx.fill();
      });
      requestAnimationFrame(animateParticles);
    }

    window.addEventListener('resize', () => initParticles());
    initParticles();
    animateParticles();
  </script>

  <!-- Hanging Card Horizontal JS -->
  <script>
    const hangingCard = document.getElementById('hangingCard');

    hangingCard.addEventListener('mousemove', (e) => {
      const rect = hangingCard.getBoundingClientRect();
      const x = e.clientX - rect.left; // posisi kursor relatif ke card
      const offsetX = x - rect.width / 2; // jarak dari tengah card
      const rotateZ = (offsetX / (rect.width / 2)) * 10; // ±10° rotasi horizontal
      hangingCard.style.transform = `rotate(${rotateZ}deg)`; 
    });

    hangingCard.addEventListener('mouseleave', () => {
      hangingCard.style.transform = `rotate(0deg)`; // kembali normal
    });
  </script>

  <!-- AOS -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, once: true });
  </script>
</body>
</html>
