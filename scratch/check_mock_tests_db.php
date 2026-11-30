<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$count = \App\Models\MockTest::count();
echo "Total Mock Tests in DB: " . $count . "\n";
$tests = \App\Models\MockTest::all();
foreach ($tests as $t) {
    echo "- ID: {$t->id}, Title: {$t->title}, Status: {$t->status}, Price: {$t->price}, Questions: " . $t->questions()->count() . "\n";
}
