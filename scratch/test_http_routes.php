<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$urls = [
    '/mock-tests',
    '/mock-tests/my-purchases',
    '/mock-tests/test-ccc-chapter-series',
];

foreach ($urls as $url) {
    $request = Illuminate\Http\Request::create($url, 'GET');
    $response = $kernel->handle($request);
    echo "GET {$url} => Status: " . $response->getStatusCode() . "\n";
    $kernel->terminate($request, $response);
}
