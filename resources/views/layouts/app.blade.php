<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Notification Component -->
        @if(session('notification'))
        <div id="notification-overlay" class="notification-overlay">
            <div class="notification-box">
                <div class="notification-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <h3 class="notification-title">Berhasil!</h3>
                <p class="notification-message">{{ session('notification') }}</p>
                <button onclick="closeNotification()" class="notification-button">OK</button>
            </div>
        </div>

        <style>
        .notification-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: fadeIn 0.3s ease-in-out;
        }

        .notification-box {
            background: white;
            border-radius: 16px;
            padding: 40px 50px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            animation: slideIn 0.4s ease-out;
        }

        .notification-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 24px;
            animation: scaleIn 0.5s ease-out 0.2s backwards;
        }

        .notification-icon svg {
            color: white;
            animation: checkmark 0.6s ease-out 0.4s backwards;
        }

        .notification-title {
            font-size: 28px;
            font-weight: 700;
            color: #1a202c;
            margin: 0 0 12px 0;
            animation: slideUp 0.4s ease-out 0.3s backwards;
        }

        .notification-message {
            font-size: 16px;
            color: #4a5568;
            margin: 0 0 30px 0;
            line-height: 1.6;
            animation: slideUp 0.4s ease-out 0.4s backwards;
        }

        .notification-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            animation: slideUp 0.4s ease-out 0.5s backwards;
        }

        .notification-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }

        .notification-button:active {
            transform: translateY(0);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes checkmark {
            0% {
                stroke-dasharray: 0, 100;
                stroke-dashoffset: 0;
            }
            100% {
                stroke-dasharray: 100, 100;
                stroke-dashoffset: 0;
            }
        }

        @keyframes fadeOut {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }

        .notification-overlay.closing {
            animation: fadeOut 0.3s ease-in-out forwards;
        }

        .notification-overlay.closing .notification-box {
            animation: slideOut 0.3s ease-in forwards;
        }

        @keyframes slideOut {
            from {
                transform: translateY(0);
                opacity: 1;
            }
            to {
                transform: translateY(-50px);
                opacity: 0;
            }
        }
        </style>

        <script>
        function closeNotification() {
            const overlay = document.getElementById('notification-overlay');
            overlay.classList.add('closing');
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }

        // Auto close after 3 seconds
        setTimeout(() => {
            const overlay = document.getElementById('notification-overlay');
            if (overlay) {
                closeNotification();
            }
        }, 3000);

        // Close on overlay click
        document.getElementById('notification-overlay').addEventListener('click', function(e) {
            if (e.target === this) {
                closeNotification();
            }
        });
        </script>
        @endif
    </body>
</html>