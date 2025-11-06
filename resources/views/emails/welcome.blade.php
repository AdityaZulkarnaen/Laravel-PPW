<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di HireWay</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .email-body {
            padding: 40px 30px;
            color: #333333;
            line-height: 1.6;
        }
        .email-body h2 {
            color: #667eea;
            font-size: 22px;
            margin-bottom: 20px;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 25px 0;
            border-radius: 5px;
        }
        .info-box p {
            margin: 10px 0;
            font-size: 15px;
        }
        .info-box strong {
            color: #667eea;
            font-weight: 600;
        }
        .btn-container {
            text-align: center;
            margin: 30px 0;
        }
        .btn-primary {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666666;
            font-size: 14px;
        }
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #667eea, transparent);
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>🎉 Selamat Datang di HireWay!</h1>
        </div>

        <!-- Body -->
        <div class="email-body">
            <h2>Halo, {{ $userData['name'] }}!</h2>
            
            <p>Terima kasih telah mendaftar di <strong>HireWay</strong>, platform terbaik untuk menemukan pekerjaan impian Anda!</p>
            
            <p>Akun Anda telah berhasil dibuat dan siap digunakan. Berikut adalah informasi akun Anda:</p>

            <!-- Info Box -->
            <div class="info-box">
                <p><strong>Email:</strong> {{ $userData['email'] }}</p>
                <p><strong>Nama:</strong> {{ $userData['name'] }}</p>
                <p><strong>Tanggal Registrasi:</strong> {{ $userData['registered_at'] }}</p>
            </div>

            <div class="divider"></div>

            <p>Sekarang Anda dapat:</p>
            <ul>
                <li>✅ Mencari lowongan pekerjaan terbaru</li>
                <li>✅ Melamar pekerjaan yang sesuai dengan keahlian Anda</li>
                <li>✅ Menyimpan lowongan favorit</li>
                <li>✅ Melengkapi profil untuk meningkatkan peluang diterima</li>
            </ul>

            <!-- CTA Button -->
            <div class="btn-container">
                <a href="{{ url('/') }}" class="btn-primary">Mulai Jelajahi Lowongan</a>
            </div>

            <p style="margin-top: 30px; font-size: 14px; color: #666;">
                Jika Anda tidak merasa mendaftar di HireWay, abaikan email ini.
            </p>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p>&copy; {{ date('Y') }} HireWay. All rights reserved.</p>
            <p>Email otomatis, mohon tidak membalas email ini.</p>
        </div>
    </div>
</body>
</html>
