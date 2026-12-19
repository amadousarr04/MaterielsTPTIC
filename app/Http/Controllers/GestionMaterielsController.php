<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materiels;
use App\Models\SourceFinancement;
use App\Models\Exemplaire_materiels;
use App\Models\Categories;
use App\Models\Domaines;
use App\Models\MaterielSuggeres;
use App\Models\Emprunts;
use Carbon\Carbon;
use PDF;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GestionMaterielsController extends Controller
{
    public function listeMateriels(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){

            // Rejoindre les tables materiels et categories et filtrer par ID de catégorie
            $materiels = Materiels::paginate(20);

            return view('materiels.listeMateriels', compact('materiels'));
        } else {
            return redirect()->route('accueil');
        }
    }

    public function ajoutMateriels(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $categories = Categories::all();
            $domaines = Domaines::all();
            $sourceFinancements = SourceFinancement::all();
            return view('materiels.ajoutMateriels', compact('categories','domaines','sourceFinancements'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function detailsMateriel(Request $request)
{
    if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
        $id = request('idMat');

        // Récupérer les informations du matériel avec l'ID spécifié
        $materiel = DB::table('materiels')
            ->join('categories', 'materiels.idCat', '=', 'categories.id')
            ->where('materiels.id', $id)
            ->get(['materiels.*','categories.nomCat'])->first();
        if($materiel) {
            // Récupérer la catégorie du matériel
            $categorie = $materiel->idCat;

            // Récupérer les matériels de la même catégorie
            $matérielsMemeCatégorie = DB::table('materiels')
            ->join('categories', 'materiels.idCat', '=', 'categories.id')
            ->where('idCat', $categorie)
            ->select('materiels.*', 'categories.nomCat')
            ->paginate(4);

            // Récupérer la quantité disponible
            $quantiteDispo = DB::table('exemplaire_materiels')
                ->where('idMat', $id)
                ->where('etatMateriel', 'disponible')
                ->count('idExemplaire'); // Somme des quantités des matériels disponibles

            return view('materiels.detailsMateriel', compact('materiel', 'matérielsMemeCatégorie', 'quantiteDispo','categorie'));
        } else {
            return redirect()->back()->with('error', 'Matériel non trouvé.');
        }
    } else {
        return redirect()->route('accueil');
    }
}



    public function listeEmpruntsEtudiant(){
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
            $emprunts = Emprunts::where('idUtilisateur',Auth::user()->id)->paginate(30);
            return view('user.etudiant.listeEmpruntsEtudiant', compact('emprunts'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function tousMateriels(){
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {

            $materiels = Materiels::paginate(20);
            return view('user.etudiant.tousMateriels', compact('materiels'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function inventaireMateriels(){
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'chefDeDepartement')) {

            $materiels = Materiels::paginate(20);
            return view('user.chefDepartement.inventaireMateriels', compact('materiels'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function materielsSuggerer(){
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'chefDeDepartement')) {

            $materiels = MaterielSuggeres::all();
            return view('user.chefDepartement.materielsSuggerer', compact('materiels'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function listeMaterielsParCategorie(Request $request){
        $categorie = $request->idCategorie;
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {

            $materiels = Materiels::where('idCat',$categorie)->paginate(20);
            return view('user.etudiant.tousMateriels', compact('materiels'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function modifierMateriels(){
        $id = request('id');
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){

            $materiels = DB::table('materiels')->where('id', $id)->get();
            return view('materiels.modifierMateriels', compact('materiels'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function supprimerMateriels(){
        $id = request('id');
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            // Trouver le matériel à supprimer par son identifiant
            $materiel = Materiels::find($id);

            if ($materiel) {
                // Supprimer l'image associée au matériel
                if (File::exists(public_path($materiel->photo))) {
                    File::delete(public_path($materiel->photo));
                }

                // Supprimer le matériel de la base de données
                $materiel->delete();

                // Rediriger vers la page listeMateriels avec un message de succès ou autre
                return redirect()->back()->with('succesSuppression', 'Le matériel a été supprimé avec succès.');
            } else {
                // Le matériel n'existe pas
                return redirect()->back()->with('erreur', 'Le matériel que vous essayez de supprimer n\'existe pas.');
            }
        } else {
            return redirect()->route('accueil');
        }
    }

    public function materielsCommandes(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            return view('materiels.gestionMaterielsCommandes');
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function materielDefaillant(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            return view('materiels.materielsReperetionMaintenance');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function materielsDeffaillants(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'chefDeDepartement'){
            $materielsDefaillants = Exemplaire_materiels::where('etatMateriel', 'defaillant')->paginate(10);
            return view('user.chefDepartement.materielsDeffaillants', compact('materielsDefaillants'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function ajoutMaterielDefaillant(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            // Valider les données du formulaire
            $request->validate([
                'idExemplaire' => 'required|string',
            ]);

            // Mettre à jour l'état de l'exemplaire de matériel
            $idExemplaire = $request->idExemplaire;
            $nouvelEtat = 'defaillant';

            // Vérifier si l'ID de l'exemplaire existe
            $exemplaire = DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->first();

            if (!$exemplaire) {
                return redirect()->back()->with('error', 'L\'ID de l\'exemplaire de matériel est invalide.');
            }

            // Mettre à jour l'état de l'exemplaire de matériel
            DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => $nouvelEtat]);

            return redirect()->route('materiels.reparationMaintenance')->with('success', 'L\'état du matériel a été mis à jour avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }



    public function reparerMaterielDefaillant(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            // Valider les données du formulaire
            $request->validate([
                'idExemplaire' => 'required|exists:exemplaire_materiels,idExemplaire',
            ]);

            // Mettre à jour l'état de l'exemplaire de matériel
            $idExemplaire = $request->idExemplaire;
            $nouvelEtat = 'disponible';

            DB::table('exemplaire_materiels')->where('idExemplaire', $idExemplaire)->update(['etatMateriel' => $nouvelEtat]);

            return redirect()->route('materiels.reparationMaintenance')->with('success', 'L\'état du matériel a été mis à jour avec succès.');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function reparationMaintenance()
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            $materielsDefaillants = Exemplaire_materiels::where('etatMateriel', 'defaillant')->get();

            // Déboguer pour vérifier les résultats de la requête
            // dd($materielsDefaillants->id);

            return view('materiels.materielsReperetionMaintenance', compact('materielsDefaillants'));
        } else {
            return redirect()->route('accueil');
        }
    }



    public function rechercherMateriels(Request $request)
    {
        if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            $nomMateriel = $request->input('nomMateriel');

            // Vérifier si le champ de recherche n'est pas vide
            if ($nomMateriel !== '') {
                $materiels = DB::table('materiels')
                    ->join('categories', 'materiels.idCat', '=', 'categories.id')
                    ->select('materiels.*', 'categories.nomCat as nomCategorie')
                    ->where('materiels.nom', 'like', '%' . $nomMateriel . '%')
                    ->get();

                    if($materiels->count() >0){
                        return view('materiels.rechercherMateriel', compact('materiels'));
                    }
                    else{
                        return redirect()->route('liste.materiels')->with('error', 'Désolé, nous n\'avons pas trouvé le matériel que vous recherchez.');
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


    public function rechercherMaterielsUtilisateur(Request $request)
    {
        if(Auth::check() && isset(Auth::user()->profil) && (Auth::user()->profil === 'etudiant' || Auth::user()->profil === 'enseignant')) {
            $nomMateriel = $request->input('nomMateriel');

            // Vérifier si le champ de recherche n'est pas vide
            if ($nomMateriel !== '') {
                if(
                    $materiels = DB::table('materiels')
                    ->join('categories', 'materiels.idCat', '=', 'categories.id')
                    ->select('materiels.*', 'categories.nomCat as nomCategorie')
                    ->where('materiels.nom', 'like', '%' . $nomMateriel . '%')
                    ->get()){

                        if($materiels->count() >0){
                            return view('user.etudiant.rechercherMateriel', compact('materiels'));
                        }
                        else{
                            return redirect()->route('rechercheMaterielUtilisateur')->with('error', 'Désolé, nous n\'avons pas trouvé le matériel que vous recherchez.');
                        }
                }else{
                    return redirect()->back()->with('error', 'Désolé, nous n\'avons pas trouvé le matériel que vous recherchez.');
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



    public function indexRecherche(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            return view('materiels.listeMateriels');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function listeCategories(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $categories = DB::table('categories')->get();
            return view('materiels.listerCategorie', compact('categories'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function versModifierCategories(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $idCategories = $request->input('idCat');
            $categories = DB::table('categories')
            ->where('id' , $idCategories)
            ->first();

            return view('materiels.modifierCategorie', compact('categories'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function versModifierSourceFinancement(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $idSource = $request->input('idSource');
            $SourceFinancement = SourceFinancement::find($idSource);

            return view('materiels.modificationSource', compact('SourceFinancement'));
        }
        else{
            return redirect()->route('accueil');
        }
    }

    public function listeDomaines(){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $domaines = DB::table('domaines')->get();
            return view('materiels.listerDomaine', compact('domaines'));
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function ajouterDomaines(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $domaines = new Domaines();
            $domaines->nomDomaine = $request->nomDom;
            $domaines->save();
            return redirect()->route('listeDomaines.materiels')->with('success', 'Domaine ajouté avec succès.');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function ajouterSourceFinancement(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $SourceFinancement = new SourceFinancement();
            $SourceFinancement->libelle = $request->nomSource;
            $SourceFinancement->save();
            return redirect()->route('liste.sourceFinancement')->with('success', 'Domaine ajouté avec succès.');
        }
        else{
            return redirect()->route('accueil');
        }
    }


    public function ajouterCategories(Request $request){
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur'){
            $categories = new categories();
            $categories->nomCat = $request->nomCat;
            $categories->save();
            return redirect()->route('listeCategories.materiels')->with('success', 'Catégorie ajoutée avec succès.');
        }
        else{
            return redirect()->route('accueil');
        }
    }



    public function supprimerCategorie(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID de la catégorie à supprimer
            $idCategorie = $request->input('idCat');

            // Récupérer la catégorie à partir de l'ID et la supprimer
            $categorie = Categories::findOrFail($idCategorie);
            $categorie->delete();

            return redirect()->route('listeCategories.materiels')->with('success', 'Catégorie supprimée avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }


    public function supprimerDomaine(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID de la catégorie à supprimer
            $domaines = $request->input('idDom');

            // Récupérer la catégorie à partir de l'ID et la supprimer
            $domaines = Domaines::findOrFail($domaines);
            $domaines->delete();

            return redirect()->route('listeDomaines.materiels')->with('success', 'Domaine supprimé avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }


    public function supprimerSourceFinancement(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID de la catégorie à supprimer
            $idSource = $request->input('idSource');

            // Récupérer la catégorie à partir de l'ID et la supprimer
            $SourceFinancement = SourceFinancement::findOrFail($idSource);
            $SourceFinancement->delete();

            return redirect()->route('liste.sourceFinancement')->with('success', 'Source de financement supprimée avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }


    public function versModifierDomaines(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID
            $domaines = $request->input('idDom');
            $domaines = DB::table('domaines')->where('id', $domaines)->first();
            return view('materiels.modifierDomaine' , compact('domaines'));

        } else {
            return redirect()->route('accueil');
        }
    }


    public function listeSourceFinancement() {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {

            $sourceFinancements = SourceFinancement::all();
            return view('materiels.listeSourceFinancement' , compact('sourceFinancements'));

        } else {
            return redirect()->route('accueil');
        }
    }



    public function modifierCategories(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID de la catégorie à modifier
            $idCategorie = $request->input('idCat');

            // Récupérer la catégorie à partir de l'ID
            $categorie = categories::findOrFail($idCategorie);

            // Modifier les attributs de la catégorie
            $categorie->nomCat = $request->input('nomCat');

            // Enregistrer les modifications
            $categorie->save();

            return redirect()->route('listerCategories.materiels')->with('success', 'Catégorie modifiée avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }


    public function modifierSourceFinancement(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID de la catégorie à modifier
            $idSource = $request->input('idSource');

            // Récupérer la catégorie à partir de l'ID
            $SourceFinancement = SourceFinancement::findOrFail($idSource);

            // Modifier les attributs de la catégorie
            $SourceFinancement->libelle = $request->input('libelle');

            // Enregistrer les modifications
            $SourceFinancement->save();

            return redirect()->route('liste.sourceFinancement')->with('success', 'La souce de financement a été modifiée avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }



    public function modifierDomaines(Request $request) {
        if(Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
            // Récupérer l'ID de la catégorie à modifier
            $domaine = $request->input('idDom');

            // Récupérer la catégorie à partir de l'ID
            $domaine = Domaines::findOrFail($domaine);

            // Modifier les attributs de la catégorie
            $domaine->nomDomaine = $request->input('nomDom');

            // Enregistrer les modifications
            $domaine->save();
            return redirect()->route('listeDomaines.materiels')->with('success', 'Domaine modifié avec succès.');
        } else {
            return redirect()->route('accueil');
        }
    }



    public function modifierMateriel(Request $request)
{
    $id = $request->id;
    $materiel = Materiels::find($id);

    if($materiel->quantite > $request->quantité){
        return redirect()->back()->with('erreur', 'Désolé. Vous avez saisie un quantité de matériel inférieur à celle qui est dans la base de données');
    }

    if (!$materiel) {
        return redirect()->back()->with('erreur', 'Le matériel à mettre à jour n\'a pas été trouvé.');
    }

    // Valider les entrées utilisateur (par exemple, vérifier que la quantité est positive)

    // Mettre à jour les champs du matériel
    $materiel->nom = $request->nomMat;
    $materiel->idCat = $request->categorie_id;
    $materiel->quantite = $request->quantite;

    // Gérer la photo
    if ($request->hasFile('photo')) {
        $photo = $request->file('photo');
        $nomFichier = hash('sha1', time()) . '.' . $photo->getClientOriginalExtension();
        $chemin = "assets/images/uploaded";

        if ($photo->move($chemin, $nomFichier)) {
            // Supprimer l'ancienne photo si elle existe
            if ($materiel->photo) {
                File::delete(public_path($materiel->photo));
            }

            $materiel->photo = $chemin . '/' . $nomFichier;
        }
    }

    // Utiliser une transaction pour garantir l'intégrité des données
    DB::beginTransaction();

    try {
        $materiel->save();
        // Créer de nouveaux exemplaires si nécessaire
        $exemplaires = Exemplaire_materiels::where('idMat', $id)->get();
        $exemplaireMat = Exemplaire_materiels::where('idMat', $id)->first();

        $nbr = $exemplaires->count();
        $diff = $request->quantite - $nbr;

        for ($i = 1; $i <= $diff; $i++) {
            $x = $nbr + $i;
            $exemplaire = new Exemplaire_materiels;
            $exemplaire->idExemplaire = 'MAT' . $id . '-' . $x;
            $exemplaire->idMat = $id;
            $exemplaire->idDom = $exemplaireMat->idDom;
            $exemplaire->idSourceFinancement  = $exemplaireMat->idSourceFinancement ;
            $exemplaire->etatMateriel = 'disponible';
            $exemplaire->save();
        }

        DB::commit();
        return redirect()->back()->with('success', 'Matériel mis à jour avec succès.');
    } catch (\Exception $e) {
        DB::rollback();
        return redirect()->back()->with('erreur', 'Une erreur s\'est produite lors de la mise à jour du matériel.');
    }
}

public function enregistrerMateriel(Request $request)
{
    if (Auth::check() && isset(Auth::user()->profil) && Auth::user()->profil === 'administrateur') {
        // Valider les données du formulaire
        $request->validate([
            'nomMat' => 'required|string',
            'quantite' => 'required|integer|min:1', // Quantité doit être au moins 1
            'categorie' => 'required|exists:categories,id', // Vérifier si la catégorie existe dans la table des catégories
            'domaine' => 'required|exists:domaines,id', // Vérifier si le domaine existe dans la table des domaines
            'sourceFinancement' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation pour l'image
        ]);

        // Récupérer le chemin de stockage des images depuis la configuration
        $chemin = config('app.photo_storage_path', 'assets/images/uploaded');

        // Récupérer le fichier photo depuis la requête
        $photo = $request->file('photo');

        // Générer un nom de fichier unique
        $nomFichier = hash('sha1', time()) . '.' . $photo->getClientOriginalExtension();

        // Déplacer le fichier photo vers le répertoire de stockage
        $photo->move($chemin, $nomFichier);

        // Créer un nouvel matériel avec les données du formulaire
        $materiel = new Materiels();
        $materiel->nom = $request->nomMat;
        $materiel->quantite = $request->quantite;
        $materiel->dateEnregistrement = Carbon::now()->toDateString(); // Utiliser now() pour obtenir la date actuelle
        $materiel->photo = $chemin . '/' . $nomFichier; // Enregistrer le chemin de l'image dans la base de données
        $materiel->idCat = $request->categorie; // Ajouter la catégorie
        $materiel->save();

        // Initialiser un tableau pour stocker les ID des exemplaires
        $exemplairesIds = [];

        // Créer les exemplaires de matériel
        for ($i = 1; $i <= $request->quantite; $i++) {
            $exemplaire = new Exemplaire_materiels();
            $exemplaire->idExemplaire = 'MAT' . $materiel->id . '-' . $i; // Identifiant unique pour chaque exemplaire
            $exemplaire->idMat = $materiel->id; // Clé étrangère vers le matériel enregistré
            $exemplaire->etatMateriel = 'disponible'; // Par défaut, les exemplaires sont disponibles
            $exemplaire->idDom = $request->domaine;
            $exemplaire->idSourceFinancement = $request->sourceFinancement;
            $exemplaire->save();

            // Ajouter l'ID de l'exemplaire au tableau
            $exemplairesIds[] = $exemplaire->idExemplaire;
        }

        // Générer le PDF avec les ID des exemplaires
        $pdf = PDF::loadView('materiels.pdf_exemplaires', ['exemplairesIds' => $exemplairesIds]);

        // Télécharger le fichier PDF
        return $pdf->download('ID_exemplaires_materiels.pdf');

        // Rediriger avec un message de succès (si nécessaire)
        return redirect()->back()->with('success', 'Matériel enregistré avec succès.');
    } else {
        return redirect()->route('accueil');
    }
}

}
