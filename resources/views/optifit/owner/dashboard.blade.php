@php
$gyms = collect($live['gyms']);
$statusLabels = ['pending'=>'قيد المراجعة','approved'=>'معتمد','rejected'=>'مرفوض'];
$ownerInitial = mb_strtoupper(mb_substr(trim($live['user']['name']), 0, 1));
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-apx-theme="volt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0d120f">
    <script src="{{ asset('optifit-apex-assets/js/apex-theme.js') }}"></script>
    <title>لوحة صاحب النادي | OptiFit APEX</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('optifit-apex-assets/css/apex-shared.css') }}" rel="stylesheet">
    <link href="{{ asset('optifit-apex-assets/css/apex-role-dashboard.css') }}" rel="stylesheet">
</head>

<body class="apx-role-page">@include('optifit_apex.partials.icons')<a class="apx-skip" href="#role-content">انتقل إلى محتوى اللوحة</a>
    <div class="apx-role-layout">
        <aside class="apx-role-sidebar"><a class="apx-brand" href="{{ route('dashboard') }}"><span class="apx-brand-mark"><svg>
                        <use href="#apx-dumbbell" />
                    </svg></span><span>OPTI<span>FIT</span> <small>OWNER</small></span></a>

            <nav class="apx-role-nav" aria-label="تنقل صاحب النادي">
                <a class="is-active" href="#overview" aria-current="page">
                    <svg>
                        <use href="#apx-home" />
                    </svg>
                    نظرة عامة
                </a>

                <a href="{{ route('owner.gyms.index') }}">
                    <svg>
                        <use href="#apx-building" />
                    </svg>
                    إدارة النوادي
                </a>

                <a href="{{ route('owner.gyms.create') }}">
                    <svg>
                        <use href="#apx-plus" />
                    </svg>
                    إضافة نادٍ
                </a>

                <a href="{{ route('owner.profile.edit') }}">
                    <svg>
                        <use href="#apx-user" />
                    </svg>
                    ملفي الشخصي
                </a>
            </nav>
            <div class="apx-role-sidebar-footer">
                <div class="apx-role-profile"><span class="apx-role-avatar">{{ $ownerInitial }}</span>
                    <div><strong>{{ $live['user']['name'] }}</strong><small>{{ $live['user']['email'] }}</small></div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="apx-secondary apx-role-logout" type="submit"><svg>
                            <use href="#apx-logout" />
                        </svg>تسجيل الخروج</button></form>
            </div>
        </aside>
        <div class="apx-role-main">
            <header class="apx-role-topbar"><a class="apx-brand apx-mobile-brand" href="{{ route('dashboard') }}"><span class="apx-brand-mark"><svg>
                            <use href="#apx-dumbbell" />
                        </svg></span><span>OPTI<span>FIT</span></span></a>
                <div class="apx-role-topbar-title"><small>مساحة صاحب النادي</small><strong>إدارة البيانات المسجلة</strong></div>
                <div class="apx-role-actions"><button class="apx-secondary" type="button" data-apx-theme-open><svg>
                            <use href="#apx-palette" />
                        </svg>المظهر</button>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="apx-icon-button" type="submit" aria-label="تسجيل الخروج"><svg>
                                <use href="#apx-logout" />
                            </svg></button></form>
                </div>
            </header>
            <main id="role-content" class="apx-role-content">
                <section id="overview" class="apx-role-hero">
                    <div><span class="apx-eyebrow">OWNER COMMAND CENTER</span>
                        <h1>ناديك. بيانات حقيقية.</h1>
                        <p>هذه اللوحة تقرأ نوادي حسابك وحالة اعتمادها ومعلوماتها المرتبطة مباشرة من Laravel وMySQL.</p>
                    </div><a class="apx-secondary" href="{{ route('owner.gyms.create') }}"><svg>
                            <use href="#apx-plus" />
                        </svg>إضافة نادٍ</a>
                </section>
                <section class="apx-stats" aria-label="إحصاءات النوادي">
                    <article class="apx-stat">
                        <div class="apx-stat-head">إجمالي النوادي<span><svg>
                                    <use href="#apx-building" />
                                </svg></span></div>
                        <div class="apx-stat-value">{{ $gyms->count() }}</div>
                        <div class="apx-stat-hint">نوادٍ مرتبطة بحسابك</div>
                    </article>
                    <article class="apx-stat">
                        <div class="apx-stat-head">قيد المراجعة<span><svg>
                                    <use href="#apx-clock" />
                                </svg></span></div>
                        <div class="apx-stat-value">{{ $gyms->where('status','pending')->count() }}</div>
                        <div class="apx-stat-hint">بانتظار مراجعة الإدارة</div>
                    </article>
                    <article class="apx-stat">
                        <div class="apx-stat-head">التقييمات<span><svg>
                                    <use href="#apx-star" />
                                </svg></span></div>
                        <div class="apx-stat-value">{{ $live['ownerStats']['reviews'] ?? 0 }}</div>
                        <div class="apx-stat-hint">متوسط {{ $live['ownerStats']['average_rating'] ?? 0 }} من 5</div>
                    </article>
                    <article class="apx-stat">
                        <div class="apx-stat-head">مرات الحفظ<span><svg>
                                    <use href="#apx-heart" />
                                </svg></span></div>
                        <div class="apx-stat-value">{{ $live['ownerStats']['favorites'] ?? 0 }}</div>
                        <div class="apx-stat-hint">من المستخدمين الحقيقيين</div>
                    </article>
                </section>
                <section id="gyms" class="apx-panel">
                    <header class="apx-panel-head">
                        <div>
                            <h2>نواديّ</h2>
                            <p>المعلومات الفعلية المحفوظة لهذا الحساب.</p>
                        </div><span class="apx-count">{{ $gyms->count() }} نادي</span>
                    </header>
                    @if($gyms->isEmpty())<div class="apx-empty-state"><svg>
                            <use href="#apx-building" />
                        </svg><strong>لا توجد نوادٍ مرتبطة بهذا الحساب.</strong></div>@else<div class="apx-gym-grid">@foreach($gyms as $gym) @php($extra = $live['ownerExtras'][$gym['id']] ?? [])
                        <article class="apx-gym-card" id="gym-{{ $gym['id'] }}">
                            <div class="apx-gym-card-top">
                                <div>
                                    <h3>{{ $gym['name'] }}</h3>
                                    <p>{{ $extra['city'] ?? '' }}{{ filled($gym['area']) ? ' · '.$gym['area'] : '' }}</p>
                                </div><span class="apx-status-badge {{ $gym['status'] }}">{{ $statusLabels[$gym['status']] ?? $gym['status'] }}</span>
                            </div>
                            <div class="apx-completion"><span><i style="width:{{ $gym['complete'] }}%"></i></span><small>{{ $gym['complete'] }}% مكتمل</small></div>
                            <div class="apx-detail-list">
                                <div class="apx-detail-row"><span>العنوان</span><strong>{{ $extra['address'] ?: 'غير مضاف' }}</strong></div>
                                <div class="apx-detail-row"><span>الهاتف</span><strong dir="ltr">{{ $gym['phone'] ?: '—' }}</strong></div>
                                <div class="apx-detail-row"><span>الاشتراكات</span><strong>{{ count($extra['memberships'] ?? []) }}</strong></div>
                                <div class="apx-detail-row"><span>ساعات العمل</span><strong>{{ count($extra['hours'] ?? []) }}</strong></div>
                            </div>
                            @if(!empty($extra['activities']) || !empty($extra['facilities']))<div class="apx-chip-list">@foreach(array_slice(array_merge($extra['activities'] ?? [], $extra['facilities'] ?? []),0,6) as $item)<span class="apx-chip">{{ $item }}</span>@endforeach</div>@endif<a class="apx-secondary" href="{{ route('owner.gyms.edit', $gym['id']) }}"><svg>
                                    <use href="#apx-edit" />
                                </svg>إدارة كل البيانات</a>
                        </article>@endforeach
                    </div>@endif
                </section>
                <section id="details" class="apx-note"><strong>إدارة متكاملة:</strong> الإضافة والتعديل والمرافق والأنشطة والاشتراكات والساعات والصور مرتبطة مباشرة بقاعدة MySQL وتتحقق من ملكية النادي على الخادم.</section>
            </main>
        </div>
    </div>@include('optifit_apex.partials.theme-studio')<script defer src="{{ asset('optifit-apex-assets/js/apex-shared.js') }}"></script>
</body>

</html>