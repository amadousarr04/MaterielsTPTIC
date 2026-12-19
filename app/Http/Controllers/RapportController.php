<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Materiels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Emprunts;
use Illuminate\Support\Str;
use App\Models\Emprunts_exemplaires;
use App\Models\MaterielSuggeres;
use App\Models\Exemplaire_materiels;
use PDF;

class RapportController extends Controller
{

    public function RapportInventaireMateriel(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){
            $materiels = Materiels::all();

            $pdf = PDF::loadView('user.chefDepartement.rapports.inventaire', compact('materiels'));

            return $pdf->download('rapport_inventaire.pdf');
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function genererPDFMaterielsDefaillants(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){
            // Récupérer les matériels défaillants
            $materielsDefaillants = Exemplaire_materiels::where('etatMateriel', 'defaillant')->get();

            // Générer le PDF
            $pdf = PDF::loadView('user.chefDepartement.rapports.materiels-defaillants-pdf', compact('materielsDefaillants'));

            // Télécharger le fichier PDF
            return $pdf->download('rapport-materiels-defaillants.pdf');
        }
        else{
            return redirect()->route('accueil');
        }
    }




    public function materielsPlusEmpruntes(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){

          // Récupérer les 10 matériels les plus empruntés en s'appuyant sur les exemplaires de matériels
          $topEmprunts = Emprunts_exemplaires::join('exemplaire_materiels', 'emprunts_exemplaires.idExemplaireMat', '=', 'exemplaire_materiels.idExemplaire')
          ->select(
              'exemplaire_materiels.idMat',
              DB::raw('COUNT(*) as totalEmprunts')
          )
          ->groupBy('exemplaire_materiels.idMat')
          ->orderBy('totalEmprunts', 'desc')
          ->limit(10) // Limiter aux 10 matériels les plus empruntés
          ->get();

      // Récupérer les noms des matériels
      $materiels = Materiels::whereIn('id', $topEmprunts->pluck('idMat'))->get()->keyBy('id');

      // Préparer les données pour la vue
      $data = $topEmprunts->map(function ($item) use ($materiels) {
          if (isset($materiels[$item->idMat])) {
              return [
                  'nom' => $materiels[$item->idMat]->nom,
                  'totalEmprunts' => $item->totalEmprunts,
              ];
          } else {
              return [
                  'nom' => 'Nom non disponible',
                  'totalEmprunts' => $item->totalEmprunts,
              ];
          }
      });

        $pdf = PDF::loadView('user.chefDepartement.rapports.materiels-plus-empruntes', compact('data'));

        return $pdf->download('materiels_Plus_Empruntes.pdf');
        }
        else{
            return redirect()->route('accueil');
        }
    }




    public function genererPDFMaterielsSuggerer(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){

          // Récupérer les 10 matériels les plus empruntés en s'appuyant sur les exemplaires de matériels
          $materiels = MaterielSuggeres::paginate(30);

        $pdf = PDF::loadView('user.chefDepartement.rapports.materiels-suggeres', compact('materiels'));

        return $pdf->download('rapport_materiels_suggérés.pdf');
        }
        else{
            return redirect()->route('accueil');
        }
    }

}