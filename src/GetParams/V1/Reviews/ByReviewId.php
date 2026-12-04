<?php

declare(strict_types=1);

namespace TrustpilotSDK\GetParams\V1\Reviews;

final class ByReviewId extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'apikey',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'apikey' => 'apikey',
        ],
        'header' => [],
    ];

    public string $apikey;
}
