<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Home Page - Abdul Burhanudin</title>

  {{-- Internal CSS --}}
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
      color: #333;
    }

    .navbar {
      background: #2c5282;
      padding: 12px 20px;
    }
    .navbar a {
      color: white;
      text-decoration: none;
      margin-right: 15px;
      font-weight: bold;
      padding: 6px 10px;
      border-radius: 6px;
      transition: background 0.3s;
    }
    .navbar a:hover {
      background: #2b6cb0;
    }

    .banner {
    width: 100%;
    text-align: center; 
    margin: 20px 0;
    }  
    .banner img {
    max-width: 70%;       
    height: auto;         
    border-radius: 15px;  
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
    }

    .content {
      padding: 30px;
    }
    h1 {
      color: #2d3748;
    }
    h2 {
      color: #4a5568;
      margin-top: 20px;
    }
    ul {
      line-height: 1.8;
    }
    
    footer {
        text-align: center;
        padding: 15px;
        background: #2c5282;
        color: white;
        margin-top: 40px;
    }
  </style>
</head>
<body>
  
  <div class="navbar">
    <a href="/welcome">Welcome</a>
    <a href="/home">Home</a>
    <a href="/laravel" onclick="return confirmLaravel()">Laravel</a>
  </div>

  <div class="banner">
    <img src="{{ asset('images/framework.png') }}" alt="Banner Framework">
  </div>

  <div class="content">
    <h1>Framework Web</h1>

    <p>
      Framework web adalah kerangka kerja yang membantu developer membangun website atau aplikasi web dengan lebih cepat, 
      terstruktur, dan mudah dipelihara. 
      Ibaratnya seperti pondasi dan peralatan siap pakai, sehingga tidak perlu membuat semuanya dari nol.
    </p>

    <h2>Manfaat Framework Web</h2>
    <ul>
      <li><strong>Mempercepat pengembangan</strong> — sudah ada fitur dasar seperti routing, autentikasi, dan koneksi database.</li>
      <li><strong>Kode lebih terstruktur</strong> — mudah dibaca, dipahami, dan dipelihara.</li>
      <li><strong>Keamanan lebih baik</strong> — banyak framework melindungi dari SQL Injection, XSS, CSRF, dll.</li>
      <li><strong>Mendukung kerja tim</strong> — standar penulisan kode jelas sehingga memudahkan kolaborasi.</li>
    </ul>

    <h2>Contoh Framework Web Populer</h2>
    <ul>
      <li>Laravel (PHP)</li>
      <li>Django (Python)</li>
      <li>Express (Node.js)</li>
      <li>Spring Boot (Java)</li>
      <li>React.js (JavaScript - Frontend)</li>
    </ul>
  </div>

  {{-- Internal JavaScript --}}
  <script>
    function confirmLaravel() {
      return confirm('Apakah Anda yakin ingin pergi ke halaman Laravel?');
    }
  </script>

  <footer>
        © 2025 Abdul Burhanudin | Dibuat dengan Laravel
    </footer>
</body>
</html>
