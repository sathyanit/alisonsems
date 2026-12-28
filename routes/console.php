<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about', function (): void {
    $this->comment('Employee Management System');
})->purpose('Display information about the application');
