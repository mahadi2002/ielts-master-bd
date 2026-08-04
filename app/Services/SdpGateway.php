<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Stub. Real SDP SDP/OTP charge endpoints, params, and callback signature
 * are a known blocker (see 01-BUILD-SPEC.md §9.1) — do not hardcode guessed
 * endpoints here. Wire this up once SDP dashboard access is available.
 */
final class SdpGateway implements SubscriptionGateway
{
    public function __construct(private array $config)
    {
    }

    public function subscribe(string $mobileNumber, float $dailyAmount): array
    {
        throw new \RuntimeException(
            'SdpGateway is not implemented yet — SDP API contract not received. ' .
            'Set SUBSCRIPTION_GATEWAY=mock in .env until then.'
        );
    }

    public function checkStatus(string $externalRef): array
    {
        throw new \RuntimeException('SdpGateway::checkStatus not implemented — see SDP blocker.');
    }

    public function cancel(string $externalRef): bool
    {
        throw new \RuntimeException('SdpGateway::cancel not implemented — see SDP blocker.');
    }

    public function name(): string
    {
        return 'sdp';
    }
}
