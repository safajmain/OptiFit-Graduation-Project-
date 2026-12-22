
@extends('layouts.optifit-user')

@section('title', 'التذكيرات | OptiFit')
@section('eyebrow', 'USER / REMINDERS')
@section('page-heading', 'التذكيرات')

@section('content')

<section class="apx-page-hero">
    <div>
        <span class="apx-eyebrow">YOUR ROUTINE, YOUR WAY</span>
        <h1>خليك على <em>موعد مع هدفك.</em></h1>
    </div>
</section>

{{-- Push Notifications --}}
<section
    class="apx-panel optifit-notification-panel"
    id="optifit-push-settings"
    data-vapid-public-key="{{ config('webpush.vapid.public_key') }}"
    data-csrf-token="{{ csrf_token() }}"
>
    <div class="optifit-notification-content">

        <div class="optifit-notification-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>
        </div>

        <div class="optifit-notification-info">
            <div class="optifit-notification-heading">
                <h2>تنبيهات التمرين</h2>
                <span class="optifit-notification-badge" id="optifit-push-badge">
                    جارٍ التحقق
                </span>
            </div>

            <p class="optifit-notification-description">
                خلّينا نذكّرك بمواعيد تمارينك، حتى لو كنت خارج الموقع.
            </p>

            <p id="optifit-push-status" role="status" aria-live="polite">
                جارٍ التحقق من حالة الإشعارات...
            </p>
        </div>

        <div class="optifit-notification-action">
            <button
                type="button"
                class="optifit-notification-button"
                id="optifit-push-enable"
                hidden>
                تفعيل التنبيهات
            </button>

            <button
                type="button"
                class="optifit-notification-button is-secondary"
                id="optifit-push-disable"
                hidden>
                إيقاف التنبيهات
            </button>
        </div>

    </div>
</section>

{{-- Create Reminder --}}
<section class="apx-panel">
    <header class="apx-panel-head">
        <div>
            <h2>خلّينا نرتّب تمرينك</h2>
            <p>اختار الوقت اللي بناسبك، وإحنا بنساعدك تتذكّره.</p>
        </div>
    </header>

    <form
        class="apx-panel-body"
        method="POST"
        action="{{ route('reminders.store') }}"
    >
        @csrf

        <div class="apx-grid-2">

            <div class="apx-field">
                <label for="title">اسم التذكير</label>
                <input
                    id="title"
                    name="title"
                    required
                    maxlength="150"
                    placeholder="مثلاً: تمرين اليوم"
                    value="{{ old('title') }}"
                >
            </div>

            <div class="apx-field">
                <label for="reminder_time">وقت التذكير</label>
                <input
                    id="reminder_time"
                    name="reminder_time"
                    type="time"
                    required
                    value="{{ old('reminder_time') }}"
                >
            </div>

            <div class="apx-field">
                <label for="start_date">من تاريخ</label>
                <input
                    id="start_date"
                    name="start_date"
                    type="date"
                    required
                    value="{{ old('start_date', now()->toDateString()) }}"
                >
            </div>

            <div class="apx-field">
                <label for="end_date">لغاية تاريخ (اختياري)</label>
                <input
                    id="end_date"
                    name="end_date"
                    type="date"
                    value="{{ old('end_date') }}"
                >
            </div>

            <div class="apx-field">
                <label for="repeat_type">كم مرة نذكّرك؟</label>
                <select id="repeat_type" name="repeat_type">
                    <option value="once" @selected(old('repeat_type', 'once') === 'once')>
                        مرة واحدة
                    </option>
                    <option value="daily" @selected(old('repeat_type') === 'daily')>
                        كل يوم
                    </option>
                    <option value="weekly" @selected(old('repeat_type') === 'weekly')>
                        كل أسبوع
                    </option>
                </select>
            </div>

            <div class="apx-field">
                <label for="day_of_week">أي يوم بالأسبوع؟</label>
                <select id="day_of_week" name="day_of_week">
                    <option value="">اختار اليوم إذا كان التذكير أسبوعي</option>

                    @foreach([
                        'Sunday' => 'الأحد',
                        'Monday' => 'الاثنين',
                        'Tuesday' => 'الثلاثاء',
                        'Wednesday' => 'الأربعاء',
                        'Thursday' => 'الخميس',
                        'Friday' => 'الجمعة',
                        'Saturday' => 'السبت'
                    ] as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('day_of_week') === $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="apx-field apx-span-all">
                <label for="message">شو بتحب نذكّرك؟</label>
                <textarea
                    id="message"
                    name="message"
                    required
                    maxlength="2000"
                    placeholder="اكتب رسالة صغيرة تشجّعك على الالتزام..."
                >{{ old('message') }}</textarea>
            </div>

        </div>

        <div class="apx-form-actions">
            <button class="apx-primary" type="submit">
                <svg aria-hidden="true"><use href="#apx-plus"/></svg>
                حفظ التذكير
            </button>
        </div>
    </form>
</section>

{{-- Saved Reminders --}}
<section class="apx-panel">

    <header class="apx-panel-head">
        <div>
            <h2>مواعيدك الجاية</h2>
            <p>عندك {{ $reminders->count() }} تذكير محفوظ.</p>
        </div>
    </header>

    <div class="apx-panel-body">

        @forelse($reminders as $reminder)

            @php($schedule = $reminder->schedules->first())

            <article class="apx-review">

                <div class="apx-review-head">
                    <div>
                        <strong>{{ $reminder->title }}</strong>

                        <small>
                            {{ $reminder->start_date?->format('Y-m-d') }}
                            ·
                            {{ $schedule ? substr($schedule->reminder_time, 0, 5) : '—' }}
                        </small>
                    </div>

                    <span class="apx-status-chip {{ $reminder->is_active ? 'approved' : 'rejected' }}">
                        {{ $reminder->is_active ? 'نشط' : 'متوقف' }}
                    </span>
                </div>

                <p>{{ $reminder->message }}</p>

                <div class="apx-inline-actions">

                    <form
                        method="POST"
                        action="{{ route('reminders.toggle', $reminder) }}"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="apx-secondary" type="submit">
                            {{ $reminder->is_active ? 'إيقاف مؤقت' : 'إعادة التفعيل' }}
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('reminders.destroy', $reminder) }}"
                        data-confirm="متأكد إنك بدك تحذف هذا التذكير؟"
                    >
                        @csrf
                        @method('DELETE')

                        <button class="apx-danger" type="submit">
                            حذف
                        </button>
                    </form>

                </div>

            </article>

        @empty

            <div class="apx-empty">
                <svg aria-hidden="true"><use href="#apx-bell"/></svg>
                لسه ما أضفت أي تذكير. ابدأ بأول تذكير إلك!
            </div>

        @endforelse

    </div>
</section>

<style>
/* OptiFit Compact Notification Settings */

#optifit-push-settings.optifit-notification-panel {
    padding: 0;
    overflow: hidden;
    border-radius: 22px;
}

.optifit-notification-content {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 23px 26px;
    direction: rtl;
}

.optifit-notification-icon {
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: color-mix(in srgb, var(--accent, #c8ff46) 12%, transparent);
    color: var(--accent, #c8ff46);
}

.optifit-notification-icon svg {
    width: 24px;
    height: 24px;
}

.optifit-notification-info {
    flex: 1;
    min-width: 0;
}

.optifit-notification-heading {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 7px;
}

.optifit-notification-heading h2 {
    font-size: 19px;
    font-weight: 800;
    color: var(--text, #f5f5f5);
    margin: 0;
}

.optifit-notification-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 10px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    background: color-mix(in srgb, var(--accent, #c8ff46) 10%, transparent);
    color: var(--accent, #c8ff46);
    white-space: nowrap;
}

.optifit-notification-description {
    font-size: 13px;
    line-height: 1.8;
    color: var(--muted, #a1a1aa);
    margin: 0 0 5px;
}

#optifit-push-status {
    font-size: 12px;
    line-height: 1.7;
    color: var(--muted, #a1a1aa);
    margin: 0;
}

.optifit-notification-action {
    flex-shrink: 0;
}

.optifit-notification-button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 40px;
    padding: 9px 16px;
    border: 1px solid transparent;
    border-radius: 12px;
    background: var(--accent, #c8ff46);
    color: #101510;
    font: inherit;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: transform .2s, opacity .2s, background .2s;
}

.optifit-notification-button:hover:not(:disabled) {
    transform: translateY(-2px);
}

.optifit-notification-button.is-secondary {
    background: color-mix(in srgb, var(--accent, #c8ff46) 9%, transparent);
    border-color: color-mix(in srgb, var(--accent, #c8ff46) 22%, transparent);
    color: var(--text, #f5f5f5);
}

.optifit-notification-button:disabled {
    opacity: .55;
    cursor: wait;
}

.optifit-notification-button[hidden] {
    display: none !important;
}

@media (max-width: 700px) {
    .optifit-notification-content {
        flex-wrap: wrap;
        gap: 12px;
        padding: 19px 17px;
    }

    .optifit-notification-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
    }

    .optifit-notification-info {
        flex: 1 1 calc(100% - 60px);
    }

    .optifit-notification-heading h2 {
        font-size: 16px;
    }

    .optifit-notification-action {
        width: 100%;
    }

    .optifit-notification-button {
        width: 100%;
    }
}
</style>

@endsection

{{-- Web Push JavaScript --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const panel = document.getElementById('optifit-push-settings');
    if (!panel) return;

    const enableButton = document.getElementById('optifit-push-enable');
    const disableButton = document.getElementById('optifit-push-disable');
    const status = document.getElementById('optifit-push-status');
    const badge = document.getElementById('optifit-push-badge');
    const publicKey = panel.dataset.vapidPublicKey;
    const csrfToken = panel.dataset.csrfToken;
    const isAndroidApp = /OptiFitAndroid\/1/.test(navigator.userAgent);

    function showStatus(message) {
        status.textContent = message;
    }

    function setSubscribed(subscribed) {
        enableButton.hidden = subscribed;
        disableButton.hidden = !subscribed;
        badge.textContent = subscribed ? 'مفعلة' : 'غير مفعلة';
    }

    function setLoading(loading) {
        enableButton.disabled = loading;
        disableButton.disabled = loading;
    }

    function requestNativeAction(action) {
        window.location.href = 'optifit://notifications/' + action;
    }

    if (isAndroidApp) {
        setSubscribed(false);
        showStatus('جارٍ التحقق من حالة إشعارات الجهاز...');

        window.addEventListener('optifit-native-notification-status', function (event) {
            const enabled = event.detail && event.detail.enabled === true;
            setSubscribed(enabled);
            showStatus(enabled ? 'إشعارات التمرين مفعلة على هذا الجهاز.' : 'إشعارات التمرين غير مفعلة على هذا الجهاز.');
        });

        enableButton.addEventListener('click', function () {
            setLoading(true);
            showStatus('جارٍ طلب إذن إشعارات الجهاز...');
            requestNativeAction('enable');
            window.setTimeout(() => setLoading(false), 1200);
        });

        disableButton.addEventListener('click', function () {
            setLoading(true);
            requestNativeAction('disable');
            window.setTimeout(() => setLoading(false), 1200);
        });

        const refreshNativeStatus = () => requestNativeAction('status');
        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'visible') refreshNativeStatus();
        });
        window.addEventListener('pageshow', refreshNativeStatus);
        refreshNativeStatus();
        return;
    }

    function getExistingSubscription(registration) {
        if (!registration || !registration.pushManager || typeof registration.pushManager.getSubscription !== 'function') {
            throw new Error('push subscription unavailable');
        }
        return registration.pushManager.getSubscription();
    }

    async function getRegistration() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            throw new Error('push unavailable');
        }
        const registration = await navigator.serviceWorker.ready;
        if (!registration || !registration.pushManager || typeof registration.pushManager.getSubscription !== 'function') {
            throw new Error('push subscription unavailable');
        }
        return registration;
    }

    async function saveSubscription(subscription) {
        const response = await fetch('/push/subscribe', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(subscription.toJSON())
        });

        if (!response.ok) throw new Error('subscription save failed');
        return response.json();
    }

    try {
        if (!('Notification' in window)) throw new Error('notifications unavailable');
        const registration = await getRegistration();
        const existingSubscription = await getExistingSubscription(registration);

        if (existingSubscription && Notification.permission === 'granted') {
            await saveSubscription(existingSubscription);
            setSubscribed(true);
            showStatus('ستصلك تنبيهات مواعيدك على هذا المتصفح.');
        } else {
            setSubscribed(false);
            showStatus('فعّل التنبيهات حتى نذكّرك بمواعيدك.');
        }
    } catch (_) {
        setSubscribed(false);
        showStatus('تعذر التحقق من إعدادات إشعارات المتصفح.');
    }

    enableButton.addEventListener('click', async function () {
        try {
            setLoading(true);
            showStatus('جارٍ تفعيل التنبيهات...');

            if (!('Notification' in window) || !('PushManager' in window)) {
                throw new Error('notifications unavailable');
            }
            if (!publicKey) throw new Error('push settings unavailable');

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') throw new Error('permission denied');

            const registration = await getRegistration();
            let subscription = await getExistingSubscription(registration);

            if (!subscription) {
                subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(publicKey)
                });
            }

            await saveSubscription(subscription);
            setSubscribed(true);
            showStatus('تم تفعيل تنبيهات المتصفح.');
        } catch (_) {
            showStatus('تعذر تفعيل إشعارات المتصفح. تحقق من إذن الإشعارات وحاول مرة أخرى.');
        } finally {
            setLoading(false);
        }
    });

    disableButton.addEventListener('click', async function () {
        try {
            setLoading(true);
            showStatus('جارٍ إيقاف التنبيهات...');

            const registration = await getRegistration();
            const subscription = await getExistingSubscription(registration);

            if (subscription) {
                const response = await fetch('/push/unsubscribe', {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ endpoint: subscription.endpoint })
                });

                if (!response.ok || !await subscription.unsubscribe()) {
                    throw new Error('push unsubscribe failed');
                }
            }

            setSubscribed(false);
            showStatus('تم إيقاف إشعارات هذا المتصفح.');
        } catch (_) {
            showStatus('تعذر إيقاف إشعارات المتصفح. حاول مرة أخرى.');
        } finally {
            setLoading(false);
        }
    });

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
    }
});
</script>
@endpush
