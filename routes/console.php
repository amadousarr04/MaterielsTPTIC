<?php


use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Artisan;
use App\Models\Emprunts;
use Carbon\Carbon;
use App\Mail\AlertRetour;
use Illuminate\Support\Facades\Mail;
use App\Console\Commands\UpdateEmpruntStatus; // Assurez-vous d'avoir le bon chemin vers votre commande

// Planification de la mise à jour de l'état des emprunts

Schedule::command('emprunts:update-status')->hourly();

// Commande pour afficher une citation inspirante (à titre d'exemple)
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Afficher une citation inspirante')->hourly();