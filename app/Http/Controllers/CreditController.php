<?php

namespace App\Http\Controllers;

use App\Services\CreditManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CreditController extends Controller
{
    protected CreditManager $creditManager;

    public function __construct(CreditManager $creditManager)
    {
        $this->creditManager = $creditManager;
    }

    /**
     * Get current balance
     */
    public function balance(): JsonResponse
    {
        $user = Auth::user();
        
        return response()->json([
            'balance' => $user->sms_credits,
            'low_balance_threshold' => config('sms.low_balance_threshold', 10),
            'is_low_balance' => $user->sms_credits <= config('sms.low_balance_threshold', 10),
        ]);
    }

    /**
     * Get credit history
     */
    public function history(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $limit = min($request->get('limit', 50), 100);
        $history = $this->creditManager->getHistory($user, $limit);

        return response()->json([
            'history' => $history,
            'current_balance' => $user->sms_credits,
        ]);
    }
}
