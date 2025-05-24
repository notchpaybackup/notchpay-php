<?php

namespace NotchPay;

class Channel extends ApiResource
{
    const OBJECT_NAME = 'channels';

    use ApiOperations\All;
    use ApiOperations\Fetch;
}