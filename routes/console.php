<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('send:service-reminders')
    ->dailyAt('09:00')
    ->timezone('Asia/Kolkata');

Schedule::call(fn () => \Illuminate\Support\Facades\DB::table('employee_locations')
    ->where('captured_at', '<', now()->subDays(30))->delete())->daily();
