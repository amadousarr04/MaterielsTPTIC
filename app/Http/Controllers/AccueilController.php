<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Materiels;
use App\Models\User;
use App\Models\Exemplaire_materiels;
use App\Models\Emprunts;
use App\Models\Emprunts_exemplaires;
use App\Models\Categories;
use App\Models\SourceFinancement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AccueilController extends Controller
{
    public function index()
{

    $materiels = Materiels::paginate(12);

    // Passer les résultats à la vue
    return view('welcome', compact('materiels'));
}





    public function dashbordAdmin(){
        if(Auth::user()->profil === 'administrateur'){

            //-------------------------------------------------------------------

           // Récupérer les données des emprunts, groupées par mois
           $empruntsParMois = Emprunts::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTHNAME(datePrise) as month'),
            DB::raw('YEAR(datePrise) as year')
        )
        ->groupBy('month', 'year')
        ->orderBy(DB::raw('YEAR(datePrise)'))
        ->orderBy(DB::raw('MONTH(datePrise)'))
        ->get();

        // Préparer les labels et les données pour le graphique des emprunts
        $labelsEmprunts = $empruntsParMois->map(function ($item) {
            return $item->month . ' ' . $item->year;
        });

        $dataEmprunts = $empruntsParMois->pluck('count');

        // Récupérer les données des matériels, groupées par mois
        $materielsParMois = Materiels::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTHNAME(created_at) as month'),
            DB::raw('YEAR(created_at) as year')
        )
        ->groupBy('month', 'year')
        ->orderBy(DB::raw('YEAR(created_at)'))
        ->orderBy(DB::raw('MONTH(created_at)'))
        ->get();

        // Préparer les labels et les données pour le graphique des matériels
        $labelsMateriels = $materielsParMois->map(function ($item) {
            return $item->month . ' ' . $item->year;
        });

        $dataMateriels = $materielsParMois->pluck('count');

        // Récupérer les données des emprunts par état
        $empruntsRendus = Emprunts::where('etatEmprunt', 'rendu')->count();
        $empruntsEnAttenteValidation = Emprunts::where('etatEmprunt', 'enAttente')->count();
        $empruntsHorsDelai = Emprunts::where('etatEmprunt', 'horsDelais')->count();
        $empruntsEnCours = Emprunts::where('etatEmprunt', 'enCours')->count();

        // Récupérer les catégories et le nombre de matériels par catégorie
        $categories = Categories::withCount('materiels')->get();
        $labelsCategories = $categories->pluck('nomCat');
        $dataCategories = $categories->pluck('materiels_count');

            $categories = DB::table('categories')->paginate(2);
            $domaines = DB::table('domaines')->paginate(2);
            $sourcefinancement = SourceFinancement::paginate(2);
            $empruntsEnAttentes = Emprunts::where('etatEmprunt', 'enAttente')->paginate(3);
            $empruntsAutres = Emprunts::paginate(10);

            $nbrCategories = $categories->count();
            $nbrDomaines = $domaines->count();

            // Récupérer les données des différents types d'emprunts
            $empruntsRendus = Emprunts::where('etatEmprunt', 'rendu')->count();
            $empruntsEnAttenteValidation = Emprunts::where('etatEmprunt', 'enAttente')->count();
            $empruntsHorsDelai = Emprunts::where('etatEmprunt', 'horsDelais')->count();
            $empruntsEnCours = Emprunts::where('etatEmprunt', 'enCours')->count();


        // Récupérer les utilisateurs
        $utilisateurs = User::all();
        $materiels = Materiels::all();
        $emprunts = Emprunts::all();

        return view('dashboard', compact(
            'labelsEmprunts', 'dataEmprunts',
            'labelsMateriels', 'dataMateriels',
            'materiels', 'emprunts',
            'labelsCategories', 'dataCategories',
            'utilisateurs', 'empruntsEnCours',
            'empruntsHorsDelai','empruntsEnAttenteValidation',
            'empruntsRendus','categories',
            'nbrCategories','domaines','nbrDomaines',
            'sourcefinancement','empruntsEnAttentes','empruntsAutres'
        ));

        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function accueiletu()
    {
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
            $materiels = Materiels::paginate(12);

            $materiels2 = Materiels::orderBy('created_at', 'desc')->paginate(12);
            return view('user.etudiant.accueil', compact('materiels','materiels2'));
        } else {
            return redirect()->route('accueil');
        }
    }



    public function presentation()
    {
            return view('user.etudiant.presentation');
    }


    public function contact()
    {
            return view('user.etudiant.contact');
    }


    public function accueilChefDeDepartement(){
        if(Auth::user()->profil === 'chefDeDepartement'){

           // Récupérer les données des emprunts, groupées par mois
           $empruntsParMois = Emprunts::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTHNAME(datePrise) as month'),
            DB::raw('YEAR(datePrise) as year')
        )
        ->groupBy('month', 'year')
        ->orderBy(DB::raw('YEAR(datePrise)'))
        ->orderBy(DB::raw('MONTH(datePrise)'))
        ->get();

        // Préparer les labels et les données pour le graphique des emprunts
        $labelsEmprunts = $empruntsParMois->map(function ($item) {
            return $item->month . ' ' . $item->year;
        });

        $dataEmprunts = $empruntsParMois->pluck('count');

        // Récupérer les données des matériels, groupées par mois
        $materielsParMois = Materiels::select(
            DB::raw('COUNT(*) as count'),
            DB::raw('MONTHNAME(created_at) as month'),
            DB::raw('YEAR(created_at) as year')
        )
        ->groupBy('month', 'year')
        ->orderBy(DB::raw('YEAR(created_at)'))
        ->orderBy(DB::raw('MONTH(created_at)'))
        ->get();

        // Préparer les labels et les données pour le graphique des matériels
        $labelsMateriels = $materielsParMois->map(function ($item) {
            return $item->month . ' ' . $item->year;
        });

        $dataMateriels = $materielsParMois->pluck('count');

        // Récupérer les données des emprunts par état
        $empruntsRendus = Emprunts::where('etatEmprunt', 'rendu')->count();
        $empruntsEnAttenteValidation = Emprunts::where('etatEmprunt', 'enAttente')->count();
        $empruntsHorsDelai = Emprunts::where('etatEmprunt', 'horsDelais')->count();
        $empruntsEnCours = Emprunts::where('etatEmprunt', 'enCours')->count();

        // Récupérer les catégories et le nombre de matériels par catégorie
        $categories = Categories::withCount('materiels')->get();
        $labelsCategories = $categories->pluck('nomCat');
        $dataCategories = $categories->pluck('materiels_count');

        // Récupérer les utilisateurs
        $utilisateurs = User::all();
        $materiels = Materiels::all();
        $emprunts = Emprunts::all();

        return view('user.chefDepartement.accueil', compact(
            'labelsEmprunts', 'dataEmprunts',
            'materiels', 'emprunts',
            'labelsMateriels', 'dataMateriels',
            'empruntsRendus', 'empruntsEnAttenteValidation', 'empruntsHorsDelai', 'empruntsEnCours',
            'labelsCategories', 'dataCategories', 'utilisateurs'
        ));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function accueilEns(){
        if(Auth::user()->profil === 'enseignant'){
            $materiels = Materiels::paginate(12);

        $materiels2 = Materiels::orderBy('created_at', 'desc')->paginate(12);
        return view('user.enseignant.accueil', compact('materiels','materiels2'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function accesInterdit(){
        return view('accesInterdit');
    }
}