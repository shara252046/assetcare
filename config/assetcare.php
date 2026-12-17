<?php

return [
    'user' => env('ADMIN_USER', 'admin'),
    'pass' => env('ADMIN_PASS', 'admin123'),
    'base_url' => env('QR_BASE_URL'),
//added when warranty alert is works
    'alert_email' => env('ALERT_EMAIL', 'admin@example.com'),
'sla_hours' => [
    'Critical' => 2,
    'High'     => 6,
    'Medium'   => 24,
    'Low'      => 72,
],
];