<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Beautiful Mention</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Reset & Base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background-color: #000000;
            color: #FFFFFF;
            overflow: hidden; /* Prevent scroll on fullscreen hero */
        }

        /* Top Header Navigation */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
            /* Optional: subtle gradient to ensure readable text at top */
            background: linear-gradient(to bottom, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
        }

        .header .logo-container img {
            height: 48px; /* Responsive logo height */
            width: auto;
            animation: fade-in 0.8s forwards ease-out;
        }

        .header .nav-buttons {
            display: flex;
            gap: 15px;
            animation: fade-in 0.8s forwards ease-out 0.2s;
            opacity: 0;
        }

        /* Hero Container */
        .hero {
            position: relative;
            width: 100vw;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        /* Background Video */
        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translateX(-50%) translateY(-50%);
            object-fit: cover;
            z-index: 1;
        }

        /* Dark Overlay */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.65);
            z-index: 2;
        }

        /* Centered Content */
        .content {
            position: relative;
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            width: 100%;
            margin-top: 50px; /* Offset for header */
        }

        /* Title Typography */
        .title {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #FFFFFF;
            opacity: 0;
            transform: translateY(20px);
            animation: slide-up 0.7s forwards ease-out 0.3s;
        }

        /* Description Typography */
        .description {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 400;
            line-height: 1.6;
            max-width: 700px;
            color: #E2E2E2;
            opacity: 0;
            transform: translateY(20px);
            animation: slide-up 0.7s forwards ease-out 0.5s;
        }

        /* Button Styles */
        .btn {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 15px;
            text-decoration: none;
            color: #FFFFFF;
            padding: 10px 24px;
            border-radius: 50px;
            background: linear-gradient(90deg, #E8B7A1 0%, #C87B63 50%, #9C4F3F 100%);
            background-size: 200% auto;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(200, 123, 99, 0.3);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #C87B63;
            box-shadow: none;
        }

        .btn:hover {
            color: #F2C1A9;
            background-position: right center;
            box-shadow: 0 6px 20px rgba(242, 193, 169, 0.5);
            transform: translateY(-2px);
        }
        
        .btn-outline:hover {
            background: rgba(200, 123, 99, 0.1);
        }

        /* Animations */
        @keyframes fade-in {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slide-up {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Breakpoints */
        
        /* Tablet */
        @media (max-width: 1024px) {
            .header {
                padding: 20px 30px;
            }
            .title {
                font-size: 44px;
            }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }
            
            .header .logo-container img {
                height: 38px;
            }

            .header .nav-buttons {
                gap: 10px;
            }

            .btn {
                padding: 8px 16px;
                font-size: 13px;
            }

            .title {
                font-size: 32px;
                margin-bottom: 15px;
            }

            .description {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

    <!-- Top Navigation Header -->
    <header class="header">
        <div class="logo-container">
            <img src="{{ asset('logo (3).png') }}" alt="Beautiful Mention Logo" class="logo">
        </div>
        <div class="nav-buttons">
            <!-- Outline button for slightly less focus -->
            <a href="/admin" class="btn btn-outline">Admin Login</a>
            <!-- Solid button for primary action -->
            <a href="#signin" class="btn">Sign In</a>
        </div>
    </header>

    <section class="hero">
        <!-- Background Video (lazy loaded via JS, but handles autoplay natively) -->
        <video class="hero-video" autoplay loop muted playsinline id="bg-video">
            <source src="{{ asset('Glittering Particles Logo_1080p.mp4') }}" type="video/mp4">
        </video>

        <!-- Dark Overlay -->
        <div class="overlay"></div>

        <!-- Foreground Content -->
        <!-- <div class="content">
            <h1 class="title">Welcome to Beautiful Mention</h1>
            
            <p class="description">
                Manage apparel production, workforce verification, and operations in one powerful luxury platform.
            </p>
        </div> -->
    </section>

    <!-- Script to ensure video plays properly on all devices -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var video = document.getElementById("bg-video");
            if (video) {
                // Force play on iOS/mobile which sometimes blocks autoplay
                video.play().catch(function(error) {
                    console.error("Video autoplay was prevented", error);
                });
            }
        });
    </script>
</body>
</html>
