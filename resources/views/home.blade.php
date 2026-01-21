<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica', 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Navigation */
        nav {
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 280px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background-color: #dc2626;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
            flex-shrink: 0;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .logo-text strong {
            color: #1e40af;
            font-size: 13px;
            font-weight: 700;
        }

        .logo-text small {
            color: #999;
            font-size: 10px;
        }

        .nav-center {
            display: flex;
            gap: 1.5rem;
            flex: 1;
            justify-content: center;
            margin: 0 2rem;
        }

        .nav-center a {
            color: #0066cc;
            text-decoration: none;
            font-size: 13px;
            transition: color 0.3s;
        }

        .nav-center a:hover {
            color: #1e40af;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .search-box {
            background-color: #fff;
            border: 1px solid #ccc;
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            font-size: 13px;
            color: #666;
            width: 150px;
        }

        .search-box::placeholder {
            color: #999;
        }

        .user-icon {
            width: 28px;
            height: 28px;
            background-color: #e0e0e0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            color: #666;
        }

        /* Hero Section */
        .hero {
            background-color: #fff;
            padding: 3rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-left h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 1.5rem;
            color: #1e40af;
        }

        .hero-left h2 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #666;
        }

        .hero-left p {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #999;
            margin-bottom: 1.5rem;
        }

        .hero-left p strong {
            color: #666;
            font-weight: 600;
        }

        .btn-register {
            background-color: #3b82f6;
            color: white;
            border: none;
            padding: 0.7rem 1.8rem;
            border-radius: 4px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-register:hover {
            background-color: #2563eb;
        }

        .hero-right {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .brain-circle {
            width: 280px;
            height: 280px;
            background: linear-gradient(135deg, #4c7ff9, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
        }

        .brain-icon {
            width: 180px;
            height: 180px;
            color: white;
        }

        .brands {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #e0e0e0;
        }

        .brand-logo {
            font-size: 13px;
            color: #999;
            font-weight: 600;
        }

        .brand-separator {
            color: #ccc;
            font-size: 18px;
        }

        @media (max-width: 1024px) {
            .hero-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .nav-center {
                width: 100%;
                order: 3;
                margin: 1rem 0 0 0;
            }

            .nav-container {
                justify-content: space-between;
            }
        }

        @media (max-width: 768px) {
            .hero-left h1 {
                font-size: 2rem;
            }

            .brain-circle {
                width: 220px;
                height: 220px;
            }

            .brain-icon {
                width: 140px;
                height: 140px;
            }

            .nav-center {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav>
        <div class="nav-container">
            <div class="nav-left">
                <div class="logo">I</div>
                <div class="logo-text">
                    <strong>Pendataan Akun Trainee</strong>
                    <small>Indonesia</small>
                </div>
            </div>
            <div class="nav-center">
                <a href="/">Home</a>
                <a href="/about">Information</a>
                <a href="/program">Program</a>
                <a href="/discussion">Discussion</a>
                <a href="/community">Community</a>
                <a href="/register">Registration</a>
            </div>
            <div class="nav-right">
                <input type="text" class="search-box" placeholder="Cari sesuatu...">
                <a href="/login" class="user-icon">👤</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-left">
                <h1>Pendataan Akun Trainee</h1>
                <br>
                <br>
                <br>
                <h2>Contoh Website</h2>
                <p>Menu di atas cuma <strong>Pajangan</strong> dan <strong> Testing </p>
            </div>
            <div class="hero-right">
                <div class="brain-circle">
                    <svg class="brain-icon" fill="white" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" fill="rgba(255,255,255,0.2)"/>
                        <circle cx="12" cy="12" r="7"/>
                        <circle cx="12" cy="10" r="1.5" fill="#4c7ff9"/>
                        <circle cx="10" cy="12" r="1.5" fill="#4c7ff9"/>
                        <circle cx="14" cy="12" r="1.5" fill="#4c7ff9"/>
                        <path d="M 10 13 Q 12 15 14 13" stroke="#4c7ff9" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="brands">
            <span class="brand-logo">Axioo</span>
            <span class="brand-separator">×</span>
            <span class="brand-logo">Intel</span>
        </div>
    </section>
</body>
</html>