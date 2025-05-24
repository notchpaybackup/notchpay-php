<?php

namespace NotchPay;

class Balance extends ApiResource
{
    const OBJECT_NAME = 'balance';

    /**
     * Get account balance
     *
     * @return array|object
     */
    public static function check(): array|object
    {
        $url = static::classUrl();

        return static::staticRequest('GET', $url);
    }
}