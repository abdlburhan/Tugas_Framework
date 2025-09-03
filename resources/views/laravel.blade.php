<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Laravel Page - Abdul Burhanudin</title>

  {{-- Internal CSS --}}
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #ffffff;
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
    max-width: 20%;       
    height: auto;         
    border-radius: 15px;  
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
    }
    
    .content {
      padding: 30px;
    }
    h1 {
      color: #e53e3e;
    }
    h2 {
      color: #2d3748;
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
    <a href="/laravel">Laravel</a>
  </div>

  <div class="banner">
    <img src="{{ asset('images/laravel.png') }}" alt="Banner Laravel">
  </div>

  <div class="content">
    <h1>Apa Itu Laravel?</h1>
    <p>
      Laravel adalah <strong>framework aplikasi web berbasis PHP</strong> 
      yang dirancang untuk mempermudah developer membangun aplikasi modern.
    </p>

    <h2>Fitur Utama Laravel</h2>
    <ul>
      <li><strong>MVC (Model–View–Controller)</strong> — membuat kode lebih rapi dan terstruktur.</li>
      <li><strong>Sintaks elegan & ekspresif</strong> — mudah dibaca dan dipelihara.</li>
      <li><strong>Routing sederhana</strong> — memetakan URL ke fungsi/aksi dengan mudah.</li>
      <li><strong>ORM Eloquent</strong> — interaksi dengan database tanpa query SQL mentah.</li>
      <li><strong>Fitur bawaan lengkap</strong> — autentikasi, session, middleware, Blade template, API, queue, dan testing.</li>
      <li><strong>Ekosistem luas</strong> — banyak package tersedia untuk berbagai kebutuhan.</li>
      <li><strong>Komunitas besar</strong> — dokumentasi dan dukungan komunitas melimpah.</li>
    </ul>

    <p>
      Singkatnya, <span class="laravel">Laravel</span> adalah alat bantu yang mempercepat dan mempermudah pembuatan aplikasi web dengan PHP, 
      sehingga hasilnya lebih rapi, aman, dan modern.
    </p>
  </div>

  <footer>
        © 2025 Abdul Burhanudin | Dibuat dengan Laravel
    </footer>
</body>
</html>
