<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Training Institute Manager')</title>
        <style>
            :root {
                color-scheme: light;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                color: #172033;
                background: #f3f6fb;
                font-synthesis: none;
                text-rendering: optimizeLegibility;
                -webkit-font-smoothing: antialiased;
                --ink: #172033;
                --muted: #748096;
                --line: #e7ebf2;
                --brand: #3759d7;
                --brand-dark: #2947b8;
                --surface: #fff;
                --shadow: 0 20px 55px rgba(24, 39, 75, 0.08);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                padding: 34px 24px 48px;
                background:
                    radial-gradient(ellipse at 12% 0%, rgba(86, 124, 255, 0.12), transparent 34rem),
                    radial-gradient(ellipse at 100% 10%, rgba(111, 219, 194, 0.12), transparent 28rem),
                    #f3f6fb;
            }

            .container {
                width: min(1120px, 100%);
                margin: 0 auto;
            }

            .page-content {
                min-height: 440px;
                margin-top: 22px;
                padding: clamp(24px, 5vw, 48px);
                overflow: hidden;
                background: var(--surface);
                border: 1px solid rgba(226, 232, 242, 0.9);
                border-radius: 22px;
                box-shadow: var(--shadow);
            }

            .page-actions {
                margin: 22px 0;
            }

            h1, h2, h3 {
                margin: 0 0 12px;
                color: var(--ink);
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                letter-spacing: -0.035em;
            }

            h1 {
                font-size: clamp(1.8rem, 3vw, 2.45rem);
                font-weight: 800;
                line-height: 1.15;
            }

            h2 {
                font-size: 1.45rem;
            }

            p {
                line-height: 1.65;
            }

            a {
                color: var(--brand);
                font-weight: 600;
                text-decoration: none;
                transition: color 150ms ease, background 150ms ease, transform 150ms ease;
            }

            a:hover {
                color: var(--brand-dark);
            }

            .site-nav {
                display: flex;
                min-height: 76px;
                align-items: center;
                justify-content: space-between;
                gap: 24px;
                padding: 12px 20px;
                background: rgba(255, 255, 255, 0.9);
                border: 1px solid rgba(226, 232, 242, 0.9);
                border-radius: 18px;
                box-shadow: 0 8px 26px rgba(24, 39, 75, 0.045);
            }

            .brand {
                display: inline-flex;
                align-items: center;
                gap: 11px;
                color: var(--ink);
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                font-size: 0.98rem;
                font-weight: 800;
                letter-spacing: -0.03em;
            }

            .brand:hover {
                color: var(--ink);
            }

            .brand-mark {
                display: grid;
                width: 42px;
                height: 42px;
                place-items: center;
                color: white;
                background: linear-gradient(140deg, #5977f0, #354fca);
                border-radius: 13px;
                box-shadow: 0 6px 14px rgba(55, 89, 215, 0.24);
                font-size: 0.78rem;
                letter-spacing: 0.04em;
            }

            .brand-copy span {
                display: block;
                margin-top: 1px;
                color: #8993a5;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                font-size: 0.67rem;
                font-weight: 600;
                letter-spacing: 0.11em;
                text-transform: uppercase;
            }

            .brand-copy,
            .nav-links button {
                white-space: nowrap;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .nav-link {
                padding: 10px 13px;
                color: #566176;
                border-radius: 10px;
                font-size: 0.92rem;
            }

            .nav-link:hover {
                color: var(--brand);
                background: #f2f5ff;
            }

            .user-chip {
                display: inline-flex;
                align-items: center;
                gap: 9px;
                margin-right: 7px;
                padding: 7px 12px 7px 8px;
                color: #45516a;
                background: #f5f7fb;
                border: 1px solid #edf0f5;
                border-radius: 999px;
                font-size: 0.87rem;
                font-weight: 600;
            }

            .user-avatar {
                display: grid;
                width: 30px;
                height: 30px;
                place-items: center;
                color: #344cb7;
                background: #e5eaff;
                border-radius: 50%;
                font-size: 0.78rem;
                font-weight: 700;
            }

            .alert {
                margin-bottom: 22px;
                padding: 14px 17px;
                color: #17684d;
                background: #ecfaf3;
                border: 1px solid #cceedd;
                border-radius: 12px;
                font-weight: 600;
            }

            .error-list {
                margin-bottom: 22px;
                padding: 14px 18px;
                color: #a23838;
                background: #fff3f1;
                border: 1px solid #f4d2cc;
                border-radius: 12px;
            }

            form {
                display: grid;
                gap: 18px;
            }

            .page-content form:not(.inline-form) {
                max-width: 720px;
            }

            .page-content:has(input[type="password"]) form {
                max-width: 470px;
            }

            label {
                display: block;
                margin-bottom: 7px;
                color: #39445a;
                font-size: 0.9rem;
                font-weight: 700;
            }

            input:not([type="checkbox"]):not([type="hidden"]),
            textarea,
            select {
                display: block;
                width: 100%;
                min-height: 48px;
                padding: 11px 14px;
                color: var(--ink);
                background: #fbfcfe;
                border: 1px solid #dce2ec;
                border-radius: 11px;
                outline: none;
                font: inherit;
                transition: border-color 150ms ease, box-shadow 150ms ease, background 150ms ease;
            }

            textarea {
                min-height: 120px;
                resize: vertical;
            }

            input:not([type="checkbox"]):not([type="hidden"]):focus,
            textarea:focus,
            select:focus {
                background: #fff;
                border-color: #8398f5;
                box-shadow: 0 0 0 4px rgba(85, 112, 231, 0.12);
            }

            input[type="checkbox"] {
                width: 17px;
                height: 17px;
                margin: 0 7px 0 0;
                accent-color: var(--brand);
                vertical-align: -3px;
            }

            button,
            .button-link {
                display: inline-flex;
                min-height: 43px;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 10px 16px;
                color: white;
                background: linear-gradient(135deg, #4a68e4, #3453ce);
                border: none;
                border-radius: 11px;
                cursor: pointer;
                font: inherit;
                font-size: 0.9rem;
                font-weight: 700;
                box-shadow: 0 5px 12px rgba(55, 89, 215, 0.18);
                transition: background 150ms ease, box-shadow 150ms ease, transform 150ms ease;
            }

            button:hover,
            .button-link:hover {
                color: white;
                background: linear-gradient(135deg, #3e5edb, #2948bd);
                box-shadow: 0 8px 18px rgba(55, 89, 215, 0.24);
                transform: translateY(-1px);
            }

            button:focus-visible,
            a:focus-visible,
            input:focus-visible,
            select:focus-visible,
            textarea:focus-visible {
                outline: 3px solid rgba(76, 105, 224, 0.35);
                outline-offset: 3px;
            }

            .actions {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 10px;
            }

            .actions form {
                display: inline-flex;
                margin: 0;
            }

            .danger {
                color: #a63d48;
                background: #fff0f0;
                border: 1px solid #f4d9dc;
                box-shadow: none;
            }

            .danger:hover {
                color: #922f3a;
                background: #ffe4e5;
                box-shadow: none;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 18px;
                font-size: 0.92rem;
            }

            th, td {
                padding: 15px 14px;
                border-bottom: 1px solid var(--line);
                text-align: left;
            }

            th {
                color: #778198;
                background: #f8f9fc;
                font-size: 0.74rem;
                font-weight: 700;
                letter-spacing: 0.075em;
                text-transform: uppercase;
                white-space: nowrap;
            }

            th:first-child {
                border-radius: 10px 0 0 10px;
            }

            th:last-child {
                border-radius: 0 10px 10px 0;
            }

            tbody tr {
                transition: background 120ms ease;
            }

            tbody tr:hover {
                background: #fafbff;
            }

            tbody tr:last-child td {
                border-bottom: 0;
            }

            .table-wrap {
                width: 100%;
                overflow-x: auto;
                border: 1px solid var(--line);
                border-radius: 13px;
            }

            .table-wrap table {
                min-width: 650px;
                margin-top: 0;
            }

            .muted {
                margin-top: 0;
                color: var(--muted);
            }

            .empty-state {
                margin-top: 22px;
                padding: 42px 24px;
                color: var(--muted);
                background: #f8f9fc;
                border: 1px dashed #dce2ec;
                border-radius: 15px;
                text-align: center;
            }

            .empty-state p {
                margin: 0;
            }

            .detail-list {
                display: grid;
                max-width: 760px;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                margin: 25px 0;
            }

            .detail-list p {
                margin: 0;
                padding: 16px 18px;
                background: #f8f9fc;
                border: 1px solid var(--line);
                border-radius: 12px;
            }

            .detail-list p:first-child {
                grid-column: 1 / -1;
            }

            .detail-list strong {
                display: block;
                margin-bottom: 4px;
                color: #7b8599;
                font-size: 0.76rem;
                letter-spacing: 0.05em;
                text-transform: uppercase;
            }

            .detail-list p span {
                color: #29344a;
                font-weight: 600;
            }

            .welcome-hero {
                position: relative;
                overflow: hidden;
                padding: clamp(28px, 6vw, 58px);
                background:
                    radial-gradient(circle at 88% 18%, rgba(116, 144, 255, 0.28), transparent 16rem),
                    linear-gradient(135deg, #f3f6ff, #f5fbfa);
                border: 1px solid #e6ebf7;
                border-radius: 20px;
            }

            .eyebrow {
                display: inline-flex;
                margin-bottom: 15px;
                padding: 7px 11px;
                color: #4058bd;
                background: #e8edff;
                border-radius: 999px;
                font-size: 0.75rem;
                font-weight: 700;
                letter-spacing: 0.09em;
                text-transform: uppercase;
            }

            .welcome-hero h1 {
                max-width: 650px;
                font-size: clamp(2.2rem, 5vw, 3.7rem);
            }

            .welcome-hero p {
                max-width: 570px;
                margin: 16px 0 25px;
                color: #657187;
                font-size: 1.05rem;
            }

            .welcome-hero .actions {
                gap: 12px;
            }

            .text-link {
                display: inline-flex;
                min-height: 43px;
                align-items: center;
                padding: 10px 15px;
                border: 1px solid #dfe5f1;
                border-radius: 11px;
            }

            @media (max-width: 640px) {
                body {
                    padding: 16px 12px 28px;
                }

                .site-nav {
                    min-height: 66px;
                    gap: 6px;
                    padding: 10px 8px;
                    border-radius: 15px;
                }

                .brand {
                    gap: 6px;
                    font-size: 0.78rem;
                }

                .brand-mark {
                    width: 36px;
                    height: 36px;
                    border-radius: 11px;
                }

                .brand-copy span {
                    display: none;
                }

                .nav-links {
                    gap: 0;
                }

                .nav-link {
                    padding: 8px 6px;
                    font-size: 0.82rem;
                }

                .nav-links button {
                    min-height: 38px;
                    padding-inline: 10px;
                }

                .user-chip {
                    gap: 6px;
                    margin-right: 0;
                    padding: 5px;
                    border: 0;
                    background: transparent;
                    font-size: 0;
                }

                .user-avatar {
                    width: 32px;
                    height: 32px;
                    font-size: 0.78rem;
                }

                .page-content {
                    min-height: 400px;
                    margin-top: 14px;
                    padding: 25px 18px;
                    border-radius: 17px;
                }

                .detail-list {
                    grid-template-columns: 1fr;
                }

                .detail-list p:first-child {
                    grid-column: auto;
                }

                table {
                    font-size: 0.86rem;
                }

                th, td {
                    padding: 12px 10px;
                }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <x-navbar />

            <main class="page-content">
                @if (session('success'))
                    <div class="alert">{{ session('success') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>
