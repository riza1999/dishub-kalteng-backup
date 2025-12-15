<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - Dishub Kalteng</title>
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
            background: linear-gradient(to bottom right, #fef2f2, #fed7aa);
            position: relative;
        }

        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(to bottom right, #111827, #7f1d1d);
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
            background: #fca5a5;
        }

        .blur-2 {
            bottom: 80px;
            left: 80px;
            width: 256px;
            height: 256px;
            background: #fdba74;
        }

        @media (prefers-color-scheme: dark) {
            .blur-1 {
                background: #dc2626;
            }

            .blur-2 {
                background: #ea580c;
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

        .shield-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto;
        }

        .title {
            font-size: 96px;
            font-weight: bold;
            background: linear-gradient(to right, #dc2626, #ea580c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin: 16px 0;
        }

        @media (prefers-color-scheme: dark) {
            .title {
                background: linear-gradient(to right, #f87171, #fb923c);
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
            background: linear-gradient(to right, #dc2626, #ea580c);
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
            .shield-icon {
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

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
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

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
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

        .shield {
            animation: shake 0.5s ease-in-out;
        }

        .lock-pulse {
            animation: pulse 2s ease-in-out infinite;
        }
    </style>
</head>

<body>
    <!-- Background blur elements -->
    <div class="blur-bg blur-1"></div>
    <div class="blur-bg blur-2"></div>

    <div class="container">
        <div class="content">
            <!-- Shield Icon -->
            <div class="icon-wrapper shield">
                <svg class="shield-icon" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Shield -->
                    <path d="M50 10 L20 25 L20 50 C20 70 35 85 50 90 C65 85 80 70 80 50 L80 25 Z" fill="#DC2626"
                        stroke="#991B1B" stroke-width="2" />
                    <path d="M50 15 L25 28 L25 50 C25 67 38 80 50 85 C62 80 75 67 75 50 L75 28 Z" fill="#EF4444"
                        stroke="#991B1B" stroke-width="1.5" />

                    <!-- Lock -->
                    <g class="lock-pulse">
                        <rect x="42" y="48" width="16" height="18" rx="2" fill="#FEE2E2" stroke="#991B1B"
                            stroke-width="1.5" />
                        <path d="M45 48 L45 42 C45 39 47 37 50 37 C53 37 55 39 55 42 L55 48" stroke="#991B1B"
                            stroke-width="2" fill="none" stroke-linecap="round" />
                        <circle cx="50" cy="57" r="2" fill="#991B1B" />
                        <line x1="50" y1="59" x2="50" y2="62" stroke="#991B1B"
                            stroke-width="1.5" stroke-linecap="round" />
                    </g>
                </svg>
            </div>

            <!-- 403 Text -->
            <h1 class="title fade-in fade-delay-1">403</h1>

            <!-- Message -->
            <div class="fade-in fade-delay-2">
                <h2 class="subtitle">Akses Ditolak</h2>
                <p class="description">
                    Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.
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
