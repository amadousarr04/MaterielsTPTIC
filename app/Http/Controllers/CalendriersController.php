<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emprunts;
use Illuminate\Support\Facades\Auth;
use App\Models\Exemplaire_materiels;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class CalendriersController extends Controller
{


    public function calendrier(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){

             // Requête SQL brute pour récupérer les emprunts avec les informations des utilisateurs et des exemplaires
            $emprunts = DB::table('emprunts')
            ->join('emprunts_exemplaires', 'emprunts.idEmprunt', '=', 'emprunts_exemplaires.idEmpruntMat')
            ->join('exemplaire_materiels', 'emprunts_exemplaires.idExemplaireMat', '=', 'exemplaire_materiels.idExemplaire')
            ->join('users', 'emprunts.idUtilisateur', '=', 'users.id')
            ->join('materiels', 'exemplaire_materiels.idMat', '=', 'materiels.id')
            ->select(
                'emprunts.idEmprunt',
                'emprunts.datePrise',
                'emprunts.dateRetour',
                'users.name as utilisateur',
                'materiels.nom as materiel'
            )
            ->get();

            return view('user.chefDepartement.calendrier', compact('emprunts'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function calendrierAdmin(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){

             // Requête SQL brute pour récupérer les emprunts avec les informations des utilisateurs et des exemplaires
            $emprunts = DB::table('emprunts')
            ->join('emprunts_exemplaires', 'emprunts.idEmprunt', '=', 'emprunts_exemplaires.idEmpruntMat')
            ->join('exemplaire_materiels', 'emprunts_exemplaires.idExemplaireMat', '=', 'exemplaire_materiels.idExemplaire')
            ->join('users', 'emprunts.idUtilisateur', '=', 'users.id')
            ->join('materiels', 'exemplaire_materiels.idMat', '=', 'materiels.id')
            ->select(
                'emprunts.idEmprunt',
                'emprunts.datePrise',
                'emprunts.dateRetour',
                'users.name as utilisateur',
                'materiels.nom as materiel'
            )
            ->get();

            return view('calendrier.calendrier', compact('emprunts'));
        }
        else{
            return redirect()->route('accueil');
        }
    }
}