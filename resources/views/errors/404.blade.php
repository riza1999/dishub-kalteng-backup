<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tidak Ditemukan - Dishub Kalteng</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        body {
            background: linear-gradient(to bottom right, #eff6ff, #e0e7ff);
            position: relative;
        }

        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(to bottom right, #111827, #312e81);
            }
        }

        .blur-bg {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.2;
            pointer-events: none;
        }

        .blur-1 {
            top: 80px;
            right: 80px;
            width: 256px;
            height: 256px;
            background: #93c5fd;
        }

        .blur-2 {
            bottom: 80px;
            left: 80px;
            width: 256px;
            height: 256px;
            background: #a5b4fc;
        }

        @media (prefers-color-scheme: dark) {
            .blur-1 {
                background: #2563eb;
            }

            .blur-2 {
                background: #4f46e5;
            }
        }

        .container {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px;
            position: relative;
        }

        .content {
            max-width: 512px;
            width: 100%;
            text-align: center;
        }

        .icon-wrapper {
            margin-bottom: 8px;
        }

        .car-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto;
        }

        .title {
            font-size: 96px;
            font-weight: bold;
            background: linear-gradient(to right, #2563eb, #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin: 16px 0;
        }

        @media (prefers-color-scheme: dark) {
            .title {
                background: linear-gradient(to right, #60a5fa, #818cf8);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
        }

        .subtitle {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 8px;
        }

        @media (prefers-color-scheme: dark) {
            .subtitle {
                color: #ffffff;
            }
        }

        .description {
            font-size: 14px;
            color: #4b5563;
            line-height: 1.5;
            max-width: 448px;
            margin: 0 auto 24px;
        }

        @media (prefers-color-scheme: dark) {
            .description {
                color: #d1d5db;
            }
        }

        .buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(to right, #2563eb, #4f46e5);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #e5e7eb;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .btn-secondary:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        @media (prefers-color-scheme: dark) {
            .btn-secondary {
                background: #1f2937;
                color: #e5e7eb;
                border-color: #374151;
            }
        }

        .footer {
            margin-top: auto;
            padding-top: 12px;
            font-size: 12px;
            color: #6b7280;
        }

        @media (prefers-color-scheme: dark) {
            .footer {
                color: #9ca3af;
            }
        }

        @media (max-width: 640px) {
            .car-icon {
                width: 56px;
                height: 56px;
            }

            .title {
                font-size: 72px;
            }

            .subtitle {
                font-size: 14px;
            }

            .description {
                font-size: 12px;
            }

            .buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
            }

            .blur-1,
            .blur-2 {
                width: 160px;
                height: 160px;
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .fade-delay-1 {
            animation-delay: 0.1s;
            opacity: 0;
        }

        .fade-delay-2 {
            animation-delay: 0.2s;
            opacity: 0;
        }

        .car {
            animation: float 2s ease-in-out infinite;
        }

        .wheel {
            animation: spin 1s linear infinite;
        }
    </style>
</head>

<body>
    <!-- Background blur elements -->
    <div class="blur-bg blur-1"></div>
    <div class="blur-bg blur-2"></div>

    <div class="container">
        <div class="content">
            <!-- Car Icon -->
            <div class="icon-wrapper car">
                <svg class="car-icon" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 60 L25 45 L40 40 L60 40 L75 45 L80 60 Z" fill="#3B82F6" stroke="#1E40AF"
                        stroke-width="1.5" />
                    <rect x="22" y="60" width="56" height="12" rx="3" fill="#2563EB" stroke="#1E40AF"
                        stroke-width="1.5" />
                    <path d="M30 45 L35 42 L50 42 L50 52 L30 52 Z" fill="#93C5FD" stroke="#1E40AF" stroke-width="1" />
                    <path d="M55 42 L70 42 L72 45 L72 52 L55 52 Z" fill="#93C5FD" stroke="#1E40AF" stroke-width="1" />
                    <g class="wheel">
                        <circle cx="32" cy="72" r="7" fill="#1F2937" stroke="#374151" stroke-width="2" />
                        <circle cx="32" cy="72" r="4" fill="#6B7280" />
                    </g>
                    <g class="wheel">
                        <circle cx="68" cy="72" r="7" fill="#1F2937" stroke="#374151" stroke-width="2" />
                        <circle cx="68" cy="72" r="4" fill="#6B7280" />
                    </g>
                    <circle cx="79" cy="57" r="2" fill="#FCD34D" />
                </svg>
            </div>

            <!-- 404 Text -->
            <h1 class="title fade-in fade-delay-1">404</h1>

            <!-- Message -->
            <div class="fade-in fade-delay-2">
                <h2 class="subtitle">Halaman Tidak Ditemukan</h2>
                <p class="description">
                    Sepertinya halaman yang kamu cari tidak tersedia atau sudah dipindahkan.
                </p>
            </div>

            <!-- Buttons -->
            <div class="buttons fade-in fade-delay-2">
                <a href="{{ route('landing') }}" class="btn btn-primary">Kembali ke Beranda</a>
                <button onclick="window.history.back()" class="btn btn-secondary">Halaman Sebelumnya</button>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer fade-in fade-delay-2">
            <p>&copy; <span id="year"></span> Dinas Perhubungan Kalimantan Tengah</p>
        </footer>
    </div>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>

</html>
