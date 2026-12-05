<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8f6">
    <title>{{ config('app.name', 'Workspace') }} — A simpler way to stay on top</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #17231d;
            background: #f7f8f6;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 88px;
            border-bottom: 1px solid #e8ebe6;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .brand-mark {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 11px;
            background: #245c43;
            color: #fff;
        }

        .brand-mark svg {
            width: 18px;
            height: 18px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-login {
            color: #526159;
            transition: color 160ms ease;
        }

        .nav-login:hover {
            color: #17231d;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 0 19px;
            border: 1px solid #245c43;
            border-radius: 8px;
            background: #245c43;
            color: #fff;
            font-size: 13px;
            font-weight: 650;
            transition: background 160ms ease, transform 160ms ease;
        }

        .button:hover {
            transform: translateY(-1px);
            background: #1d4b37;
        }

        .button svg {
            width: 15px;
            height: 15px;
        }

        .hero {
            display: grid;
            grid-template-columns: 1fr 0.95fr;
            align-items: center;
            gap: 76px;
            min-height: 660px;
            padding: 64px 0 86px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 22px;
            color: #397252;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.11em;
            text-transform: uppercase;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #4a9a69;
            box-shadow: 0 0 0 4px #e6f1e9;
        }

        h1 {
            max-width: 530px;
            margin: 0;
            font-size: clamp(42px, 5.2vw, 65px);
            font-weight: 650;
            letter-spacing: -0.065em;
            line-height: 1.06;
        }

        .intro {
            max-width: 430px;
            margin: 22px 0 30px;
            color: #69756e;
            font-size: 16px;
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .text-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #526159;
            font-size: 13px;
            font-weight: 600;
        }

        .text-link:hover {
            color: #245c43;
        }

        .text-link svg {
            width: 15px;
            height: 15px;
        }

        .dashboard-wrap {
            position: relative;
            padding: 16px;
        }

        .dashboard-wrap::before {
            position: absolute;
            z-index: -1;
            inset: 5% -5% -4% 12%;
            border-radius: 32px;
            background: #e9eee8;
            content: "";
            transform: rotate(4deg);
        }

        .dashboard-card {
            overflow: hidden;
            border: 1px solid #e9ece8;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 28px 70px rgb(34 55 42 / 10%), 0 3px 10px rgb(34 55 42 / 4%);
        }

        .dashboard-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 21px 23px;
            border-bottom: 1px solid #eef0ed;
        }

        .dashboard-title {
            margin: 0;
            font-size: 14px;
            font-weight: 650;
            letter-spacing: -0.02em;
        }

        .dashboard-caption {
            margin: 5px 0 0;
            color: #89938d;
            font-size: 11px;
        }

        .avatar {
            display: grid;
            width: 32px;
            height: 32px;
            place-items: center;
            border-radius: 50%;
            background: #e7f0e9;
            color: #397252;
            font-size: 11px;
            font-weight: 700;
        }

        .dashboard-content {
            padding: 22px 23px 24px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat {
            padding: 15px;
            border: 1px solid #edf0ec;
            border-radius: 9px;
        }

        .stat-label {
            margin: 0;
            color: #89938d;
            font-size: 10px;
            font-weight: 550;
        }

        .stat-value {
            margin: 9px 0 0;
            font-size: 23px;
            font-weight: 650;
            letter-spacing: -0.05em;
        }

        .stat-change {
            margin-left: 5px;
            color: #43835b;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0;
        }

        .activity {
            margin-top: 21px;
            padding: 16px 16px 12px;
            border: 1px solid #edf0ec;
            border-radius: 9px;
        }

        .activity-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 13px;
        }

        .activity-title {
            margin: 0;
            font-size: 11px;
            font-weight: 650;
        }

        .activity-period {
            color: #89938d;
            font-size: 10px;
        }

        .chart {
            display: block;
            width: 100%;
            height: 103px;
        }

        .chart-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
            color: #a0a9a3;
            font-size: 9px;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            padding: 19px 0 25px;
            border-top: 1px solid #e8ebe6;
            color: #8a948e;
            font-size: 11px;
        }

        @media (max-width: 800px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 36px;
                min-height: auto;
                padding: 76px 0 72px;
            }

            .hero-copy {
                max-width: 590px;
            }

            .dashboard-wrap {
                width: min(520px, 100%);
                margin: 0 auto;
            }
        }

        @media (max-width: 480px) {
            .page {
                width: min(100% - 36px, 1120px);
            }

            .topbar {
                min-height: 72px;
            }

            .nav-actions {
                gap: 14px;
            }

            .nav-actions .button {
                min-height: 39px;
                padding: 0 13px;
            }

            .hero {
                gap: 27px;
                padding: 64px 0 56px;
            }

            h1 {
                font-size: 45px;
            }

            .intro {
                font-size: 15px;
            }

            .hero-actions {
                flex-wrap: wrap;
            }

            .dashboard-wrap {
                padding: 8px;
            }

            .dashboard-head {
                padding: 17px;
            }

            .dashboard-content {
                padding: 16px;
            }

            .footer {
                gap: 12px;
                font-size: 10px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header class="topbar">
            <a class="brand" href="{{ url('/') }}" aria-label="{{ config('app.name', 'Workspace') }} home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 12.5 9.2 17 19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <span>{{ config('app.name', 'Workspace') }}</span>
            </a>

            <nav class="nav-actions" aria-label="Main navigation">
                @auth
                    <a class="nav-login" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="button" href="{{ route('dashboard') }}">
                        Open dashboard
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                @else
                    <a class="nav-login" href="{{ route('login') }}">Log in</a>
                    @if (Route::has('register'))
                        <a class="button" href="{{ route('register') }}">Get started</a>
                    @endif
                @endauth
            </nav>
        </header>

        <main class="hero">
            <section class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span> Your workspace, simplified</p>
                <h1>A clearer view of your work.</h1>
                <p class="intro">
                    Bring your day into focus. Keep the important things organized and everything you need just one step away.
                </p>
                <div class="hero-actions">
                    @auth
                        <a class="button" href="{{ route('dashboard') }}">
                            Go to your dashboard
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    @else
                        <a class="button" href="{{ route('login') }}">
                            Log in to your dashboard
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        @if (Route::has('register'))
                            <a class="text-link" href="{{ route('register') }}">
                                Create an account
                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        @endif
                    @endauth
                </div>
            </section>

            <div class="dashboard-wrap" aria-label="Preview of the dashboard">
                <section class="dashboard-card" aria-label="Dashboard preview">
                    <header class="dashboard-head">
                        <div>
                            <h2 class="dashboard-title">Overview</h2>
                            <p class="dashboard-caption">Here’s how things are going</p>
                        </div>
                        <span class="avatar" aria-hidden="true">JD</span>
                    </header>
                    <div class="dashboard-content">
                        <div class="stats">
                            <article class="stat">
                                <p class="stat-label">Total projects</p>
                                <p class="stat-value">12 <span class="stat-change">+2 this month</span></p>
                            </article>
                            <article class="stat">
                                <p class="stat-label">Tasks completed</p>
                                <p class="stat-value">84 <span class="stat-change">+12.5%</span></p>
                            </article>
                        </div>
                        <div class="activity">
                            <div class="activity-head">
                                <h3 class="activity-title">Weekly activity</h3>
                                <span class="activity-period">This week</span>
                            </div>
                            <svg class="chart" viewBox="0 0 440 110" preserveAspectRatio="none" role="img" aria-label="A rising weekly activity chart">
                                <path d="M0 85H440M0 55H440M0 25H440" stroke="#edf0ec" stroke-width="1" />
                                <path d="M0 82C28 76 35 58 66 64S102 76 132 55 174 61 198 47 235 54 264 35 304 49 330 30 366 41 396 19 423 23 440 10V110H0Z" fill="#eaf3ec" />
                                <path d="M0 82C28 76 35 58 66 64S102 76 132 55 174 61 198 47 235 54 264 35 304 49 330 30 366 41 396 19 423 23 440 10" fill="none" stroke="#43835b" stroke-width="2.5" stroke-linecap="round" />
                                <circle cx="330" cy="30" r="4" fill="#fff" stroke="#43835b" stroke-width="2" />
                            </svg>
                            <div class="chart-labels" aria-hidden="true">
                                <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>

        <footer class="footer">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Workspace') }}</span>
            <span>Made for a more focused workday</span>
        </footer>
    </div>
</body>
</html>