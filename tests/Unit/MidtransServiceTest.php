<?php

namespace Tests\Unit;

use App\Services\MidtransService;
use ReflectionMethod;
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

    public function test_handle_notification_rejects_incomplete_or_invalid_signature_payload(): void
    {
        config(['services.midtrans.server_key' => 'SB-Mid-server-test']);
        $service = new MidtransService();

        $incomplete = $service->handleNotification(['order_id' => 'TPT-001']);
        $this->assertFalse($incomplete['success']);
        $this->assertNull($incomplete['payment_status']);

        $badSig = $service->handleNotification([
            'order_id' => 'TPT-001',
            'status_code' => '200',
            'gross_amount' => '2500000.00',
            'signature_key' => 'wrong',
            'transaction_status' => 'settlement',
        ]);
        $this->assertFalse($badSig['success']);
        $this->assertNull($badSig['payment_status']);
    }

    public function test_resolve_payment_channel_formats_supported_channels(): void
    {
        $service = new MidtransService();
        $method = new ReflectionMethod($service, 'resolvePaymentChannel');

        $this->assertSame('BCA VA', $method->invoke($service, ['va_numbers' => [['bank' => 'bca']]]));
        $this->assertSame('BNI', $method->invoke($service, ['bank' => 'bni']));
        $this->assertSame('Mandiri Bill', $method->invoke($service, ['payment_type' => 'echannel']));
        $this->assertSame('QRIS', $method->invoke($service, ['payment_type' => 'qris']));
        $this->assertSame('GoPay', $method->invoke($service, ['payment_type' => 'gopay']));
        $this->assertSame('ShopeePay', $method->invoke($service, ['payment_type' => 'shopeepay']));
        $this->assertSame('Kartu Kredit', $method->invoke($service, ['payment_type' => 'credit_card']));
        $this->assertSame('INDOMARET', $method->invoke($service, ['payment_type' => 'cstore', 'store' => 'indomaret']));
        $this->assertSame('Midtrans', $method->invoke($service, []));
    }
}
