<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateGymStatusRequest;
use App\Models\AuditLog;
use App\Models\Gym;
use App\Models\GymVerificationDocument;
use App\Services\GymVerificationDocumentStorage;
use App\Services\GymVerificationDocumentUnavailable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class AdminGymController extends Controller
{
    private const REQUIRED_DOCUMENTS = [
        'profession_license',
        'establishment_certificate',
        'commercial_registration',
    ];

    public function index(Request $request): View
    {
        abort_unless((int) $request->user()->role_id === 3, 403);

        $status = $request->validate([
            'status' => [
                'nullable',
                Rule::in(['pending', 'approved', 'rejected']),
            ],
        ])['status'] ?? null;

        $gyms = Gym::query()
            ->with([
                'owner',
                'activities',
                'facilities',
                'memberships',
                'images',
            ])
            ->withCount(['reviews', 'favoritedByUsers'])
            ->withAvg('reviews', 'rating')
            ->when(
                $status,
                fn($query) => $query->where(
                    'verification_status',
                    $status
                )
            )
            ->latest('gym_id')
            ->paginate(20)
            ->withQueryString();

        return view(
            'optifit.admin.gyms.index',
            compact('gyms', 'status')
        );
    }

    public function show(Request $request, Gym $gym): View
    {
        abort_unless((int) $request->user()->role_id === 3, 403);

        $gym->load([
            'owner',
            'activities',
            'facilities',
            'memberships',
            'workingHours',
            'images',
            'reviews.user',
            'verificationDocuments',
        ])
            ->loadCount('favoritedByUsers')
            ->loadAvg('reviews', 'rating');

        return view(
            'optifit.admin.gyms.show',
            compact('gym')
        );
    }

    /**
     * عرض الوثيقة للأدمن فقط.
     */
    public function showDocument(
        Request $request,
        Gym $gym,
        GymVerificationDocument $document,
        GymVerificationDocumentStorage $documentStorage
    ): Response {

        // التأكد أن المستخدم أدمن.
        abort_unless(
            (int) $request->user()->role_id === 3,
            403
        );

        // التأكد أن الوثيقة تابعة للنادي المطلوب.
        abort_unless(
            (int) $document->gym_id === (int) $gym->gym_id,
            404
        );

        // التأكد من وجود الملف في التخزين الخاص.
        try {
            $file = $documentStorage->retrieve($document->file_path, (int) $gym->gym_id);
        } catch (GymVerificationDocumentUnavailable $exception) {
            return $this->documentUnavailable($exception->notFound ? 404 : 503);
        }

        $bufferedOutput = ob_get_contents();
        if (is_string($bufferedOutput) && $bufferedOutput !== '' && trim($bufferedOutput) === '') {
            $bufferLevel = ob_get_level();
            $bufferBytes = strlen($bufferedOutput);
            $bufferCleared = ob_clean();

            Log::warning('Whitespace cleared before private gym document response.', [
                'gym_id' => (int) $gym->gym_id,
                'document_id' => (int) $document->document_id,
                'mime_type' => $file['mime'],
                'file_bytes' => filesize($file['path']),
                'buffer_level' => $bufferLevel,
                'buffer_bytes' => $bufferBytes,
                'buffer_cleared' => $bufferCleared,
            ]);
        }

        $response = response()->file($file['path']);
        $response->headers->set('Content-Type', $file['mime']);
        $response->headers->set('Content-Disposition', 'inline');
        $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        if (str_starts_with($document->file_path, 'cloudinary:')) {
            $response->deleteFileAfterSend(true);
        }

        return $response;
    }

    private function documentUnavailable(int $status = 404): Response
    {
        return response(
            $status === 404
                ? 'تعذر عرض الوثيقة. قد يكون الملف غير موجود أو غير قابل للقراءة.'
                : 'تعذر الاتصال بتخزين الوثائق مؤقتاً. يرجى المحاولة لاحقاً.',
            $status,
            [
                'Content-Type' => 'text/plain; charset=UTF-8',
                'Cache-Control' => 'private, no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }


    public function updateDocumentStatus(
        Request $request,
        Gym $gym,
        GymVerificationDocument $document
    ): RedirectResponse {

        abort_unless(
            (int) $request->user()->role_id === 3,
            403
        );

        abort_unless(
            (int) $document->gym_id === (int) $gym->gym_id,
            404
        );

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'rejection_reason' => [
                'nullable',
                'required_if:status,rejected',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $gym,
            $document,
            $validated
        ): void {

            $oldStatus = $document->verification_status;
            $newStatus = $validated['status'];

            $document->update([
                'verification_status' => $newStatus,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'rejection_reason' => $newStatus === 'rejected'
                    ? $validated['rejection_reason']
                    : null,
            ]);

            // إذا رُفضت وثيقة لنادٍ معتمد،
            // يُعاد النادي إلى قيد المراجعة.
            if (
                $newStatus === 'rejected'
                && $gym->verification_status === 'approved'
            ) {
                $gym->update([
                    'verification_status' => 'pending',
                ]);
            }

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => "gym.document.{$oldStatus}.to.{$newStatus}",
                'entity_type' => 'gym',
                'entity_id' => $gym->gym_id,
            ]);
        });

        return back()->with(
            'success',
            'تم تحديث حالة الوثيقة بنجاح.'
        );
    }

    /**
     * اعتماد النادي أو رفضه أو إعادته إلى قيد المراجعة.
     */
    public function updateStatus(
        UpdateGymStatusRequest $request,
        Gym $gym
    ): RedirectResponse {

        $newStatus = $request->validated('status');

        // لا يمكن اعتماد النادي قبل اعتماد الوثائق الثلاثة.
        if ($newStatus === 'approved') {

            $approvedTypes = $gym->verificationDocuments()
                ->where('verification_status', 'approved')
                ->whereIn(
                    'document_type',
                    self::REQUIRED_DOCUMENTS
                )
                ->pluck('document_type')
                ->all();

            $missingDocuments = array_diff(
                self::REQUIRED_DOCUMENTS,
                $approvedTypes
            );

            if (!empty($missingDocuments)) {
                return back()->withErrors([
                    'status' => 'لا يمكن اعتماد النادي قبل الموافقة على الوثائق الثلاثة المطلوبة.',
                ]);
            }
        }

        $oldStatus = $gym->verification_status;

        DB::transaction(function () use (
            $request,
            $gym,
            $newStatus,
            $oldStatus
        ): void {

            $gym->update([
                'verification_status' => $newStatus,
            ]);

            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => "gym.status.{$oldStatus}.to.{$newStatus}",
                'entity_type' => 'gym',
                'entity_id' => $gym->gym_id,
            ]);
        });

        return back()->with(
            'success',
            'تم تحديث حالة اعتماد النادي.'
        );
    }
}
