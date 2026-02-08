<?php

use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Webhook routes (no authentication required)
Route::prefix('webhooks')->group(function () {
    Route::post('twilio', [WebhookController::class, 'handleTwilio']);
    Route::post('vonage', [WebhookController::class, 'handleVonage']);
    Route::post('aws-sns', [WebhookController::class, 'handleAwsSns']);
});

// Authenticated API routes
Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    
    // SMS Routes
    Route::prefix('sms')->group(function () {
        Route::post('/send', [SmsController::class, 'send']);
        Route::post('/send-bulk', [SmsController::class, 'sendBulk']);
        Route::post('/send-template', [SmsController::class, 'sendWithTemplate']);
        Route::get('/status/{id}', [SmsController::class, 'status']);
        Route::get('/history', [SmsController::class, 'history']);
        Route::get('/statistics', [SmsController::class, 'statistics']);
        Route::post('/preview-template', [SmsController::class, 'previewTemplate']);
    });

    // Contacts Routes
    Route::prefix('contacts')->group(function () {
        Route::get('/', [ContactController::class, 'index']);
        Route::post('/', [ContactController::class, 'store']);
        Route::get('/export', [ContactController::class, 'export']);
        Route::post('/import', [ContactController::class, 'import']);
        Route::get('/groups', [ContactController::class, 'groups']);
        Route::post('/groups', [ContactController::class, 'storeGroup']);
        Route::post('/groups/add', [ContactController::class, 'addToGroup']);
        Route::put('/{id}', [ContactController::class, 'update']);
        Route::delete('/{id}', [ContactController::class, 'destroy']);
    });

    // Templates Routes
    Route::prefix('templates')->group(function () {
        Route::get('/', [TemplateController::class, 'index']);
        Route::post('/', [TemplateController::class, 'store']);
        Route::get('/{id}', [TemplateController::class, 'show']);
        Route::put('/{id}', [TemplateController::class, 'update']);
        Route::delete('/{id}', [TemplateController::class, 'destroy']);
    });

    // Campaigns Routes
    Route::prefix('campaigns')->group(function () {
        Route::get('/', [CampaignController::class, 'index']);
        Route::post('/', [CampaignController::class, 'store']);
        Route::get('/{id}', [CampaignController::class, 'show']);
        Route::put('/{id}', [CampaignController::class, 'update']);
        Route::post('/{id}/launch', [CampaignController::class, 'launch']);
        Route::post('/{id}/cancel', [CampaignController::class, 'cancel']);
        Route::delete('/{id}', [CampaignController::class, 'destroy']);
        Route::get('/{id}/statistics', [CampaignController::class, 'statistics']);
    });

    // Credits Routes
    Route::prefix('credits')->group(function () {
        Route::get('/balance', [CreditController::class, 'balance']);
        Route::get('/history', [CreditController::class, 'history']);
    });
});
