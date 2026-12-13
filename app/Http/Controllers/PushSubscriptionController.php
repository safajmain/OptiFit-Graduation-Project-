<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url', 'max:2000'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($request, $data) {

            // Remove this browser subscription from previous accounts.
            DB::table('push_subscriptions')
                ->where('endpoint', $data['endpoint'])
                ->where('subscribable_type', $request->user()->getMorphClass())
                ->where('subscribable_id', '!=', $request->user()->getKey())
                ->delete();

            // Save or update subscription for the current account.
            $request->user()->updatePushSubscription(
                $data['endpoint'],
                $data['keys']['p256dh'],
                $data['keys']['auth'],
                $data['contentEncoding'] ?? null
            );
        });

        return response()->json([
            'success' => true,
            'message' => 'تم تفعيل الإشعارات بنجاح.',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $endpoint = $request->validate([
            'endpoint' => ['required', 'url', 'max:2000'],
        ])['endpoint'];

        $request->user()
            ->pushSubscriptions()
            ->where('endpoint', $endpoint)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء الاشتراك بالإشعارات.',
        ]);
    }
}
