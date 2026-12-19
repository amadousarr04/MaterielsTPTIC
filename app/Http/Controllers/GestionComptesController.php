<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class GestionComptesController extends Controller
{

    public function creerUtilisateur(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            return view('comptes.inscription');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function listerUtilisateur(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $comptes = User::paginate(20);
            return view('comptes.listeCompte', compact('comptes'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function listeUtilisateurs(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){
            $comptes = User::paginate(20);
            return view('user.chefDepartement.listeCompte', compact('comptes'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function supprimerUtilisateur(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){

            $id = request('id');
            $utilisateur = User::find($id);
            $utilisateur->delete();

            return redirect()->route('lister.utilisateur')->with('success', 'Le compte a été supprimé avec succès.');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function enregistrerUtilisateur(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $request->validate([
                'nom' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'motdepasse' => ['required', 'string'],
                'telephone' => ['required', 'string', 'max:255'],
                'profil' => ['required', 'string', 'max:255'],
                'Matriculeoucodepermanent' => ['string', 'max:255', 'unique:'.User::class],
            ]);
            if($user = User::create([
                'name' => $request->nom,
                'email' => $request->email,
                'password' => Hash::make($request->motdepasse),
                'telephone' => '221'.$request->telephone,
                'profil' => $request->profil,
                'etat' => 'valide',
                'Matriculeoucodepermanent' => $request->Matriculeoucodepermanent,
            ])){
                return redirect()->back()->with('success', 'Le compte de '. $request->nom .' a été bien créé avec succès.');
            }
            else{
                return redirect()->back()->with('error', 'La création de compte pour '. $request->nom .' a échoué.');
            }


        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function modifierUtilisateur(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){

            if(null !== request('id')){
                $Matriculeoucodepermanent = request('id');
                $users = DB::table('users')
                ->where('Matriculeoucodepermanent', $Matriculeoucodepermanent)
                ->get();
                return view('comptes.modifierCompte', compact('users'));

            }
            else{
                return redirect()->back();
            }
        }
        else{
            return redirect()->route('accueil');
        }
    }



    public function bloquerUtilisateur()
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {

            if (null !== request('id')) {
                $id = request('id');

                $user = User::findOrFail($id);
                // Mettre à jour l'état de l'utilisateur à "suspendu"
                DB::table('users')->where('id', $id)->update(['etat' => 'suspendu']);

                // Rediriger avec un message de succès
                return redirect()->route('lister.utilisateur')->with('success', 'Le compte de ' . $user->name . ' a été suspendu avec succès.');
            } else {
                return redirect()->back()->with('error', 'ID d\'utilisateur non spécifié.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }


    public function debloquerUtilisateur()
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {

            if (null !== request('id')) {
                $id = request('id');

                $user = User::findOrFail($id);
                // Mettre à jour l'état de l'utilisateur à "valide"
                DB::table('users')->where('id', $id)->update(['etat' => 'valide']);

                // Rediriger avec un message de succès
                return redirect()->route('lister.utilisateur')->with('success', 'Le compte de ' . $user->name . ' a été activé avec succès.');
            } else {
                return redirect()->back()->with('error', 'ID d\'utilisateur non spécifié.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }







    public function rechercherCompte(Request $request)
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            $email = $request->input('email');

            // Vérifier si le champ de recherche n'est pas vide
            if ($email !== '') {
                $compte = DB::table('users')
                    ->where('email', $email)
                    ->first();

                    if(null !== $compte){
                        return view('comptes.profile', compact('compte'));
                    }
                    else{
                        return redirect()->back()->with('error', 'Désolé, nous n\'avons pas trouvé le compte que vous recherchez.');
                    }

                return view('materiels.rechercherMateriel', compact('materiels'));
            } else {
                // Rediriger ou gérer le cas où le champ de recherche est vide
                // Vous pouvez également afficher un message d'erreur à l'utilisateur
                return redirect()->route('liste.materiels')->with('error', 'Veuillez entrer un terme de recherche.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }






    public function detailsUtilisateur(Request $request)
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement') {
            $idUtilisateur = $request->idUtilisateur;

            // Vérifier si le champ de recherche n'est pas vide
            if ($idUtilisateur !== '') {
                $compte = DB::table('users')
                    ->where('id', $idUtilisateur)
                    ->first();

                    if(null !== $compte){
                        return view('user.chefDepartement.profile', compact('compte'));
                    }
                    else{
                        return redirect()->back()->with('error', 'Désolé, nous n\'avons pas trouvé le compte que vous recherchez.');
                    }

                return view('materiels.rechercherMateriel', compact('materiels'));
            } else {
                // Rediriger ou gérer le cas où le champ de recherche est vide
                // Vous pouvez également afficher un message d'erreur à l'utilisateur
                return redirect()->route('liste.materiels')->with('error', 'Veuillez entrer un terme de recherche.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }




    public function enregistrerModificationUtilisateur(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $request->validate([
                'nom' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
                'motdepasse' => ['nullable', 'string'], // Vous pouvez laisser le mot de passe vide s'il ne doit pas être modifié
                'telephone' => ['required', 'string', 'max:255'],
                'profil' => ['required', 'string', 'max:255'],
                'Matriculeoucodepermanent' => ['string', 'max:255'],
            ]);

            // Récupérer l'utilisateur à modifier
            $user = User::findOrFail($request->id);

            // Mettre à jour les informations de l'utilisateur
            $user->name = $request->nom;
            $user->email = $request->email;
            $user->telephone = $request->telephone;
            $user->profil = $request->profil;
            $user->Matriculeoucodepermanent = $request->Matriculeoucodepermanent;

            // Mettre à jour le mot de passe s'il a été fourni
            if ($request->filled('motdepasse')) {
                $user->password = Hash::make($request->motdepasse);
            }

            // Enregistrer les modifications
            if ($user->save()) {
                return redirect()->route('lister.utilisateur')->with('success', 'Les informations de l\'utilisateur ont été mises à jour avec succès.');
            } else {
                return redirect()->back()->with('error', 'Les informations de l\'utilisateur n\'ont pas été mises à jour.');
            }
        }
        else{
            return redirect()->route('accueil');
        }
    }


}