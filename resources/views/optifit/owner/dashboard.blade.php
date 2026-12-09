 
@php
    $gyms = collect($live['gyms']);

    $statusLabels = [
        'pending' => 'قيد المراجعة',
        'approved' => 'معتمد',
        'rejected' => 'مرفوض'
    ];

    $ownerInitial = mb_strtoupper(
        mb_substr(trim($live['user']['name']), 0, 1)
    );
@endphp

<!DOCTYPE html>
<html lang="ar" dir="rtl" data-apx-theme="volt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d120f">

    <script src="{{ asset('optifit-apex-assets/js/apex-theme.js') }}"></script>

    <title>لوحة التحكم | OptiFit</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link href="{{ asset('optifit-apex-assets/css/apex-shared.css') }}" rel="stylesheet">
    <link href="{{ asset('optifit-apex-assets/css/apex-role-dashboard.css') }}" rel="stylesheet">

    <style>

        /* Page */

        .owner-page {
            font-family: 'Tajawal', sans-serif;
            background:
                radial-gradient(
                    ellipse at 15% 0%,
                    color-mix(in srgb, var(--apx-a) 9%, transparent),
                    transparent 45%
                ),
                var(--apx-bg);
            min-height: 100vh;
        }

        .owner-page .apx-role-layout {
            grid-template-columns: 245px minmax(0, 1fr);
        }

        /* Sidebar */

        .owner-page .apx-role-sidebar {
            padding: 30px 20px;
            background: color-mix(
                in srgb,
                var(--apx-side) 85%,
                transparent
            );
            backdrop-filter: blur(25px);
        }

        .owner-page .apx-role-nav {
            gap: 8px;
        }

        .owner-page .apx-role-nav a {
            min-height: 48px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 500;
        }

        .owner-page .apx-role-nav a.is-active {
            color: var(--apx-a);
            background: color-mix(
                in srgb,
                var(--apx-a) 10%,
                transparent
            );
            border-color: color-mix(
                in srgb,
                var(--apx-a) 15%,
                transparent
            );
        }

        .owner-page .apx-role-avatar {
            border-radius: 50%;
        }

        /* Header */

        .owner-page .apx-role-topbar {
            height: 75px;
            padding: 0 32px;
            background: transparent;
            backdrop-filter: blur(20px);
        }

        .owner-page .apx-role-content {
            max-width: 1450px;
            padding: 32px;
        }

        .owner-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .owner-heading h1 {
            font-size: 30px;
            font-weight: 700;
            margin: 0;
        }

        .owner-heading p {
            color: var(--apx-muted);
            font-size: 15px;
            margin: 7px 0 0;
        }

        .owner-add-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 44px;
            padding: 10px 20px;
            border-radius: 11px;
            background: var(--apx-a);
            color: #101510;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s ease;
        }

        .owner-add-button:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
        }

        .owner-add-button svg {
            width: 19px;
            height: 19px;
        }

        /* Glass Cards */

        .owner-glass {
            background: linear-gradient(
                135deg,
                color-mix(
                    in srgb,
                    var(--apx-raised) 75%,
                    transparent
                ),
                color-mix(
                    in srgb,
                    var(--apx-surface) 65%,
                    transparent
                )
            );

            border: 1px solid color-mix(
                in srgb,
                var(--apx-a) 9%,
                var(--apx-border)
            );

            border-radius: 22px;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .12);
        }

        /* Overview */

        .owner-overview {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 20px;
            margin-bottom: 36px;
        }

        .owner-total-card {
            position: relative;
            overflow: hidden;
            padding: 26px;
            min-height: 245px;
            display: flex;
            flex-direction: column;

            background:
                radial-gradient(
                    ellipse at top left,
                    color-mix(
                        in srgb,
                        var(--apx-a) 17%,
                        transparent
                    ),
                    transparent 75%
                ),
                var(--apx-surface);
        }

        .owner-total-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .owner-total-head h2 {
            font-size: 16px;
            font-weight: 500;
            margin: 0;
        }

        .owner-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 13px;

            background: color-mix(
                in srgb,
                var(--apx-a) 9%,
                transparent
            );

            color: var(--apx-a);
        }

        .owner-icon svg {
            width: 21px;
            height: 21px;
        }

        .owner-total-number {
            font-size: 64px;
            font-weight: 700;
            line-height: 1.2;
            margin: 14px 0;
        }

        .owner-total-footer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid var(--apx-border);
        }

        .owner-total-footer div {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .owner-total-footer span {
            color: var(--apx-muted);
            font-size: 14px;
        }

        .owner-total-footer strong {
            font-size: 21px;
            font-weight: 700;
        }

        /* Other Statistics */

        .owner-metrics {
            padding: 10px 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .owner-metric {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 18px 0;
        }

        .owner-metric + .owner-metric {
            border-top: 1px solid var(--apx-border);
        }

        .owner-metric-info {
            flex: 1;
            min-width: 0;
        }

        .owner-metric-info h3 {
            font-size: 15px;
            font-weight: 500;
            margin: 0;
        }

        .owner-metric-info p {
            color: var(--apx-muted);
            font-size: 12px;
            margin: 4px 0 0;
        }

        .owner-metric-value {
            font-size: 28px;
            font-weight: 700;
        }

        /* Gyms Section */

        .owner-section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .owner-section-head h2 {
            font-size: 23px;
            font-weight: 700;
            margin: 0;
        }

        .owner-section-head a {
            color: var(--apx-a);
            font-size: 14px;
            text-decoration: none;
        }

        .owner-gyms-grid {
            display: grid;
            grid-template-columns: repeat(
                2, minmax(0, 1fr)
            );
            gap: 20px;
        }

        /* Gym Card */

        .owner-gym {
            padding: 24px;
            min-width: 0;
            transition: border-color .25s ease;
        }

        .owner-gym:hover {
            border-color: color-mix(
                in srgb,
                var(--apx-a) 35%,
                var(--apx-border)
            );
        }

        .owner-gym-header {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 24px;
        }

        .owner-gym-avatar {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 16px;

            background: color-mix(
                in srgb,
                var(--apx-a) 10%,
                transparent
            );

            color: var(--apx-a);
        }

        .owner-gym-avatar svg {
            width: 26px;
            height: 26px;
        }

        .owner-gym-name {
            flex: 1;
            min-width: 0;
        }

        .owner-gym-name h3 {
            margin: 0 0 5px;
            font-size: 21px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .owner-gym-name p {
            margin: 0;
            font-size: 13px;
            color: var(--apx-muted);
        }

        .owner-gym .apx-status-badge {
            height: auto;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 500;
        }

        /* Progress */

        .owner-progress {
            padding: 16px;
            border-radius: 14px;
            background: color-mix(
                in srgb,
                var(--apx-bg) 40%,
                transparent
            );
            margin-bottom: 20px;
        }

        .owner-progress-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 13px;
        }

        .owner-progress-head span {
            color: var(--apx-muted);
        }

        .owner-progress-head strong {
            color: var(--apx-a);
        }

        .owner-progress-track {
            height: 6px;
            border-radius: 10px;
            background: var(--apx-border);
            overflow: hidden;
        }

        .owner-progress-track i {
            display: block;
            height: 100%;
            border-radius: 10px;
            background: var(--apx-a);
        }

        /* Gym Information */

        .owner-gym-details {
            display: grid;
            gap: 15px;
            margin-bottom: 20px;
        }

        .owner-detail {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            font-size: 14px;
        }

        .owner-detail span {
            color: var(--apx-muted);
        }

        .owner-detail strong {
            font-weight: 500;
            text-align: end;
            overflow-wrap: anywhere;
        }

        .owner-gym-numbers {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .owner-gym-number {
            padding: 15px;
            border: 1px solid var(--apx-border);
            border-radius: 14px;
            text-align: center;
        }

        .owner-gym-number strong {
            display: block;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .owner-gym-number span {
            color: var(--apx-muted);
            font-size: 13px;
        }

        .owner-edit-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 45px;
            margin-top: 20px;
            border: 1px solid var(--apx-border);
            border-radius: 11px;
            color: var(--apx-text);
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: .2s ease;
        }

        .owner-edit-button:hover {
            background: color-mix(
                in srgb,
                var(--apx-a) 8%,
                transparent
            );
            border-color: var(--apx-a);
            color: var(--apx-a);
        }

        .owner-edit-button svg {
            width: 18px;
            height: 18px;
        }

        .owner-empty {
            padding: 45px 20px;
            text-align: center;
        }

        .owner-empty p {
            color: var(--apx-muted);
            margin-bottom: 22px;
        }

        .owner-mobile-nav {
            display: none;
        }

        /* Responsive */

        @media (max-width: 1150px) {

            .owner-overview {
                grid-template-columns: 1fr 1fr;
            }

            .owner-gyms-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 780px) {

            .owner-page .apx-role-layout {
                display: block;
            }

            .owner-page .apx-role-content {
                padding: 22px 16px 100px;
            }

            .owner-page .apx-role-topbar {
                padding: 0 16px;
            }

            .owner-heading h1 {
                font-size: 24px;
            }

            .owner-heading p {
                font-size: 13px;
            }

            .owner-overview {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .owner-total-card {
                min-height: 210px;
            }

            .owner-gym {
                padding: 18px;
            }

            .owner-mobile-nav {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                position: fixed;
                bottom: 0;
                right: 0;
                left: 0;
                z-index: 30;
                padding: 12px 8px;
                background: var(--apx-side);
                border-top: 1px solid var(--apx-border);
            }

            .owner-mobile-nav a {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 6px;
                font-size: 11px;
                color: var(--apx-muted);
                text-decoration: none;
            }

            .owner-mobile-nav a.is-active {
                color: var(--apx-a);
            }

            .owner-mobile-nav svg {
                width: 21px;
                height: 21px;
            }
        }

        @media (max-width: 460px) {

            .owner-heading {
                flex-wrap: wrap;
            }

            .owner-gym-header {
                flex-wrap: wrap;
            }

            .owner-total-card {
                padding: 20px;
            }

            .owner-metrics {
                padding: 6px 18px;
            }
        }

    </style>
</head>

<body class="apx-role-page owner-page">

    @include('optifit_apex.partials.icons')

    <a class="apx-skip" href="#role-content">
        انتقل إلى محتوى اللوحة
    </a>

    <div class="apx-role-layout">

        <!-- Sidebar -->

        <aside class="apx-role-sidebar">

            <a class="apx-brand" href="{{ route('dashboard') }}">
                <span class="apx-brand-mark">
                    <svg>
                        <use href="#apx-dumbbell"/>
                    </svg>
                </span>

                <span>OPTI<span>FIT</span></span>
            </a>

            <nav class="apx-role-nav" aria-label="تنقل صاحب النادي">

                <a class="is-active" href="{{ route('dashboard') }}" aria-current="page">
                    <svg><use href="#apx-home"/></svg>

لوحة التحكم
                </a>

                <a href="{{ route('owner.gyms.index') }}">
                    <svg><use href="#apx-building"/></svg>
                    إدارة النوادي
                </a>

                <a href="{{ route('owner.gyms.create') }}">
                    <svg><use href="#apx-plus"/></svg>
                    إضافة نادي
                </a>

                <a href="{{ route('owner.profile.edit') }}">
                    <svg><use href="#apx-user"/></svg>
                    ملفي الشخصي
                </a>

            </nav>

            <div class="apx-role-sidebar-footer">

                <div class="apx-role-profile">

                    <span class="apx-role-avatar">
                        {{ $ownerInitial }}
                    </span>

                    <div>
                        <strong>{{ $live['user']['name'] }}</strong>
                        <small>{{ $live['user']['email'] }}</small>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="apx-secondary apx-role-logout" type="submit">
                        <svg><use href="#apx-logout"/></svg>
                        تسجيل الخروج
                    </button>

                </form>

            </div>

        </aside>

        <!-- Main -->

        <div class="apx-role-main">

            <header class="apx-role-topbar">

                <a class="apx-brand apx-mobile-brand" href="{{ route('dashboard') }}">

                    <span class="apx-brand-mark">
                        <svg><use href="#apx-dumbbell"/></svg>
                    </span>

                    <span>OPTI<span>FIT</span></span>
.apx-role-page {
    min-height: 100vh;
    background: var(--apx-bg);
    color: var(--apx-text);
    font-family: 'Tajawal', system-ui, sans-serif
}

.apx-role-layout {
    display: grid;
    grid-template-columns: 260px 1fr;
    min-height: 100vh
}

.apx-role-sidebar {
    position: sticky;
    top: 0;
    height: 100vh;
    padding: 26px 18px;
    display: flex;
    flex-direction: column;
    border-inline-end: 1px solid var(--apx-border);
    background: linear-gradient(180deg, var(--apx-side), color-mix(in srgb, var(--apx-a) 4%, var(--apx-side)))
}

.apx-role-sidebar .apx-brand {
    padding: 0 8px 28px
}

.apx-role-nav {
    display: grid;
    gap: 7px
}

.apx-role-nav a {
    min-height: 48px;
    padding: 11px 13px;
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid transparent;
    border-radius: 13px;
    color: var(--apx-muted);
    font-size: .86rem;
    font-weight: 750
}

.apx-role-nav a:hover,
.apx-role-nav a:focus-visible {
    color: var(--apx-text);
    background: var(--apx-alt);
    border-color: var(--apx-border)
}

.apx-role-nav a.is-active {
    color: #0b130d;
    background: var(--apx-a)
}

.apx-role-sidebar-footer {
    margin-top: auto;
    padding-top: 18px;
    border-top: 1px solid var(--apx-border)
}

.apx-role-profile {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px
}

.apx-role-avatar {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    background: var(--apx-raised);
    color: var(--apx-a);
    font-weight: 900
}

.apx-role-profile strong,
.apx-role-profile small {
    display: block;
    max-width: 145px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap
}

.apx-role-profile small {
    color: var(--apx-muted);
    font-size: .67rem
}

.apx-role-logout {
    width: 100%;
    margin-top: 8px
}

.apx-role-main {
    min-width: 0
}

.apx-role-topbar {
    height: 80px;
    padding: 0 clamp(20px, 4vw, 56px);
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--apx-border);
    background: color-mix(in srgb, var(--apx-bg) 88%, transparent);
    backdrop-filter: blur(16px)
}

.apx-role-topbar-title small {
    display: block;
    color: var(--apx-muted);
    font-size: .7rem
}

.apx-role-topbar-title strong {
    font-size: 1rem
}

.apx-mobile-brand {
    display: none
}

.apx-role-actions {
    display: flex;
    gap: 9px
}

.apx-role-content {
    padding: clamp(24px, 4vw, 56px);
    max-width: 1500px;
    margin: auto
}

.apx-role-hero {
    display: flex;
    justify-content: space-between;
    gap: 24px;
    align-items: end;
    margin-bottom: 28px
}

.apx-role-hero h1 {
    margin: 8px 0;
    font-size: clamp(2rem, 4vw, 4rem);
    line-height: 1;
    letter-spacing: -.04em
}

.apx-role-hero p {
    margin: 0;
    color: var(--apx-muted);
    max-width: 680px
}

.apx-live-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid color-mix(in srgb, var(--apx-a) 35%, var(--apx-border));
    border-radius: 999px;
    background: color-mix(in srgb, var(--apx-a) 7%, var(--apx-surface));
    font-size: .72rem;
    font-weight: 800;
    white-space: nowrap
}

.apx-live-pill:before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--apx-a);
    box-shadow: 0 0 12px var(--apx-a)
}

.apx-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 28px
}

.apx-stat {
    min-height: 150px;
    padding: 21px;
    border: 1px solid var(--apx-border);
    border-radius: 19px;
    background: var(--apx-surface);
    position: relative;
    overflow: hidden
}

.apx-stat:after {
    content: "";
    position: absolute;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    left: -40px;
    bottom: -55px;
    background: color-mix(in srgb, var(--apx-a) 10%, transparent)
}

.apx-stat-head {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    color: var(--apx-muted);
    font-size: .75rem;
    font-weight: 800
}

.apx-stat-head span {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    background: var(--apx-alt);
    color: var(--apx-a)
}

.apx-stat-value {
    margin-top: 18px;
    font: 900 2.25rem/1 Arial, sans-serif
}

.apx-stat-hint {
    margin-top: 9px;
    color: var(--apx-muted);
    font-size: .67rem
}

.apx-panel {
    margin-top: 18px;
    border: 1px solid var(--apx-border);
    border-radius: 21px;
    background: var(--apx-surface);
    overflow: hidden
}

.apx-panel-head {
    padding: 21px 23px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    border-bottom: 1px solid var(--apx-border)
}

.apx-panel-head h2 {
    margin: 0;
    font-size: 1.15rem
}

.apx-panel-head p {
    margin: 4px 0 0;
    color: var(--apx-muted);
    font-size: .72rem
}

.apx-gym-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    padding: 20px
}

.apx-gym-card {
    padding: 20px;
    border: 1px solid var(--apx-border);
    border-radius: 17px;
    background: var(--apx-alt)
}

.apx-gym-card-top {
    display: flex;
    justify-content: space-between;
    gap: 15px
}

.apx-gym-card h3 {
    margin: 0 0 5px;
    font-size: 1.12rem
}

.apx-gym-card p {
    margin: 0;
    color: var(--apx-muted);
    font-size: .75rem
}

.apx-status-badge {
    height: 30px;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: .65rem;
    font-weight: 850;
    white-space: nowrap
}

.apx-status-badge.pending {
    color: #ffd678;
    background: #ffd35b18;
    border: 1px solid #ffd35b4d
}

.apx-status-badge.approved {
    color: var(--apx-a);
    background: color-mix(in srgb, var(--apx-a) 10%, transparent);
    border: 1px solid color-mix(in srgb, var(--apx-a) 35%, transparent)
}

.apx-status-badge.rejected {
    color: #ff8c98;
    background: #ff637218;
    border: 1px solid #ff63724d
}

.apx-completion {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 17px 0
}

.apx-completion>span {
    height: 6px;
    flex: 1;
    border-radius: 9px;
    background: var(--apx-border);
    overflow: hidden
}

.apx-completion i {
    height: 100%;
    display: block;
    background: var(--apx-a)
}

.apx-completion small {
    color: var(--apx-muted);
    font-size: .65rem
}

.apx-detail-list {
    display: grid;
    gap: 9px;
    margin-top: 15px
}

.apx-detail-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding-top: 9px;
    border-top: 1px solid var(--apx-border);
    font-size: .72rem
}

.apx-detail-row span {
    color: var(--apx-muted)
}

.apx-chip-list {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 14px
}

.apx-chip {
    padding: 5px 9px;
    border: 1px solid var(--apx-border);
    border-radius: 999px;
    background: var(--apx-surface);
    color: var(--apx-muted);
    font-size: .63rem
}

.apx-table-wrap {
    overflow: auto
}

.apx-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px
}

.apx-table th,
.apx-table td {
    padding: 15px 20px;
    text-align: right;
    border-bottom: 1px solid var(--apx-border);
    font-size: .75rem
}

.apx-table th {
    color: var(--apx-muted);
    font-size: .65rem;
    letter-spacing: .05em
}

.apx-table tbody tr:hover {
    background: var(--apx-alt)
}

.apx-table strong,
.apx-table small {
    display: block
}

.apx-table small {
    color: var(--apx-muted)
}

.apx-empty-state {
    padding: 45px 20px;
    text-align: center;
    color: var(--apx-muted)
}

.apx-empty-state svg {
    width: 40px;
    height: 40px;
    margin: 0 auto 12px;
    color: var(--apx-a)
}

.apx-note {
    margin-top: 20px;
    padding: 14px 17px;
    border: 1px solid var(--apx-border);
    border-radius: 14px;
    color: var(--apx-muted);
    background: var(--apx-alt);
    font-size: .72rem
}

.apx-note strong {
    color: var(--apx-text)
}

@media(max-width:1100px) {
    .apx-stats {
        grid-template-columns: repeat(2, 1fr)
    }

    .apx-gym-grid {
        grid-template-columns: 1fr
    }
}

@media(max-width:780px) {
    .apx-role-layout {
        display: block
    }

    .apx-role-sidebar {
        display: none
    }

    .apx-mobile-brand {
        display: inline-flex
    }

    .apx-role-topbar {
        height: 70px;
        padding: 0 15px
    }

    .apx-role-topbar-title {
        display: none
    }

    .apx-role-content {
        padding: 25px 15px
    }

    .apx-role-hero {
        align-items: flex-start;
        flex-direction: column
    }

    .apx-role-hero h1 {
        font-size: 2.35rem
    }

    .apx-stats {
        grid-template-columns: 1fr 1fr;
        gap: 10px
    }

    .apx-stat {
        min-height: 130px;
        padding: 16px
    }

    .apx-stat-value {
        font-size: 1.8rem
    }

    .apx-panel-head {
        padding: 17px
    }

    .apx-gym-grid {
        padding: 13px
    }

    .apx-gym-card {
        padding: 16px
    }
}

@media(max-width:460px) {
    .apx-stats {
        grid-template-columns: 1fr
    }

    .apx-stat {
        min-height: 115px
    }

    .apx-live-pill {
        white-space: normal
    }

    .apx-role-actions .apx-secondary {
        display: none
    }
}



                </a>

                <div class="apx-role-topbar-title">
                    <strong>    لوحة التحكم  </strong>
                </div>

                <div class="apx-role-actions">

                    <button
                        class="apx-icon-button"
                        type="button"
                        data-apx-theme-open
                        aria-label="تغيير المظهر">

                        <svg><use href="#apx-palette"/></svg>

                    </button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            class="apx-icon-button"
                            type="submit"
                            aria-label="تسجيل الخروج">

                            <svg><use href="#apx-logout"/></svg>

                        </button>

                    </form>

                </div>

            </header>

            <main id="role-content" class="apx-role-content">

                <!-- Heading -->

                <section class="owner-heading">

                    <div>
                        <h1>صاحب النادي</h1>
                        <p>مرحباً، {{ $live['user']['name'] }}</p>
                    </div>

                    <a class="owner-add-button" href="{{ route('owner.gyms.create') }}">
                        <svg><use href="#apx-plus"/></svg>
                        إضافة نادي
                    </a>

                </section>

                <!-- Statistics -->

                <section class="owner-overview" aria-label="إحصاءات النوادي">

                    <article class="owner-glass owner-total-card">

                        <div class="owner-total-head">

                            <h2>إجمالي النوادي</h2>

                            <span class="owner-icon">
                                <svg><use href="#apx-building"/></svg>
                            </span>

                        </div>

                        <div class="owner-total-number">
                            {{ $gyms->count() }}
                        </div>

                        <div class="owner-total-footer">

                            <div>
                                <span>معتمدة</span>
                                <strong>
                                    {{ $gyms->where('status', 'approved')->count() }}
                                </strong>
                            </div>

                            <div>
                                <span>مرفوضة</span>
                                <strong>
                                    {{ $gyms->where('status', 'rejected')->count() }}
                                </strong>
                            </div>

                        </div>

                    </article>

                    <article class="owner-glass owner-metrics">

                        <div class="owner-metric">

                            <span class="owner-icon">
                                <svg><use href="#apx-clock"/></svg>
                            </span>

                            <div class="owner-metric-info">
                                <h3>قيد المراجعة</h3>
                            </div>

                            <strong class="owner-metric-value">
                                {{ $gyms->where('status', 'pending')->count() }}
                            </strong>

                        </div>

                        <div class="owner-metric">

                            <span class="owner-icon">
                                <svg><use href="#apx-star"/></svg>
                            </span>

                            <div class="owner-metric-info">

                                <h3>التقييمات</h3>

                                <p>
                                    متوسط التقييم
                                    {{ $live['ownerStats']['average_rating'] ?? 0 }}
                                    من 5
                                </p>

                            </div>

                            <strong class="owner-metric-value">
                                {{ $live['ownerStats']['reviews'] ?? 0 }}
                            </strong>

                        </div>

                        <div class="owner-metric">

                            <span class="owner-icon">
                                <svg><use href="#apx-heart"/></svg>
                            </span>

                            <div class="owner-metric-info">
                                <h3>مرات الحفظ</h3>
                            </div>

                            <strong class="owner-metric-value">
                                {{ $live['ownerStats']['favorites'] ?? 0 }}
                            </strong>

                        </div>

                    </article>

                </section>

                <!-- My Gyms -->

                <section id="gyms">

                    <header class="owner-section-head">

                        <h2>قائمة النوادي </h2>

                        <a href="{{ route('owner.gyms.index') }}">
                            عرض جميع النوادي
                        </a>

                    </header>

                    @if($gyms->isEmpty())

                        <div class="owner-glass owner-empty">

                            <h3>لا توجد نوادي</h3>

                            <p>لم تقم بإضافة أي نادي بعد.</p>

                            <a class="owner-add-button" href="{{ route('owner.gyms.create') }}">
                                إضافة نادي
                            </a>

                        </div>

                    @else

                        <div class="owner-gyms-grid">

                            @foreach($gyms as $gym)

                                @php
                                    $extra = $live['ownerExtras'][$gym['id']] ?? [];

                                    $completion = max(
                                        0,
                                        min(100, (float) ($gym['complete'] ?? 0))
                                    );
                                @endphp

                                <article class="owner-glass owner-gym" id="gym-{{ $gym['id'] }}">

                                    <div class="owner-gym-header">

                                        <span class="owner-gym-avatar">
                                            <svg><use href="#apx-dumbbell"/></svg>
                                        </span>

                                        <div class="owner-gym-name">

                                            <h3>{{ $gym['name'] }}</h3>

                                            <p>
                                                {{ $extra['city'] ?? '' }}

                                                {{ filled($gym['area'] ?? null) ? ' · '.$gym['area'] : '' }}
                                            </p>

                                        </div>

                                        <span class="apx-status-badge {{ $gym['status'] }}">

                                            {{ $statusLabels[$gym['status']] ?? $gym['status'] }}

                                        </span>

                                    </div>

                                    <!-- Completion -->

                                    <div class="owner-progress">

                                        <div class="owner-progress-head">

                                            <span>اكتمال بيانات النادي</span>

                                            <strong>{{ $completion }}%</strong>

                                        </div>

                                        <div class="owner-progress-track">

                                            <i @style(['width: '.$completion.'%'])></i>

                                        </div>

                                    </div>

                                    <!-- Information -->

                                    <div class="owner-gym-details">

                                        <div class="owner-detail">

                                            <span>العنوان</span>

                                            <strong>
                                                {{ ($extra['address'] ?? '') ?: 'غير مضاف' }}
                                            </strong>

                                        </div>

                                        <div class="owner-detail">

                                            <span>الهاتف</span>

                                            <strong dir="ltr">
                                                {{ ($gym['phone'] ?? '') ?: '—' }}
                                            </strong>

                                        </div>

                                    </div>

                                    <div class="owner-gym-numbers">

                                        <div class="owner-gym-number">

                                            <strong>
                                                {{ count($extra['memberships'] ?? []) }}
                                            </strong>

                                            <span>الاشتراكات</span>

                                        </div>

                                        <div class="owner-gym-number">

                                            <strong>
                                                {{ count($extra['hours'] ?? []) }}
                                            </strong>

                                            <span>ساعات العمل</span>

                                        </div>

                                    </div>

                                    @if(!empty($extra['activities']) || !empty($extra['facilities']))

                                        <div class="apx-chip-list">

                                            @foreach(array_slice(array_merge($extra['activities'] ?? [], $extra['facilities'] ?? []), 0, 6) as $item)

                                                <span class="apx-chip">
                                                    {{ $item }}
                                                </span>

                                            @endforeach

                                        </div>

                                    @endif

                                    <a
                                        class="owner-edit-button"
                                        href="{{ route('owner.gyms.edit', $gym['id']) }}">

                                        <svg><use href="#apx-edit"/></svg>

                                        تعديل بيانات النادي

                                    </a>

                                </article>

                            @endforeach

                        </div>

                    @endif

                </section>

             </main>

            @include('optifit_apex.partials.footer')

        </div>

    </div>

    <!-- Mobile Navigation -->

    <nav class="owner-mobile-nav" aria-label="التنقل على الهاتف">

        <a class="is-active" href="{{ route('dashboard') }}" aria-current="page">
            <svg><use href="#apx-home"/></svg>
            لوحة التحكم
        </a>

        <a href="{{ route('owner.gyms.index') }}">
            <svg><use href="#apx-building"/></svg>
            النوادي
        </a>

        <a href="{{ route('owner.gyms.create') }}">
            <svg><use href="#apx-plus"/></svg>
            إضافة نادي
        </a>

        <a href="{{ route('owner.profile.edit') }}">
            <svg><use href="#apx-user"/></svg>
            حسابي
        </a>

    </nav>

    @include('optifit_apex.partials.theme-studio')

    <script defer src="{{ asset('optifit-apex-assets/js/apex-shared.js') }}"></script>

</body>
</html>