<?php
declare(strict_types=1);

namespace App\Services;

use App\Exceptions\GatewayException;

/**
 * Production driver. Stubbed: the real SDP (Service Delivery Platform) OTP/
 * billing API contract (endpoints, request/response shapes, callback
 * signature format) has not been received yet — see docs/FEATURES.md for the
 * open item. Every method throws until the real integration is wired in;
 * bootstrap.php refuses to boot this driver in production, and GatewayFactory
 * refuses it in production too, so there is no path for this stub to run
 * against real users.
 */
final class SdpGateway implements SubscriptionGateway
{
    public function sendOtp(string $msisdn): array
    {
        throw new GatewayException('SdpGateway::sendOtp is not implemented — SDP API contract not received.');
    }

    public function verifyOtp(string $ref, string $code, string $msisdn): array
    {
        throw new GatewayException('SdpGateway::verifyOtp is not implemented — SDP API contract not received.');
    }

    public function charge(string $subscriberRef, string $idempotencyKey, float $amount): array
    {
        throw new GatewayException('SdpGateway::charge is not implemented — SDP API contract not received.');
    }

    public function status(string $subscriberRef): array
    {
        throw new GatewayException('SdpGateway::status is not implemented — SDP API contract not received.');
    }

    public function unsubscribe(string $subscriberRef): bool
    {
        throw new GatewayException('SdpGateway::unsubscribe is not implemented — SDP API contract not received.');
    }

    public function verifyWebhook(string $rawBody, array $headers): bool
    {
        $secret = (string) config('sdp.webhook.secret', '');
        if ($secret === '') {
            return false; // production must have a real secret configured
        }
        return hash_equals(
            hash_hmac('sha256', $rawBody, $secret),
            (string) ($headers['x-signature'] ?? '')
        );
    }
}
