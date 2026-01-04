<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Dibatasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- APPLE DESIGN SYSTEM --- */
        body {
            background-color: #000000;
            font-family: 'Inter', -apple-system, sans-serif;
            color: #F5F5F7;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Background Spotlight (Aurora Effect) */
        .spotlight {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0, 113, 227, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            animation: pulse 8s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: 0.8; transform: translate(-50%, -50%) scale(1.2); }
        }

        /* Glass Card */
        .apple-card {
            position: relative;
            z-index: 10;
            background: rgba(28, 28, 30, 0.6); /* Apple Dark Surface */
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 60px 40px;
            border-radius: 30px;
            text-align: center;
            max-width: 480px;
            width: 90%;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            animation: floatUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes floatUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* Icon Container */
        .icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3a3a3c, #1c1c1e);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px auto;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.05);
        }

        /* Typography */
        h1 {
            font-size: 48px;
            font-weight: 700;
            letter-spacing: -0.03em;
            margin-bottom: 12px;
            background: linear-gradient(to bottom, #ffffff, #86868b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            font-size: 17px;
            color: #86868b; /* Apple Secondary Text */
            line-height: 1.5;
            margin-bottom: 40px;
            font-weight: 400;
        }

        /* Apple Button */
        .btn-apple {
            display: inline-block;
            background-color: #0071e3; /* Apple Blue */
            color: white;
            padding: 12px 32px;
            border-radius: 99px;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s cubic-bezier(0.25, 0.1, 0.25, 1);
        }

        .btn-apple:hover {
            background-color: #0077ed;
            transform: scale(1.02);
            box-shadow: 0 0 20px rgba(0, 113, 227, 0.4);
        }

        /* Technical Info Pill */
        .tech-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            background: rgba(255,255,255,0.05);
            border-radius: 8px;
            font-family: monospace;
            font-size: 11px;
            color: #6e6e73;
            margin-top: 30px;
            border: 1px solid rgba(255,255,255,0.05);
        }
    </style>
</head>
<body>

    <div class="spotlight"></div>

    <div class="apple-card">
        
        <div class="icon-wrapper">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#F5F5F7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
        </div>

        <h1>403 Forbidden</h1>
        
        <p class="subtitle">
            Halaman ini eksklusif untuk Administrator.<br>
            Akun Anda tidak memiliki izin untuk melihat atau mengubah konten ini.
        </p>

        <a href="{{ route('dashboard') }}" class="btn-apple">
            Kembali ke Dashboard
        </a>

        <br>

        <div class="tech-pill">
            <span>ERROR 403</span>
            <span style="color: #424245;">|</span>
            <span>CLIENT IP: {{ request()->ip() }}</span>
        </div>

    </div>

</body>
</html>