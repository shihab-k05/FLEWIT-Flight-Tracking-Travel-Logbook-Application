<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLEWLT Travel Tracker - Manage Your Journeys</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --accent: #f43f5e;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --accent-gradient: linear-gradient(135deg, #f43f5e 0%, #fb923c 100%);
            --text-dark: #0f0f1a;
            --text-muted: #6b7280;
            --bg-light: #f8f7ff;
            --bg-white: #ffffff;
            --border-light: #e5e7eb;
            --card-shadow: 0 4px 24px rgba(79, 70, 229, 0.08);
            --card-shadow-hover: 0 16px 40px rgba(79, 70, 229, 0.16);
            /* Light Blue for Video Section only */

        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-white);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* ─── NAVBAR ─────────────────────────────── */
        .navbar-light-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-light);
            transition: all 0.3s ease;
            padding: 14px 0;
        }

        .navbar-light-custom.scrolled {
            padding: 9px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand-custom {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--text-dark);
            text-decoration: none;
        }

        .navbar-brand-custom span {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-link-custom {
            color: var(--text-muted) !important;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .nav-link-custom:hover {
            color: var(--primary) !important;
            background: rgba(79, 70, 229, 0.06);
        }

        .btn-nav-login {
            background: transparent;
            border: 1.5px solid var(--border-light);
            border-radius: 50px;
            padding: 8px 22px;
            font-weight: 600;
            font-size: 0.88rem;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .btn-nav-login:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-nav-signup {
            background: var(--primary-gradient);
            border: none;
            border-radius: 50px;
            padding: 9px 24px;
            font-weight: 700;
            font-size: 0.88rem;
            color: #fff;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
        }

        .btn-nav-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(79, 70, 229, 0.4);
            color: #fff;
        }

        /* ═══════════════════════════════════════════
   FULLSCREEN VIDEO SECTION — LIGHT BLUE
═══════════════════════════════════════════ */
        .video-top-section {
            width: 100%;
            /* min-height: 100vh; */
            /* background: linear-gradient(160deg, #e0f2fe 0%, #bae6fd 50%, #e0f2fe 100%); */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* padding-top: 80px; */
            position: relative;
            overflow: hidden;
        }

        /* Dot grid */
        .video-top-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(14, 165, 233, 0.15) 1.5px, transparent 1.5px);
            background-size: 26px 26px;
            pointer-events: none;
            z-index: 0;
        }

        /* Blobs */
        .vts-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.4;
            pointer-events: none;
            z-index: 0;
        }

        .vts-blob-1 {
            width: 600px;
            height: 600px;
            background: #7dd3fc;
            top: -200px;
            right: -150px;
            animation: blobFloat 10s ease-in-out infinite;
        }

        .vts-blob-2 {
            width: 400px;
            height: 400px;
            background: #38bdf8;
            bottom: -150px;
            left: -100px;
            animation: blobFloat 13s ease-in-out infinite 4s;
        }

        .vts-content {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Top heading */
        .vts-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(14, 165, 233, 0.15);
            border: 1px solid rgba(14, 165, 233, 0.35);
            border-radius: 50px;
            padding: 6px 18px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #0284c7;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: fadeInDown 0.7s ease both;
        }

        .vts-label .dot-live {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulseDot 1.5s infinite;
        }

        .vts-title {
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            font-weight: 800;
            line-height: 1.2;
            color: #0c4a6e;
            margin-bottom: 10px;
            animation: fadeInUp 0.8s ease 0.1s both;
            text-align: center;
        }

        .vts-title span {
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .vts-subtitle {
            color: #0369a1;
            font-size: 1rem;
            line-height: 1.7;
            max-width: 560px;
            margin: 0 auto 24px;
            animation: fadeInUp 0.8s ease 0.2s both;
            text-align: center;
            padding: 0 16px;
        }

        /* ── FULLSCREEN VIDEO PLAYER — no card, no rounded, full width ── */
        .vts-player-wrap {
            width: 100%;
            position: relative;
            animation: fadeInUp 0.9s ease 0.3s both;
        }

        /* Shimmer top border */
        .vts-player-wrap::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #38bdf8, #0ea5e9, #7dd3fc, #0ea5e9, #38bdf8);
            background-size: 300% auto;
            animation: shimmer 3s linear infinite;
            z-index: 5;
        }

        @keyframes shimmer {
            0% {
                background-position: 0% center;
            }

            100% {
                background-position: 300% center;
            }
        }

        /* NO card styles — remove rounded, no shadow card */
        .vts-player-card {
            background: #000;
            border-radius: 0;
            overflow: hidden;
            box-shadow: none;
            width: 100%;
        }

        /* Fake browser bar */
        .vts-browser-bar {
            background: #f0f9ff;
            border-bottom: 1px solid #bae6fd;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vts-bar-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .vts-bar-url {
            flex: 1;
            background: #e0f2fe;
            border-radius: 8px;
            height: 28px;
            margin: 0 16px;
            display: flex;
            align-items: center;
            padding: 0 14px;
            font-size: 0.8rem;
            color: #0284c7;
            font-weight: 600;
            max-width: 500px;
        }

        .vts-bar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .vts-cta-small {
            background: linear-gradient(135deg, #0284c7, #0ea5e9);
            border: none;
            border-radius: 50px;
            padding: 7px 20px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .vts-cta-small:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.4);
        }

        .vts-cta-outline {
            background: transparent;
            border: 1.5px solid #0ea5e9;
            border-radius: 50px;
            padding: 6px 18px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #0284c7;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
        }

        .vts-cta-outline:hover {
            background: rgba(14, 165, 233, 0.1);
        }

        /* VIDEO — 100% width, 16:9, no border */
        .vts-player-card iframe,
        .vts-player-card video {
            width: 100%;
            display: block;
            border: none;
            aspect-ratio: 16 / 9;
            background: #000;
        }

        /* Bottom info bar */
        .vts-info-bar {
            background: #f0f9ff;
            border-top: 1px solid #bae6fd;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            width: 100%;
        }

        .vts-info-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .vts-info-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(14, 165, 233, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .vts-info-icon i {
            color: #0284c7;
            font-size: 1rem;
        }

        .vts-info-title {
            font-size: 0.88rem;
            font-weight: 700;
            color: #0c4a6e;
        }

        .vts-info-sub {
            font-size: 0.75rem;
            color: #0369a1;
        }

        .vts-info-right {
            display: flex;
            gap: 8px;
        }

        /* Bottom stat pills */
        .vts-pills {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 20px 16px 32px;
            width: 100%;
            animation: fadeInUp 0.8s ease 0.45s both;
        }

        .vts-pill {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(14, 165, 233, 0.25);
            border-radius: 50px;
            padding: 8px 20px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #0c4a6e;
            box-shadow: 0 4px 14px rgba(14, 165, 233, 0.1);
            backdrop-filter: blur(8px);
        }

        .vts-pill i {
            color: #0284c7;
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 768px) {
            .vts-browser-bar {
                padding: 9px 14px;
            }

            .vts-bar-url {
                display: none;
            }

            .vts-info-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            .vts-info-right {
                width: 100%;
                justify-content: center;
            }

            .vts-pills {
                padding: 16px 10px 24px;
                gap: 8px;
            }

            .vts-pill {
                font-size: 0.76rem;
                padding: 6px 14px;
            }
        }

        @media (max-width: 576px) {
            .vts-bar-actions {
                gap: 6px;
            }

            .vts-cta-outline {
                display: none;
            }

            .vts-pills {
                justify-content: flex-start;
            }
        }


        /* ─── HERO ────────────────────────────────── */
        .hero {
            min-height: 92vh;
            background: var(--bg-light);
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding-top: 70px;
        }

        .hero-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.18;
            pointer-events: none;
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: #4f46e5;
            top: -200px;
            right: -150px;
            animation: blobFloat 10s ease-in-out infinite;
        }

        .blob-2 {
            width: 400px;
            height: 400px;
            background: #f43f5e;
            bottom: -150px;
            left: -100px;
            animation: blobFloat 12s ease-in-out infinite 3s;
        }

        .blob-3 {
            width: 250px;
            height: 250px;
            background: #7c3aed;
            top: 40%;
            left: 30%;
            animation: blobFloat 9s ease-in-out infinite 6s;
        }

        @keyframes blobFloat {

            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            50% {
                transform: translateY(-25px) scale(1.04);
            }
        }

        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(79, 70, 229, 0.12) 1.5px, transparent 1.5px);
            background-size: 28px 28px;
            z-index: 0;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(79, 70, 229, 0.08);
            border: 1px solid rgba(79, 70, 229, 0.2);
            border-radius: 50px;
            padding: 6px 16px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 22px;
            animation: fadeInDown 0.7s ease both;
        }

        .hero-badge .live-dot {
            width: 8px;
            height: 8px;
            background: #22c55e;
            border-radius: 50%;
            animation: pulseDot 1.5s infinite;
        }

        @keyframes pulseDot {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.6);
            }

            50% {
                box-shadow: 0 0 0 6px rgba(34, 197, 94, 0);
            }
        }

        .hero h1 {
            font-size: clamp(2.2rem, 4.5vw, 3.6rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.5px;
            color: var(--text-dark);
            animation: fadeInUp 0.8s ease 0.1s both;
        }

        .hero h1 .highlight {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero .lead {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.75;
            max-width: 510px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .hero-cta {
            animation: fadeInUp 0.8s ease 0.3s both;
        }

        .btn-hero-primary {
            background: var(--primary-gradient);
            border: none;
            border-radius: 50px;
            padding: 14px 32px;
            font-weight: 700;
            font-size: 0.98rem;
            color: #fff;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.35);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 35px rgba(79, 70, 229, 0.45);
            color: #fff;
        }

        .btn-play-video {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--bg-white);
            border: 1.5px solid var(--border-light);
            border-radius: 50px;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--text-dark);
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
            cursor: pointer;
        }

        .btn-play-video:hover {
            transform: translateY(-3px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(79, 70, 229, 0.3);
            color: var(--primary);
        }

        .play-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.4);
        }

        .play-circle i {
            color: #fff;
            font-size: 0.85rem;
            margin-left: 2px;
        }

        .hero-stats {
            display: flex;
            gap: 32px;
            margin-top: 42px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .hero-stat-num {
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1;
        }

        .hero-stat-num span {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-stat-label {
            font-size: 0.76rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 3px;
        }

        .stat-divider {
            width: 1px;
            background: var(--border-light);
            align-self: stretch;
        }

        .hero-video-card {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(79, 70, 229, 0.18), 0 0 0 1px rgba(79, 70, 229, 0.08);
            animation: fadeInRight 0.9s ease 0.3s both;
        }

        .hero-video-card img {
            width: 100%;
            display: block;
            border-radius: 24px;
            object-fit: cover;
            max-height: 400px;
        }

        .video-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(79, 70, 229, 0.1) 0%, rgba(0, 0, 0, 0.35) 100%);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .hero-video-card:hover .video-overlay {
            background: linear-gradient(to bottom, rgba(79, 70, 229, 0.15) 0%, rgba(0, 0, 0, 0.5) 100%);
        }

        .big-play-btn {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
            border: none;
        }

        .big-play-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 16px 50px rgba(0, 0, 0, 0.35);
        }

        .big-play-btn i {
            color: var(--primary);
            font-size: 1.8rem;
            margin-left: 4px;
        }

        .play-ripple {
            position: absolute;
            width: 76px;
            height: 76px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.5);
            animation: ripple 2s ease-out infinite;
        }

        .play-ripple-2 {
            animation-delay: 0.7s;
        }

        .play-ripple-3 {
            animation-delay: 1.4s;
        }

        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 0.6;
            }

            100% {
                transform: scale(2.2);
                opacity: 0;
            }
        }

        .video-chip {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 50px;
            padding: 7px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--text-dark);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        }

        .video-chip .chip-dot {
            width: 8px;
            height: 8px;
            background: #f43f5e;
            border-radius: 50%;
        }

        @keyframes floatBadge {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        /* ─── TRUSTED BAR ─────────────────────────── */
        .trusted-bar {
            background: var(--bg-white);
            border-top: 1px solid var(--border-light);
            border-bottom: 1px solid var(--border-light);
            padding: 22px 0;
        }

        .trusted-label {
            font-size: 0.78rem;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .airline-logo {
            font-size: 0.88rem;
            font-weight: 700;
            color: #9ca3af;
            letter-spacing: 0.5px;
            transition: color 0.2s;
        }

        .airline-logo:hover {
            color: var(--primary);
        }

        /* ─── FEATURES ────────────────────────────── */
        .section-features {
            background: var(--bg-white);
            padding: 100px 0;
        }

        .section-tag {
            display: inline-block;
            background: rgba(79, 70, 229, 0.08);
            border: 1px solid rgba(79, 70, 229, 0.18);
            color: var(--primary);
            border-radius: 50px;
            padding: 5px 16px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(1.9rem, 3.5vw, 2.7rem);
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 1rem;
            max-width: 520px;
            margin: 12px auto 0;
        }

        .feature-card {
            background: var(--bg-white);
            border: 1.5px solid var(--border-light);
            border-radius: 20px;
            padding: 32px 26px;
            height: 100%;
            transition: all 0.35s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            transform: scaleX(0);
            transition: transform 0.35s ease;
            border-radius: 0 0 20px 20px;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: rgba(79, 70, 229, 0.2);
            box-shadow: var(--card-shadow-hover);
        }

        .feature-card:hover::after {
            transform: scaleX(1);
        }

        .fc-blue::after {
            background: var(--primary-gradient);
        }

        .fc-red::after {
            background: var(--accent-gradient);
        }

        .fc-green::after {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }

        .fc-yellow::after {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }

        .fc-cyan::after {
            background: linear-gradient(135deg, #06b6d4, #0284c7);
        }

        .fc-gray::after {
            background: linear-gradient(135deg, #6b7280, #374151);
        }

        .feature-icon-wrap {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.45rem;
            margin-bottom: 20px;
        }

        .feature-card h5 {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.68;
            margin: 0;
        }

        /* ─── HOW IT WORKS ────────────────────────── */
        .section-how {
            background: var(--bg-light);
            padding: 100px 0;
        }

        .step-card {
            background: var(--bg-white);
            border: 1.5px solid var(--border-light);
            border-radius: 24px;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
        }

        .step-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(79, 70, 229, 0.2);
        }

        .step-number {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 16px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .step-card h4 {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .step-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.65;
            margin: 0;
        }

        .step-arrow {
            position: absolute;
            top: 50%;
            right: -22px;
            transform: translateY(-50%);
            color: #d1d5db;
            font-size: 1.2rem;
            z-index: 1;
        }

        /* ─── TESTIMONIALS ────────────────────────── */
        .section-testimonials {
            background: var(--bg-white);
            padding: 100px 0;
        }

        .testimonial-card {
            background: var(--bg-white);
            border: 1.5px solid var(--border-light);
            border-radius: 20px;
            padding: 30px;
            height: 100%;
            transition: all 0.3s ease;
            box-shadow: var(--card-shadow);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
            border-color: rgba(79, 70, 229, 0.2);
        }

        .stars {
            color: #f59e0b;
            font-size: 0.85rem;
            margin-bottom: 14px;
        }

        .testimonial-text {
            color: var(--text-muted);
            font-size: 0.92rem;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .author-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .author-name {
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .author-role {
            color: var(--text-muted);
            font-size: 0.78rem;
        }

        /* ─── CTA BANNER ──────────────────────────── */
        .section-cta {
            padding: 100px 0;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #6d28d9 100%);
            position: relative;
            overflow: hidden;
        }

        .section-cta::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255, 255, 255, 0.07) 1.5px, transparent 1.5px);
            background-size: 28px 28px;
        }

        .section-cta .container {
            position: relative;
            z-index: 1;
        }

        .cta-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: #fff;
        }

        .cta-subtitle {
            color: rgba(255, 255, 255, 0.72);
            font-size: 1.05rem;
        }

        .btn-cta-white {
            background: #fff;
            border: none;
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 700;
            font-size: 0.98rem;
            color: var(--primary);
            transition: all 0.3s;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .btn-cta-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.22);
            color: var(--primary);
        }

        .btn-cta-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 600;
            font-size: 0.98rem;
            color: rgba(255, 255, 255, 0.9);
            transition: all 0.3s;
        }

        .btn-cta-outline:hover {
            border-color: rgba(255, 255, 255, 0.8);
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }



        /* ─── ANIMATIONS ──────────────────────────── */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-14px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.65s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 {
            transition-delay: 0.1s;
        }

        .reveal-delay-2 {
            transition-delay: 0.2s;
        }

        /* ─── RESPONSIVE ──────────────────────────── */
        @media (max-width: 991px) {
            .hero {
                padding-top: 0px;
                text-align: center;
            }

            .hero .lead {
                margin: 0 auto;
            }

            .hero-stats {
                justify-content: center;
            }

            .hero-cta {
                justify-content: center;
            }

            .step-arrow {
                display: none;
            }

            .video-top-section {
                padding: 100px 0 0px;
            }

            .vts-info-right {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .vts-pills {
                gap: 8px;
            }

            .vts-pill {
                font-size: 0.76rem;
                padding: 6px 14px;
            }

            .vts-info-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-stats {
                gap: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- ══════════════ NAVBAR ══════════════ -->
    <nav class="navbar navbar-expand-lg navbar-light-custom fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand-custom" href="#">
                <i class="fas fa-plane-departure me-2" style="color:#4f46e5;"></i>FLEWLT
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars" style="color:#374151;"></i>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-1">
                    <li class="nav-item"><a class="nav-link-custom" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link-custom" href="#how">How It Works</a></li>
                    <li class="nav-item"><a class="nav-link-custom" href="#testimonials">Reviews</a></li>
                </ul>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn-nav-login" onclick="window.location.href='<?php echo base_url('login'); ?>'">Login</button>
                <button class="btn-nav-signup" onclick="window.location.href='<?php echo base_url('register'); ?>'">
                    <i class="fas fa-bolt me-1"></i>Get Started Free
                </button>
            </div>
        </div>
    </nav>

    <!-- ══════════════ FULLSCREEN VIDEO — LIGHT BLUE ══════════════ -->
    <section class="video-top-section" id="demo">
        <div class="vts-blob vts-blob-1"></div>
        <div class="vts-blob vts-blob-2"></div>

        <div class="vts-content">

            <!-- FULLSCREEN PLAYER (no card, full width) -->
            <div class="vts-player-wrap">
                <div class="vts-player-card">


                    <!-- ★ YOUTUBE — autoplay + muted + loop ★ -->
                    <!-- <iframe
            style="width:100%;display:block;border:none;aspect-ratio:16/9;background:#000;"
            src="https://www.youtube.com/embed/F5W1G5Qbti0?autoplay=1&mute=1&loop=1&playlist=F5W1G5Qbti0&controls=1&rel=0&modestbranding=1&color=white"
            title="FLEWLT Dashboard Demo"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin"
            allowfullscreen>
        </iframe> -->


                    <video
                        style="width:100%;display:block;border:none;aspect-ratio:16/9;background:#000;"
                        autoplay
                        muted
                        loop
                        playsinline>
                        <source src="<?php echo base_url() ?>uploads/flight.webm" type="video/mp4">
                    </video>




                </div>
            </div>


    </section>


    <!-- ══════════════ HERO ══════════════ -->
    <section class="hero">
        <div class="hero-blob blob-1"></div>
        <div class="hero-blob blob-2"></div>
        <div class="hero-blob blob-3"></div>
        <div class="container hero-content py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <span class="live-dot"></span>
                        Live — 10,000+ flights tracked daily
                    </div>
                    <h1 class="mb-4">Track Flights &amp; <span class="highlight">Travel Charges</span> Like a Pro</h1>
                    <p class="lead mb-4">One beautiful dashboard to monitor bookings, itineraries, expenses, and refunds. Stay organised, save money, travel smarter.</p>
                    <div class="hero-cta d-flex flex-wrap gap-3 align-items-center">
                        <button class="btn-hero-primary" onclick="window.location.href='<?php echo base_url('register'); ?>'">
                            <i class="fas fa-rocket"></i> Start Free — No Card Needed
                        </button>
                        <button class="btn-play-video" data-bs-toggle="modal" data-bs-target="#videoModal">
                            <span class="play-circle"><i class="fas fa-play"></i></span>
                            Watch Demo
                        </button>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat-item">
                            <div class="hero-stat-num"><span>10K+</span></div>
                            <div class="hero-stat-label">Active Users</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="hero-stat-item">
                            <div class="hero-stat-num"><span>₹2.4M</span></div>
                            <div class="hero-stat-label">Saved by Users</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="hero-stat-item">
                            <div class="hero-stat-num"><span>99.9%</span></div>
                            <div class="hero-stat-label">Uptime</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <div class="hero-video-card" style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#videoModal">
                            <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="FLEWLT Demo">
                            <div class="video-overlay">
                                <div class="play-ripple"></div>
                                <div class="play-ripple play-ripple-2"></div>
                                <div class="play-ripple play-ripple-3"></div>
                                <button class="big-play-btn"><i class="fas fa-play"></i></button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════ TRUSTED BAR ══════════════ -->
    <div class="trusted-bar">
        <div class="container">
            <div class="d-flex align-items-center justify-content-center gap-4 flex-wrap">
                <span class="trusted-label">Tracks bookings from</span>
                <span class="airline-logo"><i class="fas fa-plane me-1"></i>IndiGo</span>
                <span style="color:#d1d5db;">·</span>
                <span class="airline-logo"><i class="fas fa-plane me-1"></i>Air India</span>
                <span style="color:#d1d5db;">·</span>
                <span class="airline-logo"><i class="fas fa-plane me-1"></i>SpiceJet</span>
                <span style="color:#d1d5db;">·</span>
                <span class="airline-logo"><i class="fas fa-plane me-1"></i>Vistara</span>
                <span style="color:#d1d5db;">·</span>
                <span class="airline-logo"><i class="fas fa-plane me-1"></i>GoAir</span>
                <span style="color:#d1d5db;">·</span>
                <span class="airline-logo"><i class="fas fa-plane me-1"></i>Emirates</span>
            </div>
        </div>
    </div>

    <!-- ══════════════ FEATURES ══════════════ -->
    <section id="features" class="section-features">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <div class="section-tag">Features</div>
                <h2 class="section-title mt-2">Everything to Manage Your Travels</h2>
                <p class="section-subtitle">Built for frequent flyers, business travelers, and vacation planners alike.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 col-sm-6 reveal reveal-delay-1">
                    <div class="feature-card fc-blue">
                        <div class="feature-icon-wrap" style="background:rgba(79,70,229,0.1);"><i class="fas fa-satellite-dish" style="color:#4f46e5;"></i></div>
                        <h5>Real-Time Flight Tracking</h5>
                        <p>Live status, gate changes, delays, and arrival updates for all bookings — unified in one view.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal reveal-delay-2">
                    <div class="feature-card fc-red">
                        <div class="feature-icon-wrap" style="background:rgba(244,63,94,0.1);"><i class="fas fa-file-invoice-dollar" style="color:#f43f5e;"></i></div>
                        <h5>Charge & Refund Tracker</h5>
                        <p>Track fees, refunds, and totals across all airlines. Get notified of pending payments before they lapse.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal">
                    <div class="feature-card fc-green">
                        <div class="feature-icon-wrap" style="background:rgba(34,197,94,0.1);"><i class="fas fa-chart-area" style="color:#22c55e;"></i></div>
                        <h5>Spending Insights</h5>
                        <p>Monthly summaries, budget tracking, and smart savings tips based on your real travel history.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal reveal-delay-1">
                    <div class="feature-card fc-yellow">
                        <div class="feature-icon-wrap" style="background:rgba(245,158,11,0.1);"><i class="fas fa-bell" style="color:#f59e0b;"></i></div>
                        <h5>Smart Notifications</h5>
                        <p>Email and push alerts for check-ins, schedule changes, price drops, and exclusive fare deals.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal reveal-delay-2">
                    <div class="feature-card fc-cyan">
                        <div class="feature-icon-wrap" style="background:rgba(6,182,212,0.1);"><i class="fas fa-mobile-alt" style="color:#06b6d4;"></i></div>
                        <h5>Mobile-First Design</h5>
                        <p>Scan QR boarding passes, check live status, and manage bookings from any device — anywhere.</p>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal">
                    <div class="feature-card fc-gray">
                        <div class="feature-icon-wrap" style="background:rgba(107,114,128,0.1);"><i class="fas fa-shield-halved" style="color:#6b7280;"></i></div>
                        <h5>Secure & Encrypted</h5>
                        <p>AES-256 encrypted data, fully compliant with travel privacy standards. Your data stays yours.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════ HOW IT WORKS ══════════════ -->
    <section id="how" class="section-how">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <div class="section-tag">Process</div>
                <h2 class="section-title mt-2">Simple as 1–2–3</h2>
                <p class="section-subtitle">Get started in under 2 minutes. No credit card, no setup fees.</p>
            </div>
            <div class="row g-4 position-relative">
                <div class="col-md-4 reveal reveal-delay-1">
                    <div class="step-card">
                        <div class="step-number">01</div>
                        <h4>Create Your Account</h4>
                        <p>Sign up free in 2 minutes — just email and password. No credit card needed ever.</p>
                        <span class="step-arrow d-none d-md-block"><i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
                <div class="col-md-4 reveal reveal-delay-2">
                    <div class="step-card">
                        <div class="step-number">02</div>
                        <h4>Add Your Bookings</h4>
                        <p>Enter a PNR number or link your airline account for automatic sync and live tracking.</p>
                        <span class="step-arrow d-none d-md-block"><i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="step-card">
                        <div class="step-number">03</div>
                        <h4>Track, Save & Fly Smart</h4>
                        <p>View your full dashboard, receive real-time alerts, and get personalized insights to cut costs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════ TESTIMONIALS ══════════════ -->
    <section id="testimonials" class="section-testimonials">
        <div class="container">
            <div class="text-center mb-5 reveal">
                <div class="section-tag">Testimonials</div>
                <h2 class="section-title mt-2">Loved by Travelers</h2>
                <p class="section-subtitle">Real feedback from our community of frequent flyers across India.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 col-sm-6 reveal reveal-delay-1">
                    <div class="testimonial-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"FLEWLT saved me ₹8,000 in unclaimed refunds within the first month. The charge tracker is a game changer for frequent flyers."</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="author-avatar" style="background:rgba(79,70,229,0.12);color:#4f46e5;">RK</div>
                            <div>
                                <div class="author-name">Rahul Kapoor</div>
                                <div class="author-role">Business Consultant, Mumbai</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal reveal-delay-2">
                    <div class="testimonial-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="testimonial-text">"I travel every week and this dashboard is the cleanest thing I've used. Gate changes, refunds — all in one beautiful spot."</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="author-avatar" style="background:rgba(244,63,94,0.12);color:#f43f5e;">PS</div>
                            <div>
                                <div class="author-name">Priya Sharma</div>
                                <div class="author-role">Product Manager, Bangalore</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 reveal">
                    <div class="testimonial-card">
                        <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                        <p class="testimonial-text">"The spending insights showed me I was overpaying on baggage. Switched to carry-on and saved ₹15,000 in just three months!"</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="author-avatar" style="background:rgba(34,197,94,0.12);color:#22c55e;">AM</div>
                            <div>
                                <div class="author-name">Arjun Mehta</div>
                                <div class="author-role">Startup Founder, Delhi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ══════════════ CTA BANNER ══════════════ -->
    <section class="section-cta text-center">
        <div class="container reveal">
            <div class="section-tag" style="background:rgba(255,255,255,0.15);border-color:rgba(255,255,255,0.25);color:rgba(255,255,255,0.9);">Get Started Today</div>
            <h2 class="cta-title mt-3 mb-3">Join 10,000+ Smart Travelers</h2>
            <p class="cta-subtitle mb-5">Free forever for personal use. No credit card needed. Takes under 2 minutes.</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <button class="btn-cta-white" onclick="window.location.href='<?php echo base_url('register'); ?>'">
                    <i class="fas fa-rocket me-2"></i>Sign Up Free Now
                </button>
                <button class="btn-cta-outline" data-bs-toggle="modal" data-bs-target="#videoModal">
                    <i class="fas fa-play-circle me-2"></i>Watch Demo
                </button>
            </div>
        </div>
    </section>



    <!-- ══════════════ VIDEO MODAL (hero ke Watch Demo button ke liye) ══════════════ -->
    <div class="modal fade modal-video" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="text-white-50" style="font-size:0.85rem;font-weight:600;"><i class="fas fa-play-circle me-2 text-white"></i>FLEWLT — 2 Minute Product Demo</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe id="demoVideoFrame" src="" data-src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                            title="FLEWLT Demo" allow="autoplay; encrypted-media; picture-in-picture"
                            allowfullscreen style="border:none;"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll
        window.addEventListener('scroll', () => {
            document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50);
        });

        // Scroll reveal
        const observer = new IntersectionObserver(entries => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) setTimeout(() => e.target.classList.add('visible'), i * 80);
            });
        }, {
            threshold: 0.1
        });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const t = document.querySelector(a.getAttribute('href'));
                if (t) {
                    e.preventDefault();
                    t.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Video modal — autoplay on open, stop on close
        const videoModal = document.getElementById('videoModal');
        const videoFrame = document.getElementById('demoVideoFrame');
        const videoSrc = videoFrame.getAttribute('data-src');
        videoModal.addEventListener('shown.bs.modal', () => {
            videoFrame.src = videoSrc + '?autoplay=1&rel=0&modestbranding=1';
        });
        videoModal.addEventListener('hide.bs.modal', () => {
            videoFrame.src = '';
        });

        // Password strength
        document.getElementById('passwordInput')?.addEventListener('input', function() {
            const val = this.value;
            const bar = document.getElementById('strengthBar');
            const txt = document.getElementById('strengthText');
            let s = 0;
            if (val.length >= 8) s++;
            if (/[A-Z]/.test(val)) s++;
            if (/[0-9]/.test(val)) s++;
            if (/[^A-Za-z0-9]/.test(val)) s++;
            const levels = [{
                    w: '0%',
                    c: 'transparent',
                    t: ''
                },
                {
                    w: '25%',
                    c: '#ef4444',
                    t: 'Weak'
                },
                {
                    w: '50%',
                    c: '#f97316',
                    t: 'Fair'
                },
                {
                    w: '75%',
                    c: '#eab308',
                    t: 'Good'
                },
                {
                    w: '100%',
                    c: '#22c55e',
                    t: 'Strong 💪'
                }
            ];
            bar.style.width = levels[s].w;
            bar.style.background = levels[s].c;
            txt.textContent = levels[s].t;
            txt.style.color = levels[s].c;
        });

        // Forms — CodeIgniter AJAX ready
        document.getElementById('signupForm').addEventListener('submit', e => {
            e.preventDefault();
            // TODO: $.ajax({ url: base_url + 'auth/signup', type: 'POST', data: ... })
            showAlert.success('Account Created! 🎉', 'Welcome aboard! Redirecting to dashboard...', '<?php echo base_url('dashboard'); ?>');
        });
        document.getElementById('loginForm').addEventListener('submit', e => {
            e.preventDefault();
            // TODO: $.ajax({ url: base_url + 'auth/login', type: 'POST', data: ... })
            showAlert.success('Login Successful! 🚀', 'Welcome back! Loading your dashboard...', '<?php echo base_url('dashboard'); ?>');
        });
    </script>
</body>

</html>