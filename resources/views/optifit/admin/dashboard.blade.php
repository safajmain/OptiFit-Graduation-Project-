
@php
    $gyms = collect($live['gyms']);
    $users = collect($live['users']);

    $statusLabels = [
        'pending' => 'قيد المراجعة',
        'approved' => 'معتمد',
        'rejected' => 'مرفوض'
    ];

    $roleLabels = [
        'user' => 'مستخدم',
        'gym_owner' => 'صاحب النادي',
        'admin' => 'مدير'
    ];

    $adminInitial = mb_strtoupper(mb_substr(trim($live['user']['name']), 0, 1));
@endphp

<!DOCTYPE html>
<html lang="ar" dir="rtl" data-apx-theme="volt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#C6FF45">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <script src="{{ asset('optifit-apex-assets/js/apex-theme.js') }}"></script>

    <title>لوحة الإدارة | OptiFi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link href="{{ asset('optifit-apex-assets/css/apex-shared.css') }}?v={{ substr(md5_file(public_path('optifit-apex-assets/css/apex-shared.css')), 0, 12) }}" rel="stylesheet">
    <link href="{{ asset('optifit-apex-assets/css/apex-role-dashboard.css') }}?v={{ substr(md5_file(public_path('optifit-apex-assets/css/apex-role-dashboard.css')), 0, 12) }}" rel="stylesheet">
</head>

<style>
    /* Admin Statistics - Same Gym Owner Design */

    .admin-page .owner-overview {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 20px;
        margin-bottom: 36px;
    }

    .admin-page .owner-glass {
        background: linear-gradient(
            135deg,
            color-mix(in srgb, var(--apx-raised) 75%, transparent),
            color-mix(in srgb, var(--apx-surface) 65%, transparent)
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

    .admin-page .owner-total-card {
        position: relative;
        overflow: hidden;
        padding: 26px;
        min-height: 245px;
        display: flex;
        flex-direction: column;
        background:
            radial-gradient(
                ellipse at top left,
                color-mix(in srgb, var(--apx-a) 17%, transparent),
                transparent 75%
            ),
            var(--apx-surface);
    }

    .admin-page .owner-total-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .admin-page .owner-total-head h2 {
        font-size: 16px;
        font-weight: 500;
        margin: 0;
    }

    .admin-page .owner-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: color-mix(in srgb, var(--apx-a) 9%, transparent);
        color: var(--apx-a);
    }

    .admin-page .owner-icon svg {
        width: 21px;
        height: 21px;
    }

    .admin-page .owner-total-number {
        font-size: 64px;
        font-weight: 700;
        line-height: 1.2;
        margin: 14px 0;
    }

    .admin-page .owner-total-footer {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid var(--apx-border);
    }

    .admin-page .owner-total-footer div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .admin-page .owner-total-footer span {
        color: var(--apx-muted);
        font-size: 14px;
    }

    .admin-page .owner-total-footer strong {
        font-size: 21px;
        font-weight: 700;
    }

    .admin-page .owner-metrics {
        padding: 10px 24px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .admin-page .owner-metric {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 0;
    }

    .admin-page .owner-metric + .owner-metric {
        border-top: 1px solid var(--apx-border);
    }

    .admin-page .owner-metric-info {
        flex: 1;
        min-width: 0;
    }

    .admin-page .owner-metric-info h3 {
        font-size: 15px;
        font-weight: 500;
        margin: 0;
    }

    .admin-page .owner-metric-value {
        font-size: 28px;
        font-weight: 700;
    }

    
@media (max-width: 780px) {
    .admin-page .owner-overview {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .admin-page .owner-total-card {
        min-height: 210px;
    }

    .admin-page .owner-metrics {
        padding: 6px 18px;
    }
}
* تقليل الفراغ أعلى محتوى الإدارة */
.admin-page .apx-role-content {
    padding-top: 12px;
}


.admin-page .owner-total-footer {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    gap: 45px;
}

.admin-page .owner-total-footer div {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 12px;
    width: auto;
}


.admin-page .owner-total-footer {
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

/* تقليل المسافة بين عناصر الإحصائيات الجانبية */
.admin-page .owner-metric {
    gap: 10px;
}


.admin-page .owner-total-footer div {
    justify-content: flex-start;
    gap: 12px;
    width: auto;
}

/* تقليل الفراغ أعلى محتوى الإدارة */
.admin-page .apx-role-content {
    padding-top: 28px;
}
    }
</style>

<body class="apx-role-page admin-page">
    @include('optifit_apex.partials.icons')

    <a class="apx-skip" href="#role-content">
        انتقل إلى محتوى الإدارة
    </a>

    <div class="apx-role-layout">

        <!-- Sidebar -->
        <aside class="apx-role-sidebar">

            <a class="apx-brand" href="{{ route('dashboard') }}">

                <span class="apx-brand-mark">
                    <svg>
                        <use href="#apx-shield" />
                    </svg>
                </span>

                <span>
                    OPTI<span>FIT</span>
                    <small>ADMIN</small>
                </span>

            </a>

            <nav class="apx-role-nav" aria-label="تنقل الإدارة">

                <a class="is-active" href="#overview" aria-current="page">
                    <svg>
                        <use href="#apx-home" />
                    </svg>
                    نظرة عامة
                </a>

                <a href="{{ route('admin.gyms.index') }}">
                    <svg>
                        <use href="#apx-clock" />
                    </svg>
                    مراجعة النوادي
                </a>

                <a href="#users">
                    <svg>
                        <use href="#apx-users" />
                    </svg>
                    المستخدمون
                </a>

            </nav>

            <div class="apx-role-sidebar-footer">

                <div class="apx-role-profile">

                    <span class="apx-role-avatar">
                        {{ $adminInitial }}
                    </span>

                    <div>
                        <strong>{{ $live['user']['name'] }}</strong>
                        <small>{{ $live['user']['email'] }}</small>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button class="apx-secondary apx-role-logout" type="submit">
                        <svg>
                            <use href="#apx-logout" />
                        </svg>
                        تسجيل الخروج
                    </button>
                </form>

            </div>

        </aside>

        <!-- Main Content -->
        <div class="apx-role-main">

            <!-- Topbar -->
            <header class="apx-role-topbar">

                <a class="apx-brand apx-mobile-brand" href="{{ route('dashboard') }}">

                    <span class="apx-brand-mark">
                        <svg>
                            <use href="#apx-shield" />
                        </svg>
                    </span>

                    <span>OPTI<span>FIT</span></span>

                </a>

                <div class="apx-role-topbar-title">
                    <strong>مركز الإدارة</strong>
                </div>

                <div class="apx-role-actions">

                    <button class="apx-secondary" type="button" data-apx-theme-open>
                        <svg>
                            <use href="#apx-palette" />
                        </svg>
                        المظهر
                    </button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="apx-icon-button" type="submit" aria-label="تسجيل الخروج">
                            <svg>
                                <use href="#apx-logout" />
                            </svg>
                        </button>
                    </form>

                </div>

            </header>

            <main id="role-content" class="apx-role-content">

                <!-- Overview -->
                <section id="overview" class="apx-role-hero">

                    <div>
                        <span class="apx-eyebrow">ADMIN CONTROL</span>
                        <h1>رؤيتك لإدارة <span class="admin-title-ending">أفضل..</span></h1>
                    </div>

                    <a class="apx-secondary" href="{{ route('admin.gyms.index') }}">
                        <svg>
                            <use href="#apx-shield" />
                        </svg>
                        مراجعة الطلبات
                    </a>

                </section>

                <!-- Statistics: Same as Gym Owner -->
 
<!-- Statistics: Same Gym Owner Design -->

<section class="owner-overview" aria-label="إحصاءات المنصة">

    <!-- Total Users -->

    <article class="owner-glass owner-total-card">

        <div class="owner-total-head">

            <h2>إجمالي المستخدمين</h2>

            <span class="owner-icon">
                <svg><use href="#apx-users"/></svg>
            </span>

        </div>

        <div class="owner-total-number">
            {{ $users->count() }}
        </div>

        <div class="owner-total-footer">

            <div>
                <span>أصحاب النوادي</span>
                <strong>
                    {{ $users->where('role', 'gym_owner')->count() }}
                </strong>
            </div>

            <div>
                <span>المستخدمون</span>
                <strong>
                    {{ $users->where('role', 'user')->count() }}
                </strong>
            </div>

        </div>

    </article>

    <!-- Other Statistics -->

    <article class="owner-glass owner-metrics">

        <div class="owner-metric">

            <span class="owner-icon">
                <svg><use href="#apx-building"/></svg>
            </span>

            <div class="owner-metric-info">
                <h3>إجمالي النوادي</h3>
            </div>

            <strong class="owner-metric-value">
                {{ $gyms->count() }}
            </strong>

        </div>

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
                <h3>إجمالي التقييمات</h3>
            </div>

            <strong class="owner-metric-value">
                {{ $live['adminStats']['reviews'] ?? 0 }}
            </strong>

        </div>

    </article>

</section>

                <!-- Gym Requests -->
                <section id="review" class="apx-panel">

                    <header class="apx-panel-head">

                        <div>
                            <h2>طلبات النوادي</h2>
                        </div>

                        <span class="apx-live-pill">
                            {{ $gyms->where('status', 'pending')->count() }} بانتظار المراجعة
                        </span>

                    </header>

                    <div class="apx-table-wrap">

                        <table class="apx-table admin-gym-requests-table">

                            <thead>
                                <tr>
                                    <th>النادي</th>
                                    <th>المالك</th>
                                    <th>الموقع</th>
                                    <th>اكتمال البيانات</th>
                                    <th>الحالة</th>
                                    <th>الإجراء</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($gyms as $gym)

                                    <tr>

                                        <td>
                                            <strong>{{ $gym['name'] }}</strong>
                                            <small>#{{ $gym['id'] }}</small>
                                        </td>

                                        <td>{{ $gym['owner'] }}</td>

                                        <td>{{ $gym['area'] ?: '—' }}</td>

                                        <td>{{ $gym['complete'] }}%</td>

                                        <td>
                                            <span class="apx-status-badge {{ $gym['status'] }}">
                                                {{ $statusLabels[$gym['status']] ?? $gym['status'] }}
                                            </span>
                                        </td>

                                        <td>
                                            <a class="apx-secondary" href="{{ route('admin.gyms.show', $gym['id']) }}">
                                                مراجعة
                                            </a>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6">
                                            <div class="apx-empty-state">
                                                لا توجد نوادي مسجلة.
                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Users -->
                <section id="users" class="apx-panel">

                    <header class="apx-panel-head">

                        <div>
                            <h2>المستخدمون</h2>
                            <p>الحسابات والأدوار المرتبطة بها.</p>
                        </div>

                        <span class="apx-live-pill">
                            {{ $users->count() }} حساب
                        </span>

                    </header>

                    <div class="apx-table-wrap">

                        <table class="apx-table">

                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الدور</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($users as $account)

                                    <tr>

                                        <td>
                                            <strong>{{ $account['name'] }}</strong>
                                        </td>

                                        <td dir="ltr">
                                            {{ $account['email'] }}
                                        </td>

                                        <td>
                                            {{ $roleLabels[$account['role']] ?? $account['role'] }}
                                        </td>

                                        <td>
                                            <span class="apx-status-badge approved">
                                                نشط
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="4">
                                            <div class="apx-empty-state">
                                                لا توجد حسابات متاحة للعرض.
                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </section>

                        </main>

            @include('optifit_apex.partials.footer')

        </div>

    </div>

    @include('optifit_apex.partials.theme-studio')

    @include('optifit_apex.partials.mobile-bottom-nav')

    <script defer src="{{ asset('optifit-apex-assets/js/apex-shared.js') }}"></script>

</body>
</html>
