<?php

namespace NotchPay;

use NotchPay\Exceptions\InvalidArgumentException;

class Beneficiary extends ApiResource
{
    const OBJECT_NAME = 'beneficiaries';

    use ApiOperations\All;
    use ApiOperations\Create;
    use ApiOperations\Fetch;
    use ApiOperations\Update;

    /**
     * Delete a beneficiary
     *
     * @param string $id
     * @return array|object
     * @throws InvalidArgumentException
     */
    public static function delete(string $id): array|object
    {
        $url = static::resourceUrl($id);

        return static::staticRequest('DELETE', $url);
    }
}