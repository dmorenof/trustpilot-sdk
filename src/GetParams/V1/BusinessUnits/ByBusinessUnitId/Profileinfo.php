<?php

declare(strict_types=1);

namespace TrustpilotSDK\GetParams\V1\BusinessUnits\ByBusinessUnitId;

final class Profileinfo extends \SDKGenerator\Runtime\DTO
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
