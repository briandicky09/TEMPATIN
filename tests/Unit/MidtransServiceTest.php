<?php

namespace Tests\Unit;

use App\Services\MidtransService;
use Tests\TestCase;

class MidtransServiceTest extends TestCase
{
    public function test_verify_signature_accepts_matching_sha512(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-test']);
        $service = new MidtransService();
        $expected = hash('sha512', 'TPT-0012002500000.00SB-Mid-server-test');

        $this->assertTrue($service->verifySignature('TPT-001', '200', '2500000.00', $expected));
    }

    public function test_verify_signature_rejects_mismatch_and_empty_key(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-test']);
        $service = new MidtransService();

        $this->assertFalse($service->verifySignature('TPT-001', '200', '2500000.00', 'wrong-signature'));
        $this->assertFalse($service->verifySignature('TPT-001', '200', '2500000.00', ''));

        config(['services.midtrans.server_key' => '', 'midtrans.server_key' => '']);
        $service = new MidtransService();
        $this->assertFalse(
            $service->verifySignature('TPT-001', '200', '2500000.00', hash('sha512', 'TPT-0012002500000.00'))
        );
    }
}
