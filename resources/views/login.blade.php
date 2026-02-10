<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 400px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: fadeIn 0.8s ease;
        }

        .card h2 {
            margin-bottom: 10px;
        }

        .card p {
            color: #777;
            margin-bottom: 20px;
        }

        .card input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.3s;
        }

        .card input:focus {
            border-color: #667eea;
        }

        .card button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 10px;
            background: #667eea;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .card button:hover {
            background: #5a67d8;
        }

        .card span {
            display: block;
            margin-top: 15px;
            font-size: 14px;
        }

        .card a {
            color: #667eea;
            text-decoration: none;
        }

        .alert {
            background: #ffe0e0;
            color: #d8000c;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 14px;
            text-align: left;
        }
        
        .alert-success {
            background: #e0ffe7;
            color: #2f855a;
        }

        .alert ul {
            margin-left: 20px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="container">
    <form class="card" method="POST" action="{{ route('login') }}">
        @csrf
        <h2>Login</h2>
        <p>Selamat datang kembali 👋</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Masuk</button>

        <span>
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar</a>
        </span>
    </form>
</div>

<script>
    const inputs = document.querySelectorAll("input");

    inputs.forEach(input => {
        input.addEventListener("focus", () => {
            input.style.background = "#f0f4ff";
        });

        input.addEventListener("blur", () => {
            input.style.background = "#fff";
        });
    });
</script>
</body>
</html>
