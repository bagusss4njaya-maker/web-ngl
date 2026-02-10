<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Terkirim</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #8360c3, #2ebf91);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }

        .card {
            background: white;
            padding: 40px 35px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 45px rgba(0,0,0,0.2);
            animation: pop 0.6s ease;
            max-width: 420px;
            width: 90%;
        }

        .card h2 {
            margin-bottom: 10px;
            color: #2ebf91;
            font-size: 26px;
        }

        .card p {
            color: #666;
            margin-bottom: 25px;
            font-size: 15px;
        }

        a.btn {
            display: inline-block;
            padding: 12px 22px;
            border: none;
            border-radius: 14px;
            background: #8360c3;
            color: white;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration: none;
        }

        a.btn:hover {
            background: #6f4bb8;
        }

        @keyframes pop {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>✅ Pesan sukses dikirim</h2>
    <p>Confession kamu sudah terkirim secara anonim 💌</p>

    <a href="{{ route('user.dashboard') }}" class="btn">Kembali ke Beranda</a>
</div>

</body>
</html>
