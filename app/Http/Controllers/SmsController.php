<?php

namespace App\Http\Controllers;

use App\Jobs\SendSmsJob;
use App\Models\SmsMessage;
use App\Models\SmsTemplate;
use App\Services\SmsService;
use App\Services\TemplateParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SmsController extends Controller
{
    protected SmsService $smsService;
    protected TemplateParser $templateParser;

    public function __construct(SmsService $smsService, TemplateParser $templateParser)
    {
        $this->smsService = $smsService;
        $this->templateParser = $templateParser;
    }

    /**
     * Send single SMS
     */
    public function send(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'recipient' => 'required|string|max:20',
                'message' => 'required|string|max:1600',
                'sender_id' => 'nullable|string|max:20',
                'schedule_at' => 'nullable|date',
            ]);

            $user = Auth::user();
            
            // Check if scheduling
            if (!empty($validated['schedule_at'])) {
                $scheduledAt = \Carbon\Carbon::parse($validated['schedule_at']);
                $message = $this->smsService->scheduleSms(
                    $user,
                    $validated['recipient'],
                    $validated['message'],
                    $scheduledAt,
                    $validated['sender_id'] ?? null
                );
            } else {
                $message = $this->smsService->sendSingleSms(
                    $user,
                    $validated['recipient'],
                    $validated['message'],
                    $validated['sender_id'] ?? null
                );
            }

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Send bulk SMS
     */
    public function sendBulk(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'recipients' => 'required|array',
                'recipients.*' => 'string|max:20',
                'message' => 'required|string|max:1600',
                'sender_id' => 'nullable|string|max:20',
            ]);

            $user = Auth::user();
            
            $results = $this->smsService->sendBulkSms(
                $user,
                $validated['recipients'],
                $validated['message'],
                $validated['sender_id'] ?? null
            );

            return response()->json([
                'success' => true,
                'results' => $results,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Send SMS using template
     */
    public function sendWithTemplate(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'template_id' => 'required|exists:sms_templates,id',
                'recipient' => 'required|string|max:20',
                'variables' => 'nullable|array',
                'sender_id' => 'nullable|string|max:20',
            ]);

            $user = Auth::user();
            $template = SmsTemplate::where('id', $validated['template_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Validate required variables
            $this->templateParser->validateVariables($template->content, $validated['variables'] ?? []);

            $message = $this->smsService->sendTemplateSms(
                $user,
                $validated['recipient'],
                $template,
                $validated['variables'] ?? [],
                $validated['sender_id'] ?? null
            );

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Get message status
     */
    public function status(int $id): JsonResponse
    {
        $user = Auth::user();
        $message = SmsMessage::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return response()->json([
            'message' => $message,
        ]);
    }

    /**
     * Get message history
     */
    public function history(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $query = SmsMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        if ($request->has('recipient')) {
            $query->where('recipient', 'like', '%' . $request->get('recipient') . '%');
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->get('from_date'));
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->get('to_date'));
        }

        $perPage = min($request->get('per_page', 20), 100);
        $messages = $query->paginate($perPage);

        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Get statistics
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = Auth::user();
        $period = $request->get('period', '30'); // days
        
        $startDate = now()->subDays($period);
        
        $stats = SmsMessage::where('user_id', $user->id)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "sent" THEN 1 ELSE 0 END) as sent,
                SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered,
                SUM(CASE WHEN status = "failed" THEN 1 ELSE 0 END) as failed,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(cost) as total_cost,
                SUM(segments) as total_segments
            ')
            ->first();

        return response()->json([
            'statistics' => $stats,
            'period' => $period . ' days',
        ]);
    }

    /**
     * Preview template
     */
    public function previewTemplate(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'template_id' => 'required|exists:sms_templates,id',
                'variables' => 'nullable|array',
            ]);

            $user = Auth::user();
            $template = SmsTemplate::where('id', $validated['template_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();

            $preview = $this->templateParser->getPreview(
                $template->content,
                $validated['variables'] ?? []
            );

            $segments = $this->smsService->calculateSegments($preview);

            return response()->json([
                'preview' => $preview,
                'segments' => $segments,
                'variables' => $template->variables,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
