<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'AuthApp' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --black: #05070d;
            --panel: #0d1220;
            --panel-2: #121a2e;
            --line: #1d2b4a;
            --blue: #1e6bff;
            --blue-dark: #0f55d9;
            --light: #6ea8ff;
            --text: #eef3ff;
            --muted: #9aa8c7;
            --danger: #ff7a7a;
            --danger-bg: #2a1218;
            --danger-line: #5b2230;
            --ok: #4ade80;
            --radius: 14px;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            color-scheme: dark;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Arial, sans-serif;
            color: var(--text);
            background: var(--black);
            line-height: 1.6;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        :focus-visible {
            outline: 2px solid var(--light);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* ---------- Layout ---------- */
        .wrap {
            width: min(1080px, 100% - 40px);
            margin-inline: auto;
        }

        .page {
            padding: 2.5rem 0 4rem;
        }

        /* ---------- Nav ---------- */
        nav {
            background: rgba(5, 7, 13, .95);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(8px);
        }

        .nav-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
            height: 60px;
            width: min(1080px, 100% - 40px);
            margin-inline: auto;
        }

        .brand {
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 2px;
            text-decoration: none;
            white-space: nowrap;
        }

        .brand b {
            color: var(--blue);
        }

        .nav-links {
            display: flex;
            gap: .35rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            font-size: .9rem;
            font-weight: 500;
            padding: .45rem 1rem;
            color: var(--muted);
            transition: color .15s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-links a.cta {
            background: var(--blue);
            color: #fff;
            border-radius: 8px;
            font-weight: 600;
        }

        .nav-links a.cta:hover {
            background: var(--blue-dark);
        }

        /* Avatar + dropdown */
        .avatar-wrap {
            position: relative;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--blue);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            font-weight: 700;
            cursor: pointer;
            border: none;
            font-family: inherit;
            transition: box-shadow .15s;
        }

        .avatar:hover {
            box-shadow: 0 0 0 3px rgba(30, 107, 255, .3);
        }

        .dropdown {
            position: absolute;
            right: 0;
            top: calc(100% + .6rem);
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 12px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, .5);
            width: min(240px, calc(100vw - 40px));
            display: none;
            overflow: hidden;
            z-index: 200;
        }

        .dropdown.open {
            display: block;
        }

        .dropdown-header {
            padding: .85rem 1rem;
            border-bottom: 1px solid var(--line);
            min-width: 0;
        }

        .dropdown-header .dd-name {
            font-size: .85rem;
            font-weight: 600;
        }

        .dropdown-header .dd-email {
            font-size: .75rem;
            color: var(--muted);
            overflow-wrap: anywhere;
        }

        .dropdown a,
        .dropdown button {
            display: flex;
            align-items: center;
            gap: .6rem;
            width: 100%;
            padding: .75rem 1rem;
            font-size: .85rem;
            font-weight: 500;
            color: var(--text);
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
            transition: background .1s;
        }

        .dropdown a:hover,
        .dropdown button:hover {
            background: var(--panel-2);
        }

        .dropdown svg {
            width: 16px;
            height: 16px;
            color: var(--muted);
            flex-shrink: 0;
        }

        .dropdown .divider {
            border-top: 1px solid var(--line);
        }

        .dropdown .logout-btn,
        .dropdown .logout-btn svg {
            color: var(--danger);
        }

        .dropdown .logout-btn:hover {
            background: var(--danger-bg);
        }

        /* ---------- Buttons ---------- */
        .btn {
            display: block;
            width: 100%;
            padding: .8rem 1.25rem;
            background: var(--blue);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: .9rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            text-align: center;
            text-decoration: none;
            transition: background .2s, box-shadow .2s, transform .1s;
            margin-top: .5rem;
        }

        .btn:hover {
            background: var(--blue-dark);
            box-shadow: 0 4px 16px rgba(30, 107, 255, .35);
        }

        .btn:active {
            transform: scale(.98);
        }

        .btn:disabled {
            opacity: .7;
            cursor: not-allowed;
        }

        .btn-auto {
            display: inline-block;
            width: auto;
            margin-top: 0;
            padding: .75rem 1.75rem;
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--line);
            color: var(--text);
        }

        .btn-ghost:hover {
            background: var(--panel-2);
            border-color: var(--blue);
            box-shadow: none;
        }

        .btn-danger {
            color: var(--danger);
        }

        .btn-danger:hover {
            background: var(--danger-bg);
            border-color: var(--danger-line);
        }

        .spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, .3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
            vertical-align: middle;
            margin-right: .4rem;
        }

        .dropdown .logout-btn .spinner,
        .btn-danger .spinner {
            width: 14px;
            height: 14px;
            border-color: rgba(255, 122, 122, .25);
            border-top-color: var(--danger);
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Page loading bar */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--light);
            z-index: 9999;
            transition: width .3s ease;
        }

        .page-loader.loading {
            width: 70%;
            transition: width 8s cubic-bezier(.1, .05, 0, 1);
        }

        .page-loader.done {
            width: 100%;
            opacity: 0;
            transition: width .2s ease, opacity .3s ease .2s;
        }

        /* ---------- Cards, badges, headings ---------- */
        .card {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .75rem;
            flex-wrap: wrap;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--line);
            background: var(--panel-2);
        }

        .card-head p {
            font-size: .85rem;
            font-weight: 600;
            color: var(--muted);
        }

        .card-body {
            padding: 1.25rem 1.5rem;
        }

        .stack>*+* {
            margin-top: 1.25rem;
        }

        .badge {
            display: inline-block;
            font-size: .72rem;
            font-weight: 600;
            padding: .15rem .6rem;
            border-radius: 999px;
            border: 1px solid var(--line);
            color: var(--muted);
            background: var(--panel-2);
            white-space: nowrap;
        }

        .badge-admin {
            color: var(--light);
            background: rgba(30, 107, 255, .15);
            border-color: rgba(30, 107, 255, .45);
        }

        .section-title {
            font-size: clamp(1.4rem, 4vw, 1.8rem);
            text-align: center;
            margin-bottom: 2rem;
        }

        .section-title::after {
            content: "";
            display: block;
            width: 60px;
            height: 4px;
            background: var(--blue);
            margin: .6rem auto 0;
            border-radius: 2px;
        }

        /* ---------- Dashboard ---------- */
        .profile-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .profile-id {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            min-width: 0;
        }

        .profile-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--blue);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .profile-title {
            display: flex;
            align-items: center;
            gap: .6rem;
            flex-wrap: wrap;
        }

        .profile-title h1 {
            font-size: clamp(1.15rem, 3.5vw, 1.45rem);
            font-weight: 700;
            letter-spacing: -.02em;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .profile-sub {
            color: var(--muted);
            font-size: .85rem;
            overflow-wrap: anywhere;
        }

        .profile-actions {
            display: flex;
            gap: .6rem;
            flex-wrap: wrap;
        }

        .profile-actions form {
            margin: 0;
        }

        .profile-actions .btn {
            margin-top: 0;
            width: auto;
            padding: .6rem 1.1rem;
            font-size: .85rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.25rem;
        }

        .stat {
            padding: 1.25rem 1.5rem;
        }

        .stat p:first-child {
            font-size: .78rem;
            color: var(--muted);
            margin-bottom: .3rem;
        }

        .stat .num {
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .num-blue {
            color: var(--light);
        }

        .num-green {
            color: var(--ok);
        }

        .details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            padding: 1.25rem 1.5rem;
        }

        .details .k {
            font-size: .75rem;
            color: var(--muted);
            margin-bottom: .2rem;
        }

        .details .v {
            font-size: .95rem;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .status-active {
            color: var(--ok);
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .status-active::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--ok);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: .85rem 1.5rem;
            font-size: .75rem;
            font-weight: 600;
            color: var(--muted);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        td {
            padding: .85rem 1.5rem;
            font-size: .875rem;
            border-bottom: 1px solid var(--line);
            color: var(--muted);
        }

        td.strong {
            color: var(--text);
            font-weight: 500;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: var(--panel-2);
        }

        /* Table becomes stacked rows on phones */
        @media (max-width: 640px) {
            thead {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0 0 0 0);
            }

            tr {
                display: block;
                padding: .5rem 0;
                border-bottom: 1px solid var(--line);
            }

            tbody tr:last-child {
                border-bottom: 0;
            }

            td {
                display: flex;
                justify-content: space-between;
                gap: 1rem;
                padding: .4rem 1.25rem;
                border: 0;
                text-align: right;
                overflow-wrap: anywhere;
            }

            td::before {
                content: attr(data-label);
                color: var(--muted);
                font-size: .75rem;
                font-weight: 600;
                text-align: left;
                flex-shrink: 0;
            }

            .card-head,
            .card-body,
            .details,
            .stat {
                padding-left: 1.25rem;
                padding-right: 1.25rem;
            }
        }

        /* ---------- Landing ---------- */
        .hero {
            background: radial-gradient(circle at 80% 0, rgba(30, 107, 255, .4), transparent 60%), linear-gradient(180deg, #0a1530, var(--black));
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            align-items: center;
            padding: 3.5rem 0;
            text-align: center;
        }

        .hero h1 {
            font-size: clamp(2rem, 6vw, 3.2rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -.025em;
            margin-bottom: 1rem;
        }

        .hero p.lead {
            font-size: 1.05rem;
            color: var(--muted);
            line-height: 1.7;
            max-width: 460px;
            margin: 0 auto 2rem;
        }

        .hero-cta {
            display: flex;
            gap: .75rem;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }

        .link-quiet {
            font-size: .9rem;
            font-weight: 500;
            color: var(--light);
            text-decoration: none;
            padding: .65rem .5rem;
        }

        .link-quiet:hover {
            text-decoration: underline;
        }

        .hero-img {
            width: 100%;
            height: clamp(220px, 45vw, 380px);
            object-fit: cover;
            border-radius: var(--radius);
            border: 1px solid var(--line);
            border-top: 5px solid var(--blue);
        }

        .features {
            padding: 4rem 0;
            background: #0a1530;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }

        .feature img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .feature h3 {
            color: var(--light);
            font-size: 1rem;
            margin-bottom: .35rem;
        }

        .feature p {
            font-size: .875rem;
            color: var(--muted);
        }

        .cta-band {
            padding: 4rem 0;
            text-align: center;
        }

        .cta-band h2 {
            font-size: clamp(1.4rem, 4vw, 1.8rem);
            margin-bottom: .6rem;
        }

        .cta-band p {
            color: var(--muted);
            margin-bottom: 1.75rem;
        }

        @media (min-width: 860px) {
            .hero-grid {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
                padding: 5rem 0;
                text-align: left;
            }

            .hero p.lead {
                margin-left: 0;
            }

            .hero-cta {
                justify-content: flex-start;
            }
        }

        /* ---------- Auth pages (login / register) ---------- */
        .auth-page {
            display: flex;
            min-height: 100vh;
        }

        .auth-form-side {
            width: 45%;
            padding: 3rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--panel);
        }

        .auth-photo {
            width: 55%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .auth-photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(5, 7, 13, .55), rgba(10, 21, 48, .8));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            text-align: center;
        }

        .auth-photo-text {
            max-width: 380px;
        }

        .auth-photo-text h2 {
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.25;
        }

        .auth-photo-text p {
            color: rgba(255, 255, 255, .85);
            font-size: 1.05rem;
            font-weight: 500;
            line-height: 1.75;
            margin-bottom: .75rem;
        }

        .auth-photo-text p:last-child {
            margin-bottom: 0;
        }

        .form-box {
            width: 100%;
            max-width: 380px;
        }

        .form-box h1 {
            font-size: clamp(1.4rem, 4vw, 1.6rem);
            font-weight: 700;
            margin-bottom: .3rem;
            line-height: 1.2;
        }

        .form-box .sub {
            font-size: .875rem;
            color: var(--muted);
            margin-bottom: 2.25rem;
        }

        label {
            display: block;
            font-size: .8rem;
            font-weight: 500;
            margin-bottom: .4rem;
            color: var(--muted);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: .75rem .9rem;
            border: 1px solid var(--line);
            border-radius: 8px;
            font-size: 16px;
            /* prevents iOS zoom on focus */
            margin-bottom: 1.15rem;
            background: var(--black);
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
            color: var(--text);
        }

        input::placeholder {
            color: #5d6b8a;
        }

        input:hover {
            border-color: #2d4272;
        }

        input:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(30, 107, 255, .25);
        }

        .form-footer {
            margin-top: 1.5rem;
            font-size: .8rem;
            color: var(--muted);
        }

        .form-footer a {
            color: var(--light);
            font-weight: 500;
            text-decoration: none;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }

        .field {
            margin-bottom: 1.15rem;
            position: relative;
        }

        .field input {
            margin-bottom: 0;
        }

        .pw-wrap {
            position: relative;
        }

        .pw-wrap input {
            padding-right: 2.75rem;
        }

        .toggle-pw {
            position: absolute;
            right: .7rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--muted);
            padding: 0;
            display: flex;
            align-items: center;
        }

        .toggle-pw:hover {
            color: var(--light);
        }

        .toggle-pw svg {
            width: 18px;
            height: 18px;
        }

        .eye-off {
            display: none;
        }

        .toggle-pw.active .eye-on {
            display: none;
        }

        .toggle-pw.active .eye-off {
            display: block;
        }

        .field-error {
            font-size: .78rem;
            color: var(--danger);
            margin-top: .35rem;
        }

        .input-error {
            border-color: var(--danger) !important;
            background: var(--danger-bg) !important;
        }

        .input-error:focus {
            box-shadow: 0 0 0 3px rgba(255, 122, 122, .2) !important;
        }

        .error {
            font-size: .8rem;
            color: #ffb4b4;
            background: var(--danger-bg);
            border-left: 3px solid var(--danger);
            padding: .5rem .75rem;
            margin-bottom: 1rem;
            border-radius: 0 6px 6px 0;
        }

        .form-error {
            font-size: .85rem;
            color: #ffb4b4;
            background: var(--danger-bg);
            border: 1px solid var(--danger-line);
            border-radius: 8px;
            padding: .65rem .85rem;
            margin-bottom: 1.25rem;
            font-weight: 500;
        }

        /* ---------- Footer ---------- */
        footer {
            border-top: 1px solid var(--line);
            background: var(--black);
        }

        footer .footer-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: .5rem;
            flex-wrap: wrap;
            padding: 1.25rem 0;
            font-size: .8rem;
            color: var(--muted);
        }

        @media (max-width: 768px) {
            .auth-form-side {
                width: 100%;
            }

            .auth-photo {
                display: none;
            }
        }

        @media (max-width: 480px) {

            .nav-links a:not(.cta) {
                padding-inline: .6rem;
            }

            .brand {
                font-size: 1.1rem;
                letter-spacing: 1px;
            }

            footer .footer-inner {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    @unless(trim($__env->yieldContent('hide-nav')))
        @php
            $navUser = Auth::user();
            $navInitials = $navUser
                ? collect(preg_split('/\s+/', trim($navUser->name)))->filter()->take(2)->map(fn($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('')
                : '';
        @endphp
        <nav>
            <div class="nav-inner">
                <a href="/" class="brand"><b>AUTH</b> APP</a>
                <div class="nav-links">
                    @auth
                        <div class="avatar-wrap">
                            <button class="avatar" id="avatarBtn" aria-haspopup="true" aria-expanded="false"
                                aria-label="Account menu">{{ $navInitials }}</button>
                            <div class="dropdown" id="dropdown">
                                <div class="dropdown-header">
                                    <p class="dd-name">{{ $navUser->name }}</p>
                                    <p class="dd-email">{{ $navUser->email }}</p>
                                </div>
                                <a href="/dashboard">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path
                                            d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zm0 9.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zm9.75-9.75A2.25 2.25 0 0115.75 3.75H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zm0 9.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                    </svg>
                                    Dashboard
                                </a>
                                <div class="divider"></div>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="logout-btn" id="logoutBtn">
                                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path
                                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3h-9m9 0l-3-3m3 3l-3 3" />
                                        </svg>
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="/login">Log in</a>
                        <a href="/register" class="cta">Sign up</a>
                    @endauth
                </div>
            </div>
        </nav>
    @endunless
    <div class="page-loader" id="pageLoader"></div>
    @yield('content')
    <script>
        // Client-side validation + loading state
        var rules = {
            name: { msg: 'Please enter your name.' },
            email: { msg: 'Please enter your email address.', email: 'Please enter a valid email address.' },
            password: { msg: 'Please enter a password.' },
            password_confirmation: { msg: 'Please confirm your password.' }
        };

        function clearFieldError(field) {
            field.classList.remove('input-error');
            var err = field.parentNode.querySelector('.field-error');
            if (err) err.remove();
        }

        function showFieldError(field, msg) {
            field.classList.add('input-error');
            var existing = field.parentNode.querySelector('.field-error');
            if (existing) existing.remove();
            var p = document.createElement('p');
            p.className = 'field-error';
            p.textContent = msg;
            field.parentNode.appendChild(p);
        }

        function isValidEmail(val) {
            return /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/.test(val);
        }

        // Clear error on typing
        document.querySelectorAll('input').forEach(function (input) {
            input.addEventListener('input', function () {
                clearFieldError(input);
            });
        });

        document.querySelectorAll('form[novalidate]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var valid = true;
                var fields = form.querySelectorAll('input:not([type="hidden"])');

                fields.forEach(function (field) {
                    clearFieldError(field);
                    var rule = rules[field.name];
                    if (!rule) return;

                    if (!field.value.trim()) {
                        showFieldError(field, rule.msg);
                        valid = false;
                    } else if (field.type === 'email' && !isValidEmail(field.value) && rule.email) {
                        showFieldError(field, rule.email);
                        valid = false;
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    return;
                }

                var btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    var text = btn.textContent;
                    btn.innerHTML = '<span class="spinner"></span>' + text + '...';
                }
            });
        });

        // Loading state for other forms (logout etc)
        document.querySelectorAll('form:not([novalidate])').forEach(function (form) {
            form.addEventListener('submit', function () {
                var btn = form.querySelector('button[type="submit"]');
                if (btn && !btn.disabled) {
                    btn.disabled = true;
                    var text = btn.textContent;
                    btn.innerHTML = '<span class="spinner"></span>' + text + '...';
                }
            });
        });

        // Avatar dropdown toggle
        var avatarBtn = document.getElementById('avatarBtn');
        var dropdown = document.getElementById('dropdown');
        if (avatarBtn) {
            avatarBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = dropdown.classList.toggle('open');
                avatarBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            document.addEventListener('click', function (e) {
                if (!dropdown.contains(e.target)) {
                    dropdown.classList.remove('open');
                    avatarBtn.setAttribute('aria-expanded', 'false');
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    dropdown.classList.remove('open');
                    avatarBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Logout loading state
        var logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.closest('form').addEventListener('submit', function () {
                logoutBtn.disabled = true;
                logoutBtn.innerHTML = '<span class="spinner"></span>Signing out...';
            });
        }

        // Password show/hide toggle
        document.querySelectorAll('.toggle-pw').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.getAttribute('data-target'));
                if (input.type === 'password') {
                    input.type = 'text';
                    btn.classList.add('active');
                } else {
                    input.type = 'password';
                    btn.classList.remove('active');
                }
            });
        });

        // Page loading bar
        var loader = document.getElementById('pageLoader');
        window.addEventListener('beforeunload', function () {
            loader.classList.add('loading');
        });
        window.addEventListener('pageshow', function () {
            loader.classList.remove('loading');
            loader.classList.add('done');
            setTimeout(function () {
                loader.classList.remove('done');
                loader.style.width = '0';
            }, 500);
        });
    </script>
</body>

</html>