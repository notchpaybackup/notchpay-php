<?php

namespace NotchPay;

class Customer extends ApiResource
{
    const OBJECT_NAME = 'customers';

    use ApiOperations\All;
    use ApiOperations\Create;
    use ApiOperations\Fetch;
    use ApiOperations\Update;

    /**
     * Block a customer
     *
     * @param string $customerId containing the id of the customer to block
     * @return array|object
     */
    public static function block(string $customerId): array|object
    {
        $url = static::resourceUrl($customerId).'/block';

        return static::staticRequest('PUT', $url);
    }

    /**
     * Unblock a customer
     *
     * @param string $customerId containing the id of the customer to unblock
     * @return array|object
     */
    public static function unblock(string $customerId): array|object
    {
        $url = static::resourceUrl($customerId).'/unblock';

        return static::staticRequest('PUT', $url);
    }

    /**
     * Delete a customer
     *
     * @param string $customerId containing the id of the customer to delete
     * @return array|object
     */
    public static function delete(string $customerId): array|object
    {
        $url = static::resourceUrl($customerId);

        return static::staticRequest('DELETE', $url);
    }
    
    /**
     * Get customer payment methods
     *
     * @param string $customerId
     * @return array|object
     */
    public static function paymentMethods(string $customerId): array|object
    {
        $url = static::resourceUrl($customerId).'/payment_methods';

        return static::staticRequest('GET', $url);
    }
    
    /**
     * Get customer payments
     *
     * @param string $customerId
     * @param array $params
     * @return array|object
     */
    public static function payments(string $customerId, array $params = []): array|object
    {
        $url = static::resourceUrl($customerId).'/payments';
        
        if (!empty($params)) {
            $url = self::buildQueryString($url, $params);
        }

        return static::staticRequest('GET', $url);
    }
}
