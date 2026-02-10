<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Confession Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #8360c3, #2ebf91);
            min-height: 100vh;
            color: #333;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            padding: 20px 40px;
            color: white;
        }

        .navbar h1 {
            font-weight: 600;
        }

        .user {
            font-size: 14px;
        }

        /* CONTAINER */
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            animation: fadeUp 0.7s ease;
        }

        .card h2 {
            margin-bottom: 10px;
        }

        .card p {
            color: #666;
            margin-bottom: 15px;
        }

        /* FORM */
        form {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        form label {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            color: #444;
        }

        /* INPUT FROM & TO */
        form input[type="text"] {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #ddd;
            outline: none;
            margin-bottom: 10px;
            transition: 0.3s;
            font-size: 14px;
        }

        form input[type="text"]:focus {
            border-color: #8360c3;
            box-shadow: 0 0 0 2px rgba(131, 96, 195, 0.15);
        }

        /* TEXTAREA */
        textarea {
            width: 100%;
            height: 120px;
            border-radius: 12px;
            border: 1px solid #ddd;
            padding: 12px;
            resize: none;
            outline: none;
            font-size: 14px;
        }

        textarea:focus {
            border-color: #8360c3;
            box-shadow: 0 0 0 2px rgba(131, 96, 195, 0.15);
        }

        /* INFO */
        .info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 8px;
        }

        .info span {
            font-size: 13px;
            color: #777;
        }

        /* BUTTON */
        button {
            padding: 10px 18px;
            border: none;
            border-radius: 12px;
            background: #8360c3;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #6f4bb8;
        }
        
        button.logout-btn {
            background: transparent;
            border: 1px solid white;
            margin-left: 10px;
        }
        
        button.logout-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        /* SECOND CARD */
        .secondary {
            background: rgba(255,255,255,0.95);
        }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 20px;
            color: white;
            font-size: 14px;
        }
        
        .alert-error {
            background: #ffe0e0;
            color: #d8000c;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        /* ANIMATION */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* CONFESSION ITEM */
        .confession-item {
            background: linear-gradient(145deg, #ffffff, #f9f9f9);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08); /* Lebih tebal bayangannya */
            border-left: 8px solid #8360c3; /* Aksen tema tebal */
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .confession-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(131, 96, 195, 0.2);
        }

        /* Dekorasi background kecil agar sesuai tema */
        .confession-item::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, transparent 50%, rgba(131, 96, 195, 0.1) 50%);
            border-radius: 0 0 0 60px;
        }

        .confession-item:last-child {
            margin-bottom: 10px;
        }

        .confession-header {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #eee;
        }

        .confession-header strong {
            color: #8360c3;
            font-weight: 700;
            font-size: 14px;
        }

        .confession-body {
            font-size: 16px; /* Lebih besar */
            color: #333;
            line-height: 1.6;
            font-weight: 500; /* Lebih tebal */
            margin-bottom: 10px;
            font-style: italic;
        }

        /* SCROLLABLE FEED */
        .feed-container {
            max-height: 500px;
            overflow-y: auto;
            padding: 15px 5px; /* Padding atas-bawah ditambah agar hover tidak terpotong */
        }

        .feed-container::-webkit-scrollbar {
            width: 5px;
        }
        
        .feed-container::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 10px;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <h1>Confess✨</h1>
    <div>
        <span class="user">Hi, {{ $username }}</span>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="logout-btn">Log Out</button>
        </form>
    </div>
</header>

<main class="container">
    <section class="card">
        <h2>Kirim Confession</h2>
        <p>Tulis pesan anonim kamu di sini 💌</p>

        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('user.store') }}">
            @csrf
            <label>From :</label>
            <input type="text" name="from" placeholder="Anonim / Nama samaran" value="{{ old('from') }}" required>

            <label>To :</label>
            <input type="text" name="to" placeholder="Untuk siapa" value="{{ old('to') }}" required>

            <label>Message :</label>
            <textarea 
                name="message" 
                placeholder="Tulis confession kamu..." 
                maxlength="250" 
                required
            >{{ old('message') }}</textarea>

            <div class="info">
                <span id="charCount">0 / 250</span>
                <button type="submit">Kirim</button>
            </div>
        </form>
    </section>

    <section class="card secondary">
        <h2>💌 Confession Terbaru</h2>
        <p>Pesan-pesan yang baru masuk:</p>
        
        <div class="feed-container">
            @forelse ($confessions as $confession)
                <div class="confession-item">
                    <div class="confession-header">
                        <span>From: <strong>{{ $confession->from }}</strong></span>
                        <span>To: <strong>{{ $confession->to }}</strong></span>
                    </div>
                    <div class="confession-body">
                        "{{ $confession->message }}"
                    </div>
                    <small style="color: #aaa; font-size: 11px; display: block; margin-top: 5px;">
                        {{ $confession->created_at->diffForHumans() }}
                    </small>
                </div>
            @empty
                <p style="text-align: center; margin-top: 20px;">Belum ada confession 😢</p>
            @endforelse
        </div>
    </section>
</main>

<footer>
    <p>© 2026 Confess App</p>
</footer>

<script>
    const textarea = document.querySelector("textarea");
    const counter = document.getElementById("charCount");

    // Initialize count if there is old input
    if (textarea.value.length > 0) {
        counter.textContent = `${textarea.value.length} / 250`;
    }

    textarea.addEventListener("input", () => {
        counter.textContent = `${textarea.value.length} / 250`;
    });
</script>
</body>
</html>
