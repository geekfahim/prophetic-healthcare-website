<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

Schedule::call(function () {
    if (Schema::hasTable('survey_attempts')) {
        DB::table('survey_attempts')->where('expires_at', '<=', now())->delete();
    }
})->name('prune-expired-survey-attempts')->daily();
