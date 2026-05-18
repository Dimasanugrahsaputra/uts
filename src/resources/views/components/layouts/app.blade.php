<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Dimas Portfolio') }}</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #020617;
            color: #ffffff;
            line-height: 1.6;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 50;
            background: rgba(2, 6, 23, 0.92);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 24px;
        }

        .nav-links a {
            color: #cbd5e1;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #22d3ee;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 90px;
        }

        .badge {
            color: #22d3ee;
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 4px;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .hero h1 {
            font-size: 64px;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .hero p {
            max-width: 760px;
            color: #cbd5e1;
            font-size: 18px;
            margin-bottom: 32px;
        }

        .btn-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #22d3ee;
            color: #020617;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: bold;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: bold;
            display: inline-block;
        }

        section {
            padding: 80px 0;
        }

        .section-title {
            margin-bottom: 36px;
        }

        .section-title h2 {
            font-size: 36px;
            margin-top: 6px;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 24px;
        }

        .card h3 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .card p {
            color: #cbd5e1;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .empty {
            color: #94a3b8;
        }

        .progress-item {
            margin-bottom: 20px;
        }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-weight: bold;
        }

        .progress-percent {
            color: #22d3ee;
        }

        .progress-bar {
            height: 12px;
            background: #1e293b;
            border-radius: 999px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #22d3ee;
            border-radius: 999px;
        }

        .form-card {
            max-width: 600px;
        }

        .form-control {
            margin-bottom: 16px;
        }

        .form-control label {
            display: block;
            margin-bottom: 8px;
            color: #cbd5e1;
            font-size: 14px;
        }

        .form-control input,
        .form-control textarea {
            width: 100%;
            background: #0f172a;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 12px 14px;
            outline: none;
        }

        .footer {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            color: #94a3b8;
            padding: 24px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 44px;
            }

            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @livewireStyles
</head>
<body>
    {{ $slot }}

    @livewireScripts
</body>
</html>
