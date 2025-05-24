<?php

namespace NotchPay;

use NotchPay\Exceptions\InvalidArgumentException;

class Transfer extends ApiResource
{
    const OBJECT_NAME = 'transfers';

    use ApiOperations\All;
    use ApiOperations\Fetch;

    /**
     * Initialize a transfer
     *
     * @param array $params
     * @return array|object
     * @throws InvalidArgumentException
     */
    public static function initialize(array $params): array|object
    {
        self::validateParams($params, true);
        $url = static::endPointUrl('');

        return static::staticRequest('POST', $url, $params);
    }

    /**
     * Verify a transfer
     *
     * @param string $reference
     * @return array|object
     * @throws InvalidArgumentException
     */
    public static function verify(string $reference): array|object
    {
        $url = static::endPointUrl($reference);

        return static::staticRequest('GET', $url);
    }

    /**
     * Complete a transfer
     *
     * @param string $reference
     * @param array $params
     * @return array|object
     * @throws InvalidArgumentException
     */
    public static function complete(string $reference, array $params): array|object
    {
        self::validateParams($params, true);
        $url = static::endPointUrl($reference);

        return static::staticRequest('PUT', $url, $params);
    }

    /**
     * Cancel a transfer
     *
     * @param string $reference
     * @return array|object
     * @throws InvalidArgumentException
     */
    public static function cancel(string $reference): array|object
    {
        $url = static::endPointUrl($reference);

        return static::staticRequest('DELETE', $url);
    }
}