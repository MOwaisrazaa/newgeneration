<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired — New Generation Admin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('bawanytraders/assets/favicon-32x32.png') }}?v=7" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('bawanytraders/assets/favicon-16x16.png') }}?v=7" />
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('bawanytraders/assets/favicon-48x48.png') }}?v=7" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('bawanytraders/assets/apple-touch-icon.png') }}?v=7" />
    <link rel="shortcut icon" href="{{ asset('bawanytraders/assets/favicon.ico') }}?v=7" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --ng-bg: #F8FAFC;
            --ng-card-bg: #FFFFFF;
            --ng-navy-dark: #0B1325;
            --ng-heading: #0F172A;
            --ng-text-muted: #64748B;
            --ng-teal: #00969A;
            --ng-teal-hover: #007A7E;
            --ng-teal-light: #E6F4F4;
            --ng-teal-border: rgba(0, 150, 154, 0.25);
            --ng-border: #E2E8F0;
            --ng-shadow: 0 16px 40px rgba(11, 19, 37, 0.06), 0 4px 12px rgba(11, 19, 37, 0.03);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--ng-bg);
            color: var(--ng-heading);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            -webkit-font-smoothing: antialiased;
        }

        .admin-expired-card {
            background: var(--ng-card-bg);
            border: 1px solid var(--ng-border);
            border-top: 4px solid var(--ng-teal);
            border-radius: 20px;
            box-shadow: var(--ng-shadow);
            width: calc(100% - 24px);
            max-width: 480px;
            padding: 40px 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .brand-logo-container {
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .brand-logo-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo-img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }

        .brand-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1;
            text-align: left;
        }

        .brand-logo-title {
            font-family: 'Space Grotesk', 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
            text-transform: uppercase;
            color: var(--ng-navy-dark);
        }

        .brand-logo-subtitle {
            font-size: 0.52rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--ng-teal);
            letter-spacing: 1.5px;
            margin-top: 2px;
        }

        .brand-admin-badge {
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: var(--ng-teal-light);
            color: var(--ng-teal);
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid var(--ng-teal-border);
        }

        .icon-circle {
            width: 68px;
            height: 68px;
            background: var(--ng-teal-light);
            border: 1px solid var(--ng-teal-border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            color: var(--ng-teal);
        }

        .card-heading {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--ng-heading);
            margin-bottom: 10px;
            letter-spacing: -0.01em;
        }

        .card-subtext {
            font-size: 0.92rem;
            color: var(--ng-text-muted);
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn-signin-admin {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 24px;
            background-color: var(--ng-teal);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(0, 150, 154, 0.25);
            border: none;
            cursor: pointer;
        }

        .btn-signin-admin:hover {
            background-color: var(--ng-teal-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 150, 154, 0.35);
            color: #ffffff;
        }

        .btn-signin-admin:active {
            transform: translateY(0);
        }

        @media (max-width: 480px) {
            body {
                padding: 16px 12px;
            }
            .admin-expired-card {
                padding: 30px 22px;
                border-radius: 18px;
            }
            .brand-logo-img {
                height: 36px;
            }
            .brand-logo-title {
                font-size: 1.25rem;
            }
            .card-heading {
                font-size: 1.3rem;
            }
            .card-subtext {
                font-size: 0.88rem;
                margin-bottom: 24px;
            }
            .icon-circle {
                width: 64px;
                height: 64px;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-expired-card">
        <div class="brand-logo-container">
            <div class="brand-logo-wrapper">
                <img src="{{ asset('bawanytraders/images/logo.png') }}" alt="New Generation" class="brand-logo-img">
                <div class="brand-logo-text">
                    <span class="brand-logo-title">NEW GENERATION</span>
                    <span class="brand-logo-subtitle">TRADERS OFFICIAL</span>
                </div>
            </div>
            <span class="brand-admin-badge">Admin</span>
        </div>

        <div class="icon-circle">
            <i data-lucide="clock" style="width: 32px; height: 32px;"></i>
        </div>

        <h1 class="card-heading">Your session has expired</h1>
        <p class="card-subtext">Your session expired due to inactivity.<br>Please sign in again to continue.</p>

        <a href="{{ route('sign-in') }}" class="btn-signin-admin">
            <i data-lucide="log-in" style="width: 18px; height: 18px;"></i>
            <span>Sign In Again</span>
        </a>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</body>
</html>
