<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\SmsService;
use App\Services\GatewayManager;
use App\Services\TemplateParser;
use App\Services\CreditManager;
use Tests\TestCase;

class SmsServiceTest extends TestCase
{
    protected SmsService $smsService;

    protected function setUp(): void
    {
        parent::setUp();

        $gatewayManager = $this->createMock(GatewayManager::class);
        $templateParser = new TemplateParser();
        $creditManager = $this->createMock(CreditManager::class);

        $this->smsService = new SmsService(
            $gatewayManager,
            $templateParser,
            $creditManager
        );
    }

    public function test_calculate_segments_for_short_message(): void
    {
        $message = 'Hello, this is a test message';
        $segments = $this->smsService->calculateSegments($message);
        
        $this->assertEquals(1, $segments);
    }

    public function test_calculate_segments_for_long_message(): void
    {
        $message = str_repeat('A', 200);
        $segments = $this->smsService->calculateSegments($message);
        
        $this->assertEquals(2, $segments); // 200 chars / 160 = 2 segments
    }

    public function test_format_phone_number_removes_non_numeric(): void
    {
        $phoneNumber = '(123) 456-7890';
        $formatted = $this->smsService->formatPhoneNumber($phoneNumber);
        
        $this->assertEquals('1234567890', $formatted);
    }

    public function test_format_phone_number_adds_country_code(): void
    {
        $phoneNumber = '2345678901';
        $formatted = $this->smsService->formatPhoneNumber($phoneNumber);
        
        // 10 digits should get country code added
        $this->assertEquals('12345678901', $formatted);
    }

    public function test_validate_phone_number_rejects_invalid_format(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid phone number format');
        
        $this->smsService->validatePhoneNumber('12345');
    }

    public function test_validate_phone_number_accepts_valid_format(): void
    {
        $result = $this->smsService->validatePhoneNumber('+12345678901');
        
        $this->assertTrue($result);
    }

    public function test_is_gsm7_compatible_with_gsm_chars(): void
    {
        $message = 'Hello World! How are you?';
        $isCompatible = $this->smsService->isGsm7Compatible($message);
        
        $this->assertTrue($isCompatible);
    }

    public function test_is_gsm7_compatible_with_unicode_chars(): void
    {
        $message = 'Hello 世界 🌍';
        $isCompatible = $this->smsService->isGsm7Compatible($message);
        
        $this->assertFalse($isCompatible);
    }

    public function test_calculate_cost(): void
    {
        $cost = $this->smsService->calculateCost(2);
        
        $this->assertEquals(0.02, $cost); // 2 segments * 0.01 per segment
    }
}
