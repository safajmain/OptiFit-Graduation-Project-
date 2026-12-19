
@extends('layouts.optifit-apex')

@section('title', 'مراجعة '.$gym->gym_name.' | OptiFit  ')
 @section('page-heading', $gym->gym_name)

@section('actions')
<a class="apx-secondary" href="{{ route('admin.gyms.index') }}">
    قائمة الطلبات
</a>
@endsection

@section('content')

@php
    $documentLabels = [
        'profession_license' => 'رخصة المهن',
        'establishment_certificate' => 'شهادة تسجيل المنشأة',
        'commercial_registration' => 'السجل التجاري',
    ];

    $documentStatuses = [
        'pending' => 'قيد المراجعة',
        'approved' => 'تمت الموافقة',
        'rejected' => 'مرفوضة',
    ];

    $documentsByType = $gym->verificationDocuments->keyBy('document_type');

    $allDocumentsApproved = collect(array_keys($documentLabels))
        ->every(function ($type) use ($documentsByType) {
            return $documentsByType->get($type)?->verification_status === 'approved';
        });

    $gymStatusLabels = [
        'pending' => 'قيد المراجعة',
        'approved' => 'معتمد',
        'rejected' => 'مرفوض',
    ];
@endphp

<style>
/* =========================================
   OPTIFIT  - ADMIN GYM REVIEW
========================================= */

.admin-review {
    --review-accent: var(--apx-a);

    display: flex;
    flex-direction: column;
    gap: 22px;
    padding-bottom: 35px;
    color: var(--apx-text);
    text-align: right;
}

.admin-review,
.admin-review * {
    box-sizing: border-box;
}

/* Shared SVG icons */

.admin-review svg {
    display: block;
    width: 22px;
    height: 22px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
    flex-shrink: 0;
}

/* Header */

.admin-review-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    padding: 27px 29px;
    overflow: hidden;
    border: 1px solid var(--apx-border);
    border-radius: 21px;
    background:
        radial-gradient(
            circle at 95% 0%,
            color-mix(in srgb, var(--review-accent) 15%, transparent),
            transparent 48%
        ),
        var(--apx-surface);
}

.admin-review-hero::after {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 4px;
    height: 100%;
    border-radius: 5px;
    background: var(--review-accent);
    opacity: .8;
}

.admin-review-hero-content {
    min-width: 0;
}

.admin-review-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--review-accent);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.admin-review-eyebrow svg {
    width: 16px;
    height: 16px;
}

.admin-review-hero h1 {
    margin: 10px 0 0;
    font-size: clamp(23px, 3vw, 31px);
    font-weight: 800;
    line-height: 1.5;
}

.admin-review-hero p {
    margin: 7px 0 0;
    color: var(--apx-muted);
    font-size: 13px;
    line-height: 1.8;
}

.admin-review-hero-side {
    display: flex;
    align-items: center;
    gap: 11px;
    flex-wrap: wrap;
}

.admin-review-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
}

.admin-review-back svg {
    width: 17px;
    height: 17px;
}

/* Statistics */

.admin-review-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 15px;
}

.admin-review-stat {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
    padding: 20px;
    overflow: hidden;
    border: 1px solid var(--apx-border);
    border-radius: 17px;
    background: var(--apx-surface);
    transition: transform .2s ease, border-color .2s ease;
}

.admin-review-stat:hover {
    transform: translateY(-3px);
    border-color: color-mix(in srgb, var(--review-accent) 45%, var(--apx-border));
}

.admin-review-stat-icon {
    position: relative;
    display: grid;
    place-items: center;
    width: 49px;
    height: 49px;
    flex-shrink: 0;
    border: 1px solid color-mix(in srgb, var(--review-accent) 25%, transparent);
    border-radius: 15px;
    color: var(--review-accent);
    background:
        linear-gradient(
            145deg,
            color-mix(in srgb, var(--review-accent) 17%, transparent),
            color-mix(in srgb, var(--review-accent) 5%, transparent)
        );
    box-shadow: inset 0 1px 0 color-mix(in srgb, white 8%, transparent);
}

.admin-review-stat-icon svg {
    width: 24px;
    height: 24px;
    stroke-width: 1.65;
}

.admin-review-stat-content {
    min-width: 0;
}

.admin-review-stat strong {
    display: block;
    font-size: 26px;
    line-height: 1.2;
    font-weight: 850;
    font-variant-numeric: tabular-nums;
}

.admin-review-stat-label {
    display: block;
    margin-top: 6px;
    color: var(--apx-muted);
    font-size: 12px;
    font-weight: 600;
}

/* Main grid */

.admin-review-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(280px, .8fr);
    gap: 20px;
    align-items: start;
}

.admin-review-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--apx-border);
    border-radius: 19px;
    background: var(--apx-surface);
}

.admin-review-card-head {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 20px 23px;
    border-bottom: 1px solid var(--apx-border);
    text-align: right;
}

.admin-review-section-icon {
    display: grid;
    place-items: center;
    width: 41px;
    height: 41px;
    flex-shrink: 0;
    border: 1px solid color-mix(in srgb, var(--review-accent) 24%, transparent);
    border-radius: 12px;
    color: var(--review-accent);
    background: color-mix(in srgb, var(--review-accent) 9%, transparent);
}

.admin-review-section-icon svg {
    width: 20px;
    height: 20px;
}

.admin-review-card-head h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.6;
}

.admin-review-card-head p {
    margin: 4px 0 0;
    color: var(--apx-muted);
    font-size: 12px;
    line-height: 1.7;
}

.admin-review-card-body {
    padding: 22px;
}

/* Information details */

.admin-review-details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
    margin: 0;
}

.admin-review-detail {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    min-width: 0;
    padding: 14px;
    border: 1px solid var(--apx-border);
    border-radius: 13px;
    background: color-mix(in srgb, var(--apx-raised) 42%, transparent);
    text-align: right;
}

.admin-review-detail-icon {
    display: grid;
    place-items: center;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 10px;
    color: var(--review-accent);
    background: color-mix(in srgb, var(--review-accent) 10%, transparent);
}

.admin-review-detail-icon svg {
    width: 17px;
    height: 17px;
}

.admin-review-detail-content {
    min-width: 0;
    flex: 1;
}

.admin-review-detail dt {
    margin-bottom: 6px;
    color: var(--apx-muted);
    font-size: 11px;
    font-weight: 600;
}

.admin-review-detail dd {
    margin: 0;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.admin-review-description {
    margin-top: 21px;
    padding: 18px;
    border: 1px solid var(--apx-border);
    border-radius: 13px;
    background: color-mix(in srgb, var(--apx-raised) 32%, transparent);
}

.admin-review-description h3,
.admin-review-tags h3 {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0 0 12px;
    font-size: 13px;
    font-weight: 800;
}

.admin-review-description h3 svg,
.admin-review-tags h3 svg {
    width: 19px;
    height: 19px;
    color: var(--review-accent);
}

.admin-review-description p {
    margin: 0;
    color: var(--apx-muted);
    font-size: 13px;
    line-height: 2;
    text-align: right;
    overflow-wrap: anywhere;
}

/* Activities and facilities */

.admin-review-tags {
    margin-top: 21px;
    padding-top: 19px;
    border-top: 1px solid var(--apx-border);
}

.admin-review-tags .apx-chips {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 9px;
}

.admin-review-tags .apx-chip {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 37px;
    padding: 8px 12px;
    border: 1px solid color-mix(in srgb, var(--review-accent) 20%, var(--apx-border));
    border-radius: 10px;
    background: color-mix(in srgb, var(--review-accent) 6%, var(--apx-surface));
    color: var(--apx-text);
    font-size: 12px;
    font-weight: 650;
    line-height: 1.5;
}

.admin-review-tags .apx-chip svg {
    width: 16px;
    height: 16px;
    color: var(--review-accent);
}

.admin-review-empty {
    color: var(--apx-muted);
    font-size: 12px;
    padding: 8px 0;
}

/* Decision */

.admin-review-decision-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 19px;
    padding: 15px;
    border: 1px solid color-mix(in srgb, var(--review-accent) 25%, var(--apx-border));
    border-radius: 13px;
    background: color-mix(in srgb, var(--review-accent) 7%, transparent);
    font-size: 12px;
    line-height: 1.9;
}

.admin-review-decision-note-icon {
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    border-radius: 10px;
    color: var(--review-accent);
    background: color-mix(in srgb, var(--review-accent) 12%, transparent);
}

.admin-review-decision-note-icon svg {
    width: 19px;
    height: 19px;
}

.admin-review-decision-note strong {
    display: block;
    margin-bottom: 3px;
    font-size: 13px;
    font-weight: 800;
}

.admin-review-decision-note p {
    margin: 0;
    color: var(--apx-muted);
}

.admin-review-decision-form {
    margin-top: 11px;
}

.admin-review-decision-form button {
    display: flex;
    align-items: center;
    gap: 9px;
    width: 100%;
    min-height: 47px;
    justify-content: center;
    font-size: 13px;
}

.admin-review-decision-form button svg {
    width: 17px;
    height: 17px;
}

/* Documents */

.admin-review-documents {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    padding: 20px;
}

.admin-review-document {
    display: flex;
    flex-direction: column;
    min-width: 0;
    padding: 18px;
    border: 1px solid var(--apx-border);
    border-radius: 15px;
    background: color-mix(in srgb, var(--apx-raised) 35%, transparent);
    transition: border-color .2s ease, transform .2s ease;
}

.admin-review-document:hover {
    transform: translateY(-2px);
    border-color: color-mix(in srgb, var(--review-accent) 40%, var(--apx-border));
}

.admin-review-document-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
}

.admin-review-document-icon {
    display: grid;
    place-items: center;
    width: 47px;
    height: 47px;
    border: 1px solid color-mix(in srgb, var(--review-accent) 25%, transparent);
    border-radius: 14px;
    color: var(--review-accent);
    background: color-mix(in srgb, var(--review-accent) 10%, transparent);
}

.admin-review-document-icon svg {
    width: 24px;
    height: 24px;
}

.admin-review-document h3 {
    margin: 0 0 10px;
    font-size: 13px;
    font-weight: 800;
    line-height: 1.8;
    text-align: right;
}

.admin-review-document-status {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 14px;
    color: var(--apx-muted);
    font-size: 11px;
}

.admin-review-document-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: auto;
}

.admin-review-document-actions > * {
    width: 100%;
}

.admin-review-document-actions button,
.admin-review-document-actions a {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    text-align: center;
    font-size: 12px;
}

.admin-review-document-actions button svg,
.admin-review-document-actions a svg {
    width: 16px;
    height: 16px;
}

.admin-review-document textarea {
    display: block;
    width: 100%;
    min-height: 85px;
    margin: 8px 0;
    padding: 11px;
    border: 1px solid var(--apx-border);
    border-radius: 10px;
    background: var(--apx-raised);
    color: var(--apx-text);
    font: inherit;
    font-size: 12px;
    text-align: right;
    resize: vertical;
}

.admin-review-document textarea:focus {
    outline: none;
    border-color: var(--review-accent);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--review-accent) 10%, transparent);
}

.admin-review-document label {
    display: block;
    margin-top: 8px;
    color: var(--apx-muted);
    font-size: 11px;
    text-align: right;
}

.admin-review-missing {
    margin-top: auto;
    padding: 12px;
    border: 1px dashed var(--apx-border);
    border-radius: 10px;
    color: var(--apx-muted);
    background: color-mix(in srgb, var(--apx-raised) 45%, transparent);
    font-size: 12px;
    line-height: 1.8;
    text-align: right;
}

/* Images */

.admin-review-images {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    padding: 20px;
}

.admin-review-image {
    position: relative;
    height: 190px;
    overflow: hidden;
    border: 1px solid var(--apx-border);
    border-radius: 14px;
    background: var(--apx-raised);
}

.admin-review-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .3s ease;
}

.admin-review-image:hover img {
    transform: scale(1.05);
}

/* Alerts */

.admin-review-alert {
    padding: 15px 18px;
    border: 1px solid var(--apx-border);
    border-radius: 13px;
    background: var(--apx-surface);
    font-size: 13px;
    line-height: 1.9;
    text-align: right;
}

.admin-review-alert ul {
    margin: 9px 0 0;
    padding-right: 20px;
}

/* Responsive */

@media (max-width: 1050px) {
    .admin-review-main-grid {
        grid-template-columns: 1fr;
    }

    .admin-review-documents {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 760px) {
    .admin-review {
        gap: 15px;
    }

    .admin-review-hero {
        align-items: flex-start;
        flex-direction: column;
        padding: 20px;
    }

    .admin-review-hero-side {
        width: 100%;
        justify-content: flex-start;
    }

    .admin-review-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .admin-review-stat {
        padding: 14px;
        gap: 10px;
    }

    .admin-review-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
    }

    .admin-review-stat strong {
        font-size: 22px;
    }

    .admin-review-details {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .admin-review-documents {
        grid-template-columns: 1fr;
        padding: 14px;
    }

    .admin-review-images {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 14px;
    }

    .admin-review-card-body {
        padding: 15px;
    }

    .admin-review-card-head {
        padding: 16px;
    }

    .admin-review-image {
        height: 160px;
    }
}

@media (max-width: 420px) {
    .admin-review-images {
        grid-template-columns: 1fr;
    }

    .admin-review-image {
        height: 210px;
    }
}
</style>

<div class="admin-review">

    {{-- Page Header --}}
    <section class="admin-review-hero">
        <div class="admin-review-hero-content">
            <span class="admin-review-eyebrow">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
                VERIFICATION WORKSPACE
            </span>

            <h1>مراجعة طلب النادي</h1>

            <p>
                {{ $gym->gym_name }}
                <span>·</span>
                رقم الطلب #{{ $gym->gym_id }}
            </p>
        </div>

        <div class="admin-review-hero-side">
            <span class="apx-status-chip {{ $gym->verification_status }}">
                {{ $gymStatusLabels[$gym->verification_status] ?? $gym->verification_status }}
            </span>

            <a class="apx-secondary admin-review-back"
               href="{{ route('admin.gyms.index') }}">
                <svg viewBox="0 0 24 24">
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>
                العودة للطلبات
            </a>
        </div>
    </section>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="admin-review-alert">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="admin-review-alert">
            <strong>يرجى مراجعة الأخطاء التالية:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistics --}}
    <section class="admin-review-stats">

        <article class="admin-review-stat">
            <span class="admin-review-stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M6 3v7M3 7h6M18 3v7m-3-3h6M12 14v7m-3-3h6"/>
                    <circle cx="6" cy="3" r="1"/>
                    <circle cx="18" cy="3" r="1"/>
                </svg>
            </span>
            <div class="admin-review-stat-content">
                <strong>{{ $gym->activities->count() }}</strong>
                <span class="admin-review-stat-label">الأنشطة</span>
            </div>
        </article>

        <article class="admin-review-stat">
            <span class="admin-review-stat-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M3 21h18M5 21V5l7-3 7 3v16"/>
                    <path d="M9 7h.01M15 7h.01M9 11h.01M15 11h.01M10 21v-5h4v5"/>
                </svg>
            </span>
            <div class="admin-review-stat-content">
                <strong>{{ $gym->facilities->count() }}</strong>
                <span class="admin-review-stat-label">المرافق</span>
            </div>
        </article>

        <article class="admin-review-stat">
            <span class="admin-review-stat-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="5" width="20" height="14" rx="3"/>
                    <path d="M2 10h20M7 15h4"/>
                    <path d="M17 15h.01"/>
                </svg>
            </span>
            <div class="admin-review-stat-content">
                <strong>{{ $gym->memberships->count() }}</strong>
                <span class="admin-review-stat-label">الاشتراكات</span>
            </div>
        </article>

        <article class="admin-review-stat">
            <span class="admin-review-stat-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path d="m21 15-5-5L5 21"/>
                    <path d="m14 18 3-3 4 4"/>
                </svg>
            </span>
            <div class="admin-review-stat-content">
                <strong>{{ $gym->images->count() }}</strong>
                <span class="admin-review-stat-label">الصور</span>
            </div>
        </article>

    </section>

    {{-- Gym Details + Decision --}}
    <div class="admin-review-main-grid">

        {{-- Gym Information --}}
        <section class="admin-review-card">

            <header class="admin-review-card-head">
                <span class="admin-review-section-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 21h18M5 21V5l7-3 7 3v16"/>
                        <path d="M9 8h.01M15 8h.01M9 12h.01M15 12h.01"/>
                    </svg>
                </span>
                <div>
                    <h2>معلومات النادي</h2>
                    <p>تفاصيل النادي والبيانات التي قدمها المالك</p>
                </div>
            </header>

            <div class="admin-review-card-body">

                <dl class="admin-review-details">

                    <div class="admin-review-detail">
                        <span class="admin-review-detail-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                            </svg>
                        </span>
                        <div class="admin-review-detail-content">
                            <dt>اسم المالك</dt>
                            <dd>{{ $gym->owner?->name ?: '—' }}</dd>
                        </div>
                    </div>

                    <div class="admin-review-detail">
                        <span class="admin-review-detail-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>
                        </span>
                        <div class="admin-review-detail-content">
                            <dt>البريد الإلكتروني</dt>
                            <dd dir="ltr" style="text-align:right">
                                {{ $gym->owner?->email ?: '—' }}
                            </dd>
                        </div>
                    </div>

                    <div class="admin-review-detail">
                        <span class="admin-review-detail-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                        </span>
                        <div class="admin-review-detail-content">
                            <dt>العنوان</dt>
                            <dd>
                                {{ collect([
                                    $gym->city,
                                    $gym->area,
                                    $gym->address
                                ])->filter()->join('، ') ?: '—' }}
                            </dd>
                        </div>
                    </div>

                    <div class="admin-review-detail">
                        <span class="admin-review-detail-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 3h4l2 5-3 2a16 16 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </span>
                        <div class="admin-review-detail-content">
                            <dt>رقم الهاتف</dt>
                            <dd dir="ltr" style="text-align:right">
                                {{ $gym->phone ?: '—' }}
                            </dd>
                        </div>
                    </div>

                    <div class="admin-review-detail">
                        <span class="admin-review-detail-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 11 12 3l9 8"/>
                                <path d="M5 10v10h14V10"/>
                                <path d="M9 20v-6h6v6"/>
                            </svg>
                        </span>
                        <div class="admin-review-detail-content">
                            <dt>إحداثيات الموقع</dt>
                            <dd dir="ltr" style="text-align:right">
                                {{ $gym->latitude && $gym->longitude
                                    ? $gym->latitude.', '.$gym->longitude
                                    : 'غير محدد' }}
                            </dd>
                        </div>
                    </div>

                </dl>

                {{-- Description --}}
                <div class="admin-review-description">
                    <h3>
                        <svg viewBox="0 0 24 24">
                            <path d="M4 5h16M4 10h16M4 15h10"/>
                            <path d="M4 20h16"/>
                        </svg>
                        وصف النادي
                    </h3>
                    <p>{{ $gym->description ?: 'لم تتم إضافة وصف للنادي.' }}</p>
                </div>

                {{-- Activities --}}
                <div class="admin-review-tags">
                    <h3>
                        <svg viewBox="0 0 24 24">
                            <path d="M6 3v7M3 7h6M18 3v7m-3-3h6M12 14v7m-3-3h6"/>
                        </svg>
                        الأنشطة المتوفرة
                    </h3>

                    <div class="apx-chips">
                        @forelse($gym->activities as $item)
                            <span class="apx-chip">
                                <svg viewBox="0 0 24 24">
                                    <path d="M6 3v7M3 7h6M18 3v7m-3-3h6M12 14v7m-3-3h6"/>
                                </svg>
                                {{ $item->activity_name }}
                            </span>
                        @empty
                            <span class="admin-review-empty">لا توجد أنشطة مسجلة</span>
                        @endforelse
                    </div>
                </div>

                {{-- Facilities --}}
                <div class="admin-review-tags">
                    <h3>
                        <svg viewBox="0 0 24 24">
                            <path d="M3 21h18M5 21V5l7-3 7 3v16"/>
                            <path d="M9 8h.01M15 8h.01M9 12h.01M15 12h.01"/>
                        </svg>
                        المرافق المتوفرة
                    </h3>

                    <div class="apx-chips">
                        @forelse($gym->facilities as $item)
                            <span class="apx-chip">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                    <path d="M8 8h8M8 12h8M8 16h5"/>
                                </svg>
                                {{ $item->facility_name }}
                            </span>
                        @empty
                            <span class="admin-review-empty">لا توجد مرافق مسجلة</span>
                        @endforelse
                    </div>
                </div>

            </div>
        </section>

        {{-- Admin Decision --}}
        <aside class="admin-review-card">

            <header class="admin-review-card-head">
                <span class="admin-review-section-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 12 11 14l4-4"/>
                        <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z"/>
                    </svg>
                </span>
                <div>
                    <h2>قرار الإدارة</h2>
                    <p>تحديد الحالة النهائية لطلب النادي</p>
                </div>
            </header>

            <div class="admin-review-card-body">

                @if($allDocumentsApproved)
                    <div class="admin-review-decision-note">
                        <span class="admin-review-decision-note-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="m5 12 5 5L20 7"/>
                            </svg>
                        </span>
                        <div>
                            <strong>الوثائق مكتملة</strong>
                            <p>
                                تمت الموافقة على جميع الوثائق الرسمية الثلاثة.
                                يمكنك الآن اعتماد النادي.
                            </p>
                        </div>
                    </div>
                @else
                    <div class="admin-review-decision-note">
                        <span class="admin-review-decision-note-icon">
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4M12 16h.01"/>
                            </svg>
                        </span>
                        <div>
                            <strong>الاعتماد غير متاح حاليًا</strong>
                            <p>يجب الموافقة على الوثائق الرسمية الثلاثة أولًا.</p>
                        </div>
                    </div>
                @endif

                <form class="admin-review-decision-form"
                      method="POST"
                      action="{{ route('admin.gyms.status', $gym) }}"
                      data-confirm="اعتماد هذا النادي ونشره للمستخدمين؟">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="approved">

                    <button class="apx-primary"
                            type="submit"
                            @disabled(!$allDocumentsApproved)>
                        <svg viewBox="0 0 24 24">
                            <path d="m5 12 5 5L20 7"/>
                        </svg>
                        اعتماد النادي
                    </button>
                </form>

                <form class="admin-review-decision-form"
                      method="POST"
                      action="{{ route('admin.gyms.status', $gym) }}"
                      data-confirm="رفض هذا النادي وإخفاؤه؟">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="rejected">

                    <button class="apx-danger" type="submit">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 9 6 6m0-6-6 6"/>
                        </svg>
                        رفض النادي
                    </button>
                </form>

                <form class="admin-review-decision-form"
                      method="POST"
                      action="{{ route('admin.gyms.status', $gym) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="pending">

                    <button class="apx-secondary" type="submit">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                        إعادة إلى قيد المراجعة
                    </button>
                </form>

            </div>
        </aside>

    </div>

    {{-- Official Documents --}}
    <section class="admin-review-card">

        <header class="admin-review-card-head">
            <span class="admin-review-section-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6M8 13h8M8 17h8"/>
                </svg>
            </span>
            <div>
                <h2>الوثائق الرسمية</h2>
                <p>راجع كل وثيقة بشكل منفصل قبل اعتماد النادي</p>
            </div>
        </header>

        <div class="admin-review-documents">

            @foreach($documentLabels as $type => $label)
                @php
                    $document = $documentsByType->get($type);
                @endphp

                <article class="admin-review-document">

                    <div class="admin-review-document-top">
                        <span class="admin-review-document-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <path d="M14 2v6h6M8 13h8M8 17h5"/>
                            </svg>
                        </span>
                    </div>

                    <h3>{{ $label }}</h3>

                    @if($document)

                        <div class="admin-review-document-status">
                            <span>الحالة:</span>
                            <span class="apx-status-chip {{ $document->verification_status }}">
                                {{ $documentStatuses[$document->verification_status] ?? $document->verification_status }}
                            </span>
                        </div>

                        <div class="admin-review-document-actions">

                            <a class="apx-secondary"
                               href="{{ route('admin.gyms.documents.show', [
                                    'gym' => $gym,
                                    'document' => $document->document_id
                               ]) }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                <svg viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                عرض الوثيقة
                            </a>

                            @if($document->reviewed_at)
                                <small style="color:var(--apx-muted);text-align:center;line-height:1.8">
                                    آخر مراجعة:
                                    {{ $document->reviewed_at->format('Y-m-d H:i') }}
                                </small>
                            @endif

                            @if($document->rejection_reason)
                                <div class="admin-review-missing">
                                    سبب الرفض: {{ $document->rejection_reason }}
                                </div>
                            @endif

                            <form method="POST"
                                  action="{{ route('admin.gyms.documents.status', [
                                      'gym' => $gym,
                                      'document' => $document->document_id
                                  ]) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">

                                <button class="apx-primary" type="submit">
                                    <svg viewBox="0 0 24 24">
                                        <path d="m5 12 5 5L20 7"/>
                                    </svg>
                                    الموافقة على الوثيقة
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('admin.gyms.documents.status', [
                                      'gym' => $gym,
                                      'document' => $document->document_id
                                  ]) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">

                                <label for="rejection_reason_{{ $document->document_id }}">
                                    سبب رفض الوثيقة
                                </label>

                                <textarea
                                    id="rejection_reason_{{ $document->document_id }}"
                                    name="rejection_reason"
                                    maxlength="2000"
                                    required
                                    placeholder="اكتب سبب الرفض هنا"></textarea>

                                <button class="apx-danger" type="submit">
                                    <svg viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="m9 9 6 6m0-6-6 6"/>
                                    </svg>
                                    رفض الوثيقة
                                </button>
                            </form>

                        </div>

                    @else

                        <div class="admin-review-missing">
                            لم يتم رفع هذه الوثيقة لهذا النادي حتى الآن.
                        </div>

                    @endif

                </article>
            @endforeach

        </div>
    </section>

    {{-- Gym Images --}}
    @if($gym->images->isNotEmpty())

        <section class="admin-review-card">

            <header class="admin-review-card-head">
                <span class="admin-review-section-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <path d="m21 15-5-5L5 21"/>
                    </svg>
                </span>
                <div>
                    <h2>صور النادي</h2>
                    <p>الصور التي أضافها صاحب النادي</p>
                </div>
            </header>

            <div class="admin-review-images">
                @foreach($gym->images as $image)
                    <article class="admin-review-image">
                        <img
                            src="{{ $image->url }}"
                            alt="صورة {{ $gym->gym_name }}"
                            onerror="this.onerror=null;this.src='{{ asset('assets/gym-card.webp') }}'"
                            loading="lazy">
                    </article>
                @endforeach
            </div>

        </section>

    @endif

</div>

@endsection
