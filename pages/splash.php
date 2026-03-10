<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ciber y Papelería CICs</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
    }

    body {
      height: 100vh;
      background: linear-gradient(135deg, #b998d9, #d3bee8); /* Morado más claro */
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      overflow: hidden;
    }

    .splash-container {
      text-align: center;
      animation: fadeIn 2s ease-out forwards;
    }

    .logo-circle {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: white;
      margin: 0 auto 25px auto;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 0 20px rgba(0,0,0,0.2);
    }

    .logo-circle img {
      width: 80px;
      height: 80px;
    }

    h1 {
      font-size: 2.4rem;
      font-weight: bold;
      letter-spacing: 1px;
      margin-bottom: 10px;
    }

    p {
      font-size: 1.2rem;
      font-style: italic;
      color: #eee;
    }

    .loader {
      display: flex;
      justify-content: center;
      margin-top: 30px;
    }

    .dot {
      width: 14px;
      height: 14px;
      background-color: white;
      border-radius: 50%;
      margin: 0 5px;
      animation: bounce 1.5s infinite;
    }

    .dot:nth-child(2) {
      animation-delay: 0.3s;
    }

    .dot:nth-child(3) {
      animation-delay: 0.6s;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes fadeOut {
      to {
        opacity: 0;
        transform: scale(0.95);
      }
    }

    @keyframes bounce {
      0%, 80%, 100% {
        transform: translateY(0);
      }
      40% {
        transform: translateY(-10px);
      }
    }
  </style>
</head>
<body>
  <div class="splash-container">
    <div class="logo-circle">
      <img src="../assets/img/logo.jpeg" alt="Logo CICS">
    </div>
    <h1>Bienvenido a Ciber y Papelería CICs</h1>
    <p>Tu tecnología y creatividad en un solo lugar</p>
    <div class="loader">
      <div class="dot"></div>
      <div class="dot"></div>
      <div class="dot"></div>
    </div>
  </div>

  <script>
    setTimeout(() => {
      document.querySelector('.splash-container').style.animation = 'fadeOut 1s forwards';
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 1000);
    }, 3000);
  </script>
</body>
</html> 
