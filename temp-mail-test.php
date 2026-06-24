<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\Mail;
try {
    Mail::raw('Prueba de correo', function ($message) {
        $message->to('p27793818@gmail.com')->subject('Prueba de correo');
    });
    echo "SENT\n";
} catch (Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
