<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reservasi - Sistem Reservasi Online</title>
  <link rel="icon" href="/images/logo.png" type="image/png">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi gelembung */
    body {
      background: radial-gradient(circle at top, #dbeafe 0%, #1e3a8a 100%);
      overflow: hidden;
    }

    .bubble {
      position: absolute;
      bottom: -100px;
      background: rgba(255, 255, 255, 0.15);
      border-radius: 50%;
      animation: rise 10s infinite ease-in;
    }

    @keyframes rise {
      0% {
        transform: translateY(0) scale(1);
        opacity: 0.6;
      }
      100% {
        transform: translateY(-120vh) scale(0.5);
        opacity: 0;
      }
    }
  </style>
</head>
<body class="relative min-h-screen flex flex-col justify-center items-center text-white text-center">

  <!-- Gelembung -->
  <script>
    for (let i = 0; i < 25; i++) {
      const bubble = document.createElement('div');
      bubble.classList.add('bubble');
      const size = Math.random() * 60 + 20;
      bubble.style.width = size + 'px';
      bubble.style.height = size + 'px';
      bubble.style.left = Math.random() * 100 + 'vw';
      bubble.style.animationDuration = 5 + Math.random() * 10 + 's';
      document.body.appendChild(bubble);
    }
  </script>

  <!-- Konten -->
  <main class="z-10 relative p-6">
    <h1 class="text-4xl md:text-6xl font-bold mb-4 animate-fade-in">Selamat Datang di <span class="text-blue-300">Reservasi</span></h1>
    <p class="text-lg md:text-xl text-blue-100 animate-fade-in" style="animation-delay: 0.2s;">Sistem reservasi online yang cepat, modern, dan efisien.</p>
    <a href="/user" class="inline-block mt-8 bg-white text-blue-700 font-semibold px-6 py-3 rounded-full shadow-xl transition hover:bg-blue-100 animate-fade-in" style="animation-delay: 0.4s;">
      Masuk Sekarang
    </a>
  </main>

  <!-- Animasi CSS -->
  <style>
    @keyframes fade-in {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .animate-fade-in {
      opacity: 0;
      animation: fade-in 1s ease-out forwards;
    }
  </style>

</body>
</html>
