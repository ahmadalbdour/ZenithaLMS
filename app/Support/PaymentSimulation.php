<?php

namespace App\Support;

use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Several payment paths are still simulated (no real gateway charge).
 * Every simulated path calls ensureAllowed() first, so that a deployment
 * without a real gateway refuses payment instead of giving content away.
 */
class PaymentSimulation
{
    public static function enabled(): bool
    {
        return (bool) config('zenithalms.payment.simulate', false);
    }

    public static function ensureAllowed(): void
    {
        if (! self::enabled()) {
            throw new HttpException(503, 'Online payment is not available yet. No charge was made.');
        }
    }
}
