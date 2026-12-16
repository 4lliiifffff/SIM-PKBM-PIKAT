<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Evaluasi harian otomatis status penangguhan murid akibat tunggakan tagihan 1 semester
Schedule::command('tagihan:evaluasi-penangguhan')->dailyAt('01:00');
