<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Materiels;
use Illuminate\Support\Facades\Mail;
use App\Mail\AlertRetour;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Emprunts;
use Illuminate\Support\Facades\DB;
use App\Models\Emprunts_exemplaires;
use App\Models\MaterielSuggeres;
use App\Models\Exemplaire_materiels;

class GestionEmpruntsController extends Controller
{
    public function index(){
        return view('emprunts.accueilGestionEmprunts');
    }


    public function materielsPlusEmprunter()
    {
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

        return view('user.chefDepartement.materielsPlusEmprunter', ['data' => $data]);
    }


    public function ajouterEmprunt(){
        return view('emprunts.ajouterEmprunt');
    }


    public function listeEmprunt(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){

            $emprunts = Emprunts::orderBy('updated_at', 'DESC')->paginate(30);
            return view('emprunts.listeEmprunts', compact('emprunts'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function listeEmprunts(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){

            $emprunts = Emprunts::paginate(10);
            return view('user.chefDepartement.listeEmprunt', compact('emprunts'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function validerRetourEmprunt()
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            $idEmprunt = request('idEmprunt');
            $idExemplaire = request('idExemplaire');

            // Vérifier si les paramètres existent
            if (!$idEmprunt || !$idExemplaire) {
                return redirect()->back()->with('error', 'Paramètres manquants.');
            }

            // Utiliser une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                // Mettre à jour l'état de l'emprunt à "rendu"
                DB::table('emprunts')->where('idEmprunt', $idEmprunt)->update(['etatEmprunt' => 'rendu']);

                // Mettre à jour l'état de l'exemplaire de matériel à "disponible"
                DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => 'disponible']);

                // Confirmer la transaction
                DB::commit();

                return redirect()->route('liste.emprunt')->with('success', 'Le retour de l\'emprunt ' . $idEmprunt . ' a été validé avec succès.');
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                DB::rollback();

                return redirect()->route('liste.emprunt')->with('error', 'Une erreur s\'est produite lors de la validation du retour de l\'emprunt : ' . $e->getMessage());
            }
        }
        else {
            return redirect()->route('accueil')->with('error', 'Accès non autorisé.');
        }
    }



    public function validerEmprunt()
    {
        // Vérifier si l'utilisateur est authentifié et a le profil administrateur
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer les paramètres de la requête
            $idEmprunt = request('idEmprunt');
            $idExemplaire = request('idExemplaire');

            // Vérifier si les paramètres existent
            if (!$idEmprunt || !$idExemplaire) {
                return redirect()->back()->with('error', 'Paramètres manquants.');
            }

            // Utiliser une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                // Récupérer l'emprunt par son ID et vérifier s'il existe
                $emprunt = DB::table('emprunts')->where('idEmprunt', $idEmprunt)->first();

                if (!$emprunt) {
                    throw new \Exception('L\'emprunt n\'existe pas.');
                }

                // Vérifier si l'emprunt est en attente
                if ($emprunt->etatEmprunt !== 'enAttente') {
                    throw new \Exception('L\'emprunt n\'est pas en attente.');
                }

                // Mettre à jour l'état de l'emprunt à "enCours"
                DB::table('emprunts')->where('idEmprunt', $idEmprunt)->update(['etatEmprunt' => 'enAttentePrise']);
                // DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => 'disponible']);

                // Confirmer la transaction
                DB::commit();

                $emprunt = Emprunts::where('idEmprunt', $idEmprunt)->first();
                $user = User::find($emprunt->idUtilisateur);
                $message = 'Votre emprunt avec l\'ID ' . $idEmprunt . ' a été bien valider. Nous vous prions de bien vouloir consulter votre boite mail de temps en temps pour plus d\'informations. Merci d\'avoir utiliser notre application. Coordialement Département TIC UADB';
                Mail::send(new AlertRetour($message, $user->email));

                return redirect()->route('liste.emprunt')->with('success', 'L\'emprunt a été validé avec succès.');
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                DB::rollback();
                return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la validation de l\'emprunt : ' . $e->getMessage());
            }
        } else {
            return redirect()->route('accueil')->with('error', 'Accès non autorisé.');
        }
    }


    public function validerEmpruntDateChanger(Request $request)
    {
        // Vérifier si l'utilisateur est authentifié et a le profil administrateur
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer les paramètres de la requête
            $idEmprunt = $request->idEmprunt;
            $dateRetour = $request->dateRetour . ' ' . $request->heureRetour;

            // Vérifier si les paramètres existent
            if (!$idEmprunt) {
                return redirect()->back()->with('error', 'Paramètres manquants.');
            }

            // Utiliser une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                // Récupérer l'emprunt par son ID et vérifier s'il existe
                $emprunt = DB::table('emprunts')->where('idEmprunt', $idEmprunt)->first();

                if (!$emprunt) {
                    throw new \Exception('L\'emprunt n\'existe pas.');
                }

                // Vérifier si l'emprunt est en attente
                if ($emprunt->etatEmprunt !== 'enAttente') {
                    throw new \Exception('L\'emprunt n\'est pas en attente.');
                }

                // Mettre à jour l'état de l'emprunt à "enCours"
                DB::table('emprunts')
                ->where('idEmprunt', $idEmprunt)
                ->update([
                    'etatEmprunt' => 'enAttentePrise',
                    'dateRetour' => $dateRetour,
                ]);
                // DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => 'disponible']);

                // Confirmer la transaction
                DB::commit();

                $emprunt = Emprunts::where('idEmprunt', $idEmprunt)->first();
                $user = User::find($emprunt->idUtilisateur);

                $message = 'Salut. La date de retour de votre emprunt avec l\'ID ' . $idEmprunt . ' a été modifiée. Nous vous proposons une nouvelle date de retour qui est le : ' . $request->dateRetour . ' à ' . $request->heureRetour .' à cause de la limitation des durées maximales des emprunts pour chaque matériel. Merci d\'avoir utiliser notre application. Coordialement Département TIC UADB';
                Mail::send(new AlertRetour($message, $user->email));

                return redirect()->route('liste.emprunt')->with('success', 'L\'emprunt a été validé avec succès. Et l\'envoie du message a bien réussit.');
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                DB::rollback();
                return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la validation de l\'emprunt : ' . $e->getMessage());
            }
        } else {
            return redirect()->route('accueil')->with('error', 'Accès non autorisé.');
        }
    }


    public function validerPriseEmprunt()
    {
        // Vérifier si l'utilisateur est authentifié et a le profil administrateur
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer les paramètres de la requête
            $idEmprunt = request('idEmprunt');
            $idExemplaire = request('idExemplaire');

            // Vérifier si les paramètres existent
            if (!$idEmprunt || !$idExemplaire) {
                return redirect()->back()->with('error', 'Paramètres manquants.');
            }

            // Utiliser une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                // Récupérer l'emprunt par son ID et vérifier s'il existe
                $emprunt = DB::table('emprunts')->where('idEmprunt', $idEmprunt)->first();

                if (!$emprunt) {
                    throw new \Exception('L\'emprunt n\'existe pas.');
                }

                // Vérifier si l'emprunt est en attente
                if ($emprunt->etatEmprunt !== 'enAttentePrise') {
                    throw new \Exception('L\'emprunt n\'est pas en attente.');
                }

                // Mettre à jour l'état de l'emprunt à "enCours"
                DB::table('emprunts')->where('idEmprunt', $idEmprunt)->update(['etatEmprunt' => 'enCours']);
                // DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => 'disponible']);

                // Confirmer la transaction
                DB::commit();

                return redirect()->route('liste.emprunt')->with('success', 'L\'emprunt a été validé avec succès.');
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                DB::rollback();
                return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la validation de l\'emprunt : ' . $e->getMessage());
            }
        } else {
            return redirect()->route('accueil')->with('error', 'Accès non autorisé.');
        }
    }

    public function annulerEmprunt()
    {
        // Vérifier si l'utilisateur est authentifié et a le profil administrateur
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
            // Récupérer les paramètres de la requête
            $idEmprunt = request('idEmprunt');
            $idExemplaire = request('idExemplaire');

            // Vérifier si les paramètres existent
            if (!$idEmprunt || !$idExemplaire) {
                return redirect()->back()->with('error', 'Paramètres manquants.');
            }

            // Utiliser une transaction pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                // Récupérer l'emprunt par son ID et vérifier s'il existe
                $emprunt = DB::table('emprunts')->where('idEmprunt', $idEmprunt)->first();

                if (!$emprunt) {
                    throw new \Exception('L\'emprunt n\'existe pas.');
                }

                // Vérifier si l'emprunt est en attente
                if ($emprunt->etatEmprunt !== 'enAttente') {
                    throw new \Exception('L\'emprunt n\'est pas en attente.');
                }

                // Mettre à jour l'état de l'emprunt à "enCours"
                DB::table('emprunts')->where('idEmprunt', $idEmprunt)->update(['etatEmprunt' => 'annuler']);
                // DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => 'disponible']);

                // Confirmer la transaction
                DB::commit();

                return redirect()->route('listeEmpruntsEtudiant')->with('success', 'L\'emprunt a été annulé avec succès.');
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                DB::rollback();
                return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la validation de l\'emprunt : ' . $e->getMessage());
            }
        } else {
            return redirect()->route('accueil')->with('error', 'Accès non autorisé.');
        }
    }




    public function detailsEmprunt(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $id = request('id');

            $emprunt = DB::table('emprunts')
            ->join('emprunts_exemplaires', 'emprunts.idEmprunt', '=', 'emprunts_exemplaires.idEmpruntMat')
            ->where('emprunts.idEmprunt', $id)
            ->get(['emprunts.*','emprunts_exemplaires.idExemplaireMat'])->first();

            if (!$emprunt) {
                return redirect()->route('accueil')->with('error', 'L\'emprunt spécifié n\'existe pas.');
            }

            $materiel = Exemplaire_materiels::where('idExemplaire', $emprunt->idExemplaireMat)->first();
            return view('emprunts.detailsEmprunt', compact('emprunt','materiel'));
        }
        else{
            return redirect()->route('accueil');
        }
    }




    public function detailsEmpruntcdd(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){
            $id = request('id');

            $emprunt = DB::table('emprunts')
            ->join('emprunts_exemplaires', 'emprunts.idEmprunt', '=', 'emprunts_exemplaires.idEmpruntMat')
            ->where('emprunts.idEmprunt', $id)
            ->get(['emprunts.*','emprunts_exemplaires.idExemplaireMat'])->first();

            if (!$emprunt) {
                return redirect()->route('accueil')->with('error', 'L\'emprunt spécifié n\'existe pas.');
            }

            $materiel = Exemplaire_materiels::where('idExemplaire', $emprunt->idExemplaireMat)->first();
            return view('user.chefDepartement.detailsEmprunt', compact('emprunt','materiel'));
        }
        else{
            return redirect()->route('accueil');
        }
    }



    public function detailsEmpruntEtudiant(){
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
            $id = request('id');

            $emprunt = DB::table('emprunts')
            ->join('emprunts_exemplaires', 'emprunts.idEmprunt', '=', 'emprunts_exemplaires.idEmpruntMat')
            ->where('emprunts.idEmprunt', $id)
            ->get(['emprunts.*','emprunts_exemplaires.idExemplaireMat'])->first();

            if (!$emprunt) {
                return redirect()->route('accueil')->with('error', 'L\'emprunt spécifié n\'existe pas.');
            }

            $materiel = Exemplaire_materiels::where('idExemplaire', $emprunt->idExemplaireMat)->first();
            return view('user.etudiant.detailsEmprunt', compact('emprunt','materiel'));
        }
        else{
            return redirect()->route('accueil');
        }
    }



    public function rechercherEmpruntUtilisateur(Request $request)
    {
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
            $idEmprunt = $request->input('idEmprunt');

            // Vérifier si le champ de recherche n'est pas vide
            if ($idEmprunt !== '') {
                if(
                        $emprunt = DB::table('emprunts')
                        ->where('idEmprunt', $idEmprunt)
                        ->where('idUtilisateur',Auth::user()->id)
                        ->first()){

                        $emprunts_exemplaires = DB::table('emprunts_exemplaires')
                        ->where('idEmpruntMat', $idEmprunt)
                        ->first();

                        $materiel = Exemplaire_materiels::where('idExemplaire', $emprunts_exemplaires->idExemplaireMat)->first();

                        if(null !== $emprunt){
                            return view('user.etudiant.detailsEmprunt', compact('emprunt','materiel'));
                        }
                        else{
                            return redirect()->route('rechercheMaterielUtilisateur')->with('error', 'Désolé, nous n\'avons pas trouvé le matériel que vous recherchez.');
                        }
                }else{
                    return redirect()->back()->with('error', 'Désolé, nous n\'avons pas trouvé l\'emprunt que vous recherchez. Verifiez l\'ID de l\'emprunt que vous avez saisie.');
                }
            } else {
                // Rediriger ou gérer le cas où le champ de recherche est vide
                // Vous pouvez également afficher un message d'erreur à l'utilisateur
                return redirect()->back()->with('error', 'Veuillez entrer un terme de recherche.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }

    public function rechercherEmpruntAdmin(Request $request)
    {
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'administrateur' )) {
            $idEmprunt = $request->input('idEmprunt');

            // Vérifier si le champ de recherche n'est pas vide
            if ($idEmprunt !== '') {
                if(
                        $emprunt = DB::table('emprunts')
                        ->where('idEmprunt', $idEmprunt)
                        ->first()){

                        $emprunts_exemplaires = DB::table('emprunts_exemplaires')
                        ->where('idEmpruntMat', $idEmprunt)
                        ->first();

                        $materiel = Exemplaire_materiels::where('idExemplaire', $emprunts_exemplaires->idExemplaireMat)->first();

                        if(null !== $emprunt){
                            return view('emprunts.detailsEmprunt', compact('emprunt','materiel'));
                        }
                        else{
                            return redirect()->back()->with('error', 'Désolé, nous n\'avons pas trouvé le matériel que vous recherchez.');
                        }
                }else{
                    return redirect()->back()->with('error', 'Désolé, nous n\'avons pas trouvé l\'emprunt que vous recherchez. Verifiez l\'ID de l\'emprunt que vous avez saisie.');
                }
            } else {
                // Rediriger ou gérer le cas où le champ de recherche est vide
                // Vous pouvez également afficher un message d'erreur à l'utilisateur
                return redirect()->back()->with('error', 'Veuillez entrer un terme de recherche.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }



// -------------------------------------------------------------------------------------------------------------------------
public function passerEmprunt(Request $request)
{
    if (Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
        // Validation des données du formulaire
        $request->validate([
            'datePrise' => 'required|date',
            'heurePrise' => 'required',
            'dateRetour' => 'required|date',
            'heureRetour' => 'required',
            'quantite' => 'required|integer|min:1|max:99',
        ]);

        $datePrise = $request->datePrise . ' ' . $request->heurePrise;
        $dateRetour = $request->dateRetour . ' ' . $request->heureRetour;

        // Vérifier la disponibilité des exemplaires pour la période spécifiée
        $exemplairesDisponibles = DB::table('exemplaire_materiels as em')
            ->where('em.idMat', $request->idMateriel)
            ->where('em.etatMateriel', 'disponible')
            ->whereNotExists(function ($query) use ($datePrise, $dateRetour) {
                $query->select(DB::raw(1))
                    ->from('emprunts as e')
                    ->join('emprunts_exemplaires as ee', 'e.idEmprunt', '=', 'ee.idEmpruntMat')
                    ->whereColumn('ee.idExemplaireMat', 'em.idExemplaire')
                    ->where(function ($query) use ($datePrise, $dateRetour) {
                        $query->where('e.datePrise', '<=', $dateRetour)
                            ->where('e.dateRetour', '>=', $datePrise);
                    });
            })
            ->limit($request->quantite)
            ->get();

        if ($exemplairesDisponibles->isNotEmpty()) {
            // Générer un identifiant unique pour l'emprunt
            $dateTimeNow = Carbon::now()->format('YmdHis'); // Format: YYYYMMDDHHMMSS
            $idEmprunt = 'EMP' . $dateTimeNow;

            // Utilisation d'une transaction de base de données pour garantir l'intégrité des données
            DB::beginTransaction();

            try {
                // Créer un nouvel emprunt
                $emprunt = new Emprunts();
                $emprunt->datePrise = $datePrise;
                $emprunt->dateRetour = $dateRetour;
                $emprunt->idUtilisateur = Auth::user()->id;
                $emprunt->idEmprunt = $idEmprunt;
                $emprunt->etatEmprunt = 'enAttente';
                $emprunt->save();

                // Enregistrer les emprunts d'exemplaires
                foreach ($exemplairesDisponibles as $exemplaire) {
                    $empruntExemplaire = new Emprunts_exemplaires();
                    $empruntExemplaire->idEmpruntMat = $idEmprunt;
                    $empruntExemplaire->idExemplaireMat = $exemplaire->idExemplaire;
                    $empruntExemplaire->save();
                }

                // Valider et terminer la transaction
                DB::commit();

                return redirect()->back()->with('success', 'L\'emprunt a été effectué avec succès. Veuillez consulter votre boite mail de temps en temps pour rester informer. Merci pour la compréhension.');
            } catch (\Exception $e) {
                // Annuler la transaction en cas d'erreur
                DB::rollback();

                return redirect()->back()->with('erreur', 'Une erreur s\'est produite lors de l\'emprunt : ' . $e->getMessage());
            }
        } else {
            return $this->redirectWithError();
        }
    } else {
        return redirect()->route('accueil');
    }
}

private function redirectWithError()
{
    if (Auth::check() && isset(Auth::user()->profil)) {
        if (Auth::user()->profil === 'etudiant') {
            return redirect()->back()->with('erreur', 'Désolé, ce matériel est déja emprunté par un autre utilisateur pour votre période d\'emprunt saisie.');
        } elseif (Auth::user()->profil === 'enseignant') {
            return redirect()->back()->with('erreur', 'Désolé, ce matériel est déja emprunté par un autre utilisateur pour votre période d\'emprunt saisie.');
        }
    }
}
// -------------------------------------------------------------------------------------------------------------------------

public function suggestionMateriel(Request $request)
        {
            if (Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
                // Validation des données du formulaire
                $request->validate([
                    'suggestion' => 'required|string',
                ]);

                $materielSuggeres = new MaterielSuggeres();
                $materielSuggeres->nomMateriel = $request->suggestion; // Utilisation correcte de l'affectation
                $materielSuggeres->idUtilisateur = Auth::user()->id; // Utilisation correcte de l'affectation
                $materielSuggeres->save(); // Sauvegarde de l'objet en base de données

                return redirect()->back()->with('success', 'L\'envoi de votre suggestion de matériel a été effectué avec succès.');
            } else {
                return redirect()->route('accueil');
            }
        }



}