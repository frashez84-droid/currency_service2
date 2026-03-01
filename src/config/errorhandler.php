<?php

declare(strict_types=1);

return [
    'errors' => [
        'unpredicted_exception' => [
            'description' => 'Unexpected system behavior',
            'template' => 'unpredicted_exception',
            'http_status_code' => 422,
            'rules' => [],
        ],
        'rate_unavailable' => [
            'description' => 'Rate unavailable',
            'template' => 'rate_unavailable',
            'http_status_code' => 400,
            'rules' => [],
        ],
    ],
];
