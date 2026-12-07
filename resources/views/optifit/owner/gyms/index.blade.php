@extends('layouts.optifit-apex')

@section('title', 'إدارة النوادي | OptiFit')
@section('eyebrow', '')
@section('page-heading', 'إدارة النوادي')

@section('actions')

    <a class="apx-primary" href="{{ route('owner.gyms.create') }}">
        <svg>
            <use href="#apx-plus"/>
        </svg>
        إضافة نادي
    </a>

@endsection

@section('content')

    <section class="apx-page-hero">
        <div>
            <h1>قائمة النوادي</h1>
        </div>
    </section>

    <div class="apx-stat-strip">

        <article class="apx-mini-stat">
            <strong>{{ $gyms->count() }}</strong>
            <span>إجمالي النوادي</span>
        </article>

        <article class="apx-mini-stat">
            <strong>{{ $gyms->where('verification_status', 'pending')->count() }}</strong>
            <span>قيد المراجعة</span>
        </article>

        <article class="apx-mini-stat">
            <strong>{{ $gyms->sum('reviews_count') }}</strong>
            <span>إجمالي التقييمات</span>
        </article>

        <article class="apx-mini-stat">
            <strong>{{ $gyms->sum('favorited_by_users_count') }}</strong>
            <span>مرات الحفظ</span>
        </article>

    </div>

    @if($gyms->isEmpty())

        <section class="apx-panel apx-empty">

            <svg>
                <use href="#apx-building"/>
            </svg>

            <h2>لا توجد نوادي</h2>

            <p>لم تقم بإضافة أي نادي بعد.</p>

            <a class="apx-primary" href="{{ route('owner.gyms.create') }}">
                إضافة نادي
            </a>

        </section>

    @else

        <div class="apx-cards">

            @foreach($gyms as $gym)

                <article class="apx-gym-tile">

                    <div class="apx-tile-media">

                        @if($gym->images->first())

                            <img
                                src="{{ asset('storage/'.$gym->images->first()->image_path) }}"
                                alt="صورة {{ $gym->gym_name }}"
                                width="640"
                                height="360"
                                loading="lazy">

                        @else

                            <div class="apx-tile-placeholder">
                                <svg>
                                    <use href="#apx-dumbbell"/>
                                </svg>
                            </div>

                        @endif

                    </div>

                    <div class="apx-tile-body">

                        <div class="apx-tile-meta">

                            <span>
                                {{ $gym->city }}
                                {{ $gym->area ? ' · '.$gym->area : '' }}
                            </span>

                            <span class="apx-status-chip {{ $gym->verification_status }}">

                                {{ [
                                    'pending' => 'قيد المراجعة',
                                    'approved' => 'معتمد',
                                    'rejected' => 'مرفوض'
                                ][$gym->verification_status] ?? $gym->verification_status }}

                            </span>

                        </div>

                        <h2>{{ $gym->gym_name }}</h2>

                        <p>
                            {{ \Illuminate\Support\Str::limit($gym->description ?: 'لا يوجد وصف للنادي.', 120) }}
                        </p>

                        <div class="apx-tile-footer">

                            <span>
                                {{ $gym->reviews_count }} تقييم
                                ·
                                {{ $gym->favorited_by_users_count }} حفظ
                            </span>

                            <a class="apx-primary"
                                href="{{ route('owner.gyms.edit', $gym) }}">

                                <svg>
                                    <use href="#apx-edit"/>
                                </svg>

                                تعديل النادي

                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    @endif

@endsection