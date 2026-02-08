<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessCampaignJob;
use App\Models\SmsCampaign;
use App\Models\SmsTemplate;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CampaignController extends Controller
{
    protected SmsService $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * List campaigns
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $query = SmsCampaign::where('user_id', $user->id)
            ->with('template');

        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $perPage = min($request->get('per_page', 20), 100);
        $campaigns = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json(['campaigns' => $campaigns]);
    }

    /**
     * Create campaign
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:150',
                'message' => 'required|string|max:1600',
                'template_id' => 'nullable|exists:sms_templates,id',
                'scheduled_at' => 'nullable|date',
                'group_ids' => 'nullable|array',
                'group_ids.*' => 'exists:sms_contact_groups,id',
            ]);

            $user = Auth::user();
            
            // Count recipients
            $recipientCount = $this->countRecipients($user->id, $validated['group_ids'] ?? []);
            
            // Validate credits
            $segments = $this->smsService->calculateSegments($validated['message']);
            $estimatedCost = $segments * $recipientCount;
            
            if (!$user->hasSufficientCredits($estimatedCost)) {
                return response()->json([
                    'error' => 'Insufficient credits. Required: ' . $estimatedCost . ', Available: ' . $user->sms_credits,
                ], 400);
            }

            $campaign = SmsCampaign::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'template_id' => $validated['template_id'] ?? null,
                'message' => $validated['message'],
                'scheduled_at' => $validated['scheduled_at'] ?? null,
                'status' => empty($validated['scheduled_at']) ? 'draft' : 'scheduled',
                'total_recipients' => $recipientCount,
            ]);

            // Attach groups if specified
            if (!empty($validated['group_ids'])) {
                $campaign->contactGroups()->attach($validated['group_ids']);
            }

            return response()->json([
                'success' => true,
                'campaign' => $campaign,
            ], 201);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Show campaign
     */
    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $campaign = SmsCampaign::where('id', $id)
            ->where('user_id', $user->id)
            ->with(['template', 'contactGroups', 'messages' => function ($query) {
                $query->limit(10)->orderBy('created_at', 'desc');
            }])
            ->firstOrFail();

        return response()->json(['campaign' => $campaign]);
    }

    /**
     * Update campaign
     */
    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $user = Auth::user();
            $campaign = SmsCampaign::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            if (!in_array($campaign->status, ['draft', 'scheduled'])) {
                return response()->json(['error' => 'Cannot update campaign in current status'], 400);
            }

            $validated = $request->validate([
                'name' => 'sometimes|string|max:150',
                'message' => 'sometimes|string|max:1600',
                'template_id' => 'nullable|exists:sms_templates,id',
                'scheduled_at' => 'nullable|date',
            ]);

            // Update recipient count if groups changed (simplified)
            if (array_key_exists('message', $validated)) {
                $segments = $this->smsService->calculateSegments($validated['message']);
                $estimatedCost = $segments * $campaign->total_recipients;
                
                if (!$user->hasSufficientCredits($estimatedCost)) {
                    return response()->json([
                        'error' => 'Insufficient credits for updated message length',
                    ], 400);
                }
            }

            $campaign->update($validated);

            return response()->json([
                'success' => true,
                'campaign' => $campaign,
            ]);

        } catch (ValidationException $e) {
            return response()->json(['error' => $e->errors()], 422);
        }
    }

    /**
     * Launch campaign
     */
    public function launch(int $id): JsonResponse
    {
        $user = Auth::user();
        $campaign = SmsCampaign::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (!in_array($campaign->status, ['draft', 'scheduled'])) {
            return response()->json(['error' => 'Campaign cannot be launched'], 400);
        }

        // Deduct credits for all recipients
        $segments = $this->smsService->calculateSegments($campaign->message);
        $totalCost = $segments * $campaign->total_recipients;
        
        if (!$user->hasSufficientCredits($totalCost)) {
            return response()->json([
                'error' => 'Insufficient credits. Required: ' . $totalCost . ', Available: ' . $user->sms_credits,
            ], 400);
        }

        // Deduct credits
        $user->decrement('sms_credits', $totalCost);

        // Update campaign status
        $campaign->update(['status' => 'processing']);

        // Dispatch campaign processing job
        ProcessCampaignJob::dispatch($campaign);

        return response()->json([
            'success' => true,
            'campaign' => $campaign,
        ]);
    }

    /**
     * Cancel campaign
     */
    public function cancel(int $id): JsonResponse
    {
        $user = Auth::user();
        $campaign = SmsCampaign::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (!in_array($campaign->status, ['draft', 'scheduled', 'processing'])) {
            return response()->json(['error' => 'Campaign cannot be cancelled'], 400);
        }

        // Refund unused credits (simplified - assumes no messages sent yet)
        if ($campaign->status !== 'processing') {
            $segments = $this->smsService->calculateSegments($campaign->message);
            $totalCost = $segments * $campaign->total_recipients;
            $user->increment('sms_credits', $totalCost);
        }

        $campaign->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'campaign' => $campaign,
        ]);
    }

    /**
     * Delete campaign
     */
    public function destroy(int $id): JsonResponse
    {
        $user = Auth::user();
        $campaign = SmsCampaign::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($campaign->status === 'processing') {
            return response()->json(['error' => 'Cannot delete campaign in processing status'], 400);
        }

        $campaign->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Get campaign statistics
     */
    public function statistics(int $id): JsonResponse
    {
        $user = Auth::user();
        $campaign = SmsCampaign::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return response()->json([
            'campaign' => $campaign,
            'delivery_rate' => $campaign->delivery_rate,
            'progress' => $campaign->progress,
        ]);
    }

    /**
     * Count recipients from groups
     */
    protected function countRecipients(int $userId, array $groupIds): int
    {
        if (empty($groupIds)) {
            return 0;
        }

        return \App\Models\SmsContact::where('user_id', $userId)
            ->notOptedOut()
            ->active()
            ->whereHas('groups', function ($query) use ($groupIds) {
                $query->whereIn('sms_contact_groups.id', $groupIds);
            })
            ->count();
    }
}
