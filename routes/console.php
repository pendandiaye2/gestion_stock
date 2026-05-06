<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\VerifierAlertes;
use Illuminate\Support\Facades\Schedule;
use App\Notifications\RapportHebdomadaire;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Vérification des alertes toutes les heures
Schedule::job(new VerifierAlertes)->hourly();

// Rapport hebdomadaire chaque lundi à 8h
Schedule::call(function () {
    $directeurs = User::whereIn('role', ['admin', 'directeur'])->get();
    foreach ($directeurs as $user) {
        $user->notify(new RapportHebdomadaire());
    }
})->weeklyOn(1, '8:00');
