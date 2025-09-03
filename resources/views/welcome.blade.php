<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Abdul Burhanudin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ebf8ff, #bee3f8);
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
        
        .content {
            padding: 50px;
            text-align: center;
        }
        h1 {
            color: #2c5282;
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        p {
            font-size: 1.2em;
            max-width: 700px;
            margin: auto;
            line-height: 1.6;
        }
    
        .card {
            background: white;
            padding: 25px;
            margin: 40px auto;
            max-width: 600px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: left;
        }
        .card h2 {
            color: #2b6cb0;
            margin-bottom: 12px;
        }
        .card ul {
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
        <a href="/home">Home</a>
        <a href="/laravel" onclick="return confirmLaravel()">Laravel</a>
    </div>

    <div class="content">
        <h1>Selamat Datang di Website Abdul Burhanudin</h1>
        <p>
            Ini adalah halaman utama (Welcome Page) dari aplikasi Laravel sederhana.
            Gunakan menu navigasi di atas untuk menjelajahi halaman lainnya.
        </p>

        <div class="card">
            <h2>Kenapa Belajar Framework?</h2>
            <ul>
                <li>🚀 Mempercepat proses pengembangan</li>
                <li>📚 Kode lebih rapi dan terstruktur</li>
                <li>🔒 Lebih aman dan terstandarisasi</li>
                <li>🤝 Mendukung kerja tim</li>
            </ul>
        </div>
    </div>

    <footer>
        © 2025 Abdul Burhanudin | Dibuat dengan Laravel
    </footer>

    <script>
        function confirmLaravel() {
            return confirm('Apakah Anda yakin ingin langsung pergi ke halaman Laravel?');
        }
    </script>
</body>
</html>
