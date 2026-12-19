<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Emprunts;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\AlertRetour;

class UpdateEmpruntStatus extends Command
{
    protected $signature = 'emprunts:update-status';
    protected $description = 'Mise à jour de l\'état des emprunts et envoi des notifications';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $now = Carbon::now();
        $emprunts = Emprunts::where('etatEmprunt', 'enCours')->get();

        foreach ($emprunts as $emprunt) {
            $dateRetour = Carbon::parse($emprunt->dateRetour);
            $diffInHours = $now->diffInHours($dateRetour, false);
            $diffInDays = $now->diffInDays($dateRetour, false);
            $diffInMonths = $now->diffInMonths($dateRetour, false);

            if ($now->greaterThan($dateRetour)) {
                // Changer l'état en 'horsDelais' et envoyer un email
                DB::table('emprunts')->where('idEmprunt', $emprunt->idEmprunt)->update(['etatEmprunt' => 'horsDelais']);

                $emprunts_exemplaires = DB::table('emprunts_exemplaires')
                        ->where('idEmpruntMat', $emprunt->idEmprunt)
                        ->first();

                DB::table('exemplaire_materiels')->where('idExemplaire', $emprunts_exemplaires->idExemplaireMat)->update(['etatMateriel' => 'emprunter']);

                Mail::send(new AlertRetour("Bonjour,\n\nNous vous informons qu'il est l'heure de retourner le matériel que vous avez emprunté ( ID EMPRUNT : ". $emprunt->idEmprunt ." ). Veuillez le retourner dès que possible.\n\nMerci de votre compréhension,\n\nCoordialement, le département TIC." , $emprunt->utilisateur->email));
            }

            if ($diffInHours <= 0.5 && $diffInHours > 0) {
                // Envoyer un email 30 minutes après la date de retour
                Mail::send(new AlertRetour("Bonjour,\n\nNous vous informons que l'heure de retour de votre emprunt ( ID EMPRUNT : ". $emprunt->idEmprunt ." ) est dépassée depuis 30 minutes. Veuillez retourner le matériel emprunté dès que possible.\n\nMerci de votre compréhension,\n\nCoordialement, le département TIC." , $emprunt->utilisateur->email));
            }

            if ($diffInDays <= 2 && $diffInDays > 0) {
                // Alerter 2 jours avant la date de retour
                Mail::send(new AlertRetour("Bonjour,\n\nNous vous rappelons que la date de retour de votre emprunt ( ID EMPRUNT : ". $emprunt->idEmprunt ." ) approche. Il vous reste 2 jours pour retourner le matériel emprunté.\n\nMerci de votre compréhension,\n\nCoordialement, le département TIC." , $emprunt->utilisateur->email));
            }

            if ($diffInMonths > 0 && $diffInDays <= 7 && $diffInDays > 0) {
                // Alerter une semaine avant la date de retour pour les emprunts de plusieurs mois
                Mail::send(new AlertRetour("Bonjour,\n\nNous vous rappelons que la date de retour de votre emprunt ( ID EMPRUNT : ". $emprunt->idEmprunt ." ) approche. Il vous reste une semaine pour retourner le matériel emprunté.\n\nMerci de votre compréhension,\n\nCoordialement, le département TIC." , $emprunt->utilisateur->email));
            }
        }



        $empruntNV = Emprunts::where('etatEmprunt', 'enAttente')
                            ->where('datePrise', '<', $now)
                            ->get();
        foreach ($empruntNV as $emprunt) {
            DB::table('emprunts')->where('idEmprunt', $emprunt->idEmprunt)->update(['etatEmprunt' => 'nonValider']);
        }



        $empruntNP = Emprunts::where('etatEmprunt', 'enAttentePrise')
                            ->where('datePrise', '<', $now)
                            ->get();
        foreach ($empruntNP as $emprunt) {
            DB::table('emprunts')->where('idEmprunt', $emprunt->idEmprunt)->update(['etatEmprunt' => 'nonPris']);
        }


    }
}