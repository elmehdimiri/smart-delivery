<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('smartdelivery:demo-seed', function () {
    $this->call('db:seed', [
        '--class' => \Database\Seeders\DemoDataSeeder::class,
    ]);
})->purpose('Refresh Smart Delivery demo logistics data');
