<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\BlockNonAdminAccess;
use App\Http\Controllers\RapportController;

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');


// ROUTE POUR ADMINISTRATEUR

Route::middleware('guest')->group(function () {
Route::get('/',[App\Http\Controllers\AccueilController::class, 'index'])->name('accueil');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/envoieMail',[App\Http\Controllers\MailController::class, 'index'])->name('envoieMail');

Route::get('/creerUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'creerUtilisateur'])->middleware(['auth', 'verified'])->name('creer.utilisateur');

Route::post('/creerUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'enregistrerUtilisateur'])->middleware(['auth', 'verified'])->name('enregistrer.utilisateur');

Route::get('/modifierUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'modifierUtilisateur'])->middleware(['auth', 'verified'])->name('modifier.utilisateur');

Route::get('/bloquerUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'bloquerUtilisateur'])->middleware(['auth', 'verified'])->name('bloquer.utilisateur');

Route::get('/debloquerUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'debloquerUtilisateur'])->middleware(['auth', 'verified'])->name('debloquer.utilisateur');

Route::post('/enregistrerModificationUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'enregistrerModificationUtilisateur'])->middleware(['auth', 'verified'])->name('enregistrerModification.utilisateur');

Route::get('/listerUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'listerUtilisateur'])->middleware(['auth', 'verified'])->name('lister.utilisateur');

Route::get('/supprimerUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'supprimerUtilisateur'])->middleware(['auth', 'verified'])->name('supprimer.utilisateur');

Route::get('/dashboard',[App\Http\Controllers\AccueilController::class, 'dashbordAdmin'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/accueilCDD',[App\Http\Controllers\AccueilController::class, 'accueilChefDeDepartement'])->middleware(['auth', 'verified'])->name('accueilChefDeDepartement');

Route::get('/accesInterdit',[App\Http\Controllers\AccueilController::class, 'accesInterdit'])->name('acces.interdit');

Route::get('/accueilEns',[App\Http\Controllers\AccueilController::class, 'accueilEns'])->name('accueilEns')->middleware(['auth', 'verified']);

Route::get('/modifierMateriels', [App\Http\Controllers\GestionMaterielsController::class, 'modifierMateriels'])->name('modifier.materiels')->middleware(['auth', 'verified']);

Route::get('/supprimerMateriels', [App\Http\Controllers\GestionMaterielsController::class, 'supprimerMateriels'])->name('supprimer.materiels')->middleware(['auth', 'verified']);

Route::get('/supprimerCategorie', [App\Http\Controllers\GestionMaterielsController::class, 'listeMateriels'])->middleware(['auth', 'verified']);

Route::post('/supprimerCategorie', [App\Http\Controllers\GestionMaterielsController::class, 'supprimerCategorie'])->name('supprimerCategorie.materiels')->middleware(['auth', 'verified']);

Route::post('/supprimerSourceFinancement', [App\Http\Controllers\GestionMaterielsController::class, 'supprimerSourceFinancement'])->name('supprimer.sourceFinancement')->middleware(['auth', 'verified']);

Route::post('/supprimerDomaine', [App\Http\Controllers\GestionMaterielsController::class, 'supprimerDomaine'])->name('supprimer.domaine')->middleware(['auth', 'verified']);

Route::get('/rechercherMateriels', [App\Http\Controllers\GestionMaterielsController::class, 'indexRecherche'])->middleware(['auth', 'verified']);

Route::post('/rechercherMateriels', [App\Http\Controllers\GestionMaterielsController::class, 'rechercherMateriels'])->name('rechercher.materiels')->middleware(['auth', 'verified']);

Route::post('/rechercherCompte', [App\Http\Controllers\GestionComptesController::class, 'rechercherCompte'])->name('rechercher.compte')->middleware(['auth', 'verified']);

Route::get('/listeMateriels',[App\Http\Controllers\GestionMaterielsController::class, 'listeMateriels'])->name('liste.materiels')->middleware(['auth', 'verified']);

Route::get('/listeSourceFinancement',[App\Http\Controllers\GestionMaterielsController::class, 'listeSourceFinancement'])->name('liste.sourceFinancement')->middleware(['auth', 'verified']);

Route::get('/listeDomaines',[App\Http\Controllers\GestionMaterielsController::class, 'listeDomaines'])->name('listeDomaines.materiels')->middleware(['auth', 'verified']);

Route::post('/ajouterDomaines',[App\Http\Controllers\GestionMaterielsController::class, 'ajouterDomaines'])->name('ajouter.Domaines')->middleware(['auth', 'verified']);

Route::post('/ajouterSourceFinancement',[App\Http\Controllers\GestionMaterielsController::class, 'ajouterSourceFinancement'])->name('ajouter.sourceFinancement')->middleware(['auth', 'verified']);

Route::get('/listeCategories',[App\Http\Controllers\GestionMaterielsController::class, 'listeCategories'])->name('listeCategories.materiels')->middleware(['auth', 'verified']);

Route::post('/vmodifierCategories',[App\Http\Controllers\GestionMaterielsController::class, 'versModifierCategories'])->name('versModifier.categories')->middleware(['auth', 'verified']);

Route::post('/vmodifierSourceFinancement',[App\Http\Controllers\GestionMaterielsController::class, 'versModifierSourceFinancement'])->name('versModifier.sourceFinancement')->middleware(['auth', 'verified']);

Route::post('/modifierSourceFinancement',[App\Http\Controllers\GestionMaterielsController::class, 'modifierSourceFinancement'])->name('modifier.sourceFinancement')->middleware(['auth', 'verified']);

Route::post('/modifierCategories',[App\Http\Controllers\GestionMaterielsController::class, 'modifierCategories'])->name('modifierCategories.materiels')->middleware(['auth', 'verified']);

Route::post('/modifierDomaines',[App\Http\Controllers\GestionMaterielsController::class, 'modifierDomaines'])->name('enregistrer.modification.Domaines')->middleware(['auth', 'verified']);

Route::get('/modifierDomaines',[App\Http\Controllers\GestionMaterielsController::class, 'versModifierDomaines'])->name('modifier.domaines')->middleware(['auth', 'verified']);

Route::post('/ajouterCategories',[App\Http\Controllers\GestionMaterielsController::class, 'ajouterCategories'])->name('ajouterCategories.materiels')->middleware(['auth', 'verified']);

Route::get('/ajouterCategories',[App\Http\Controllers\GestionMaterielsController::class, 'listeCategories'])->name('listerCategories.materiels')->middleware(['auth', 'verified']);

Route::post('/enregistrerMateriel',[App\Http\Controllers\GestionMaterielsController::class, 'enregistrerMateriel'])->name('enregistrer.materiel')->middleware(['auth', 'verified']);

Route::put('/modifierMateriel', [App\Http\Controllers\GestionMaterielsController::class, 'modifierMateriel'])->name('modifier.materiel')->middleware(['auth', 'verified']);

Route::get('/modifierMateriel', [App\Http\Controllers\GestionMaterielsController::class, 'listeMateriels'])->middleware(['auth', 'verified']);

Route::get('/ajoutMateriels',[App\Http\Controllers\GestionMaterielsController::class, 'ajoutMateriels'])->name('ajout.materiels')->middleware(['auth', 'verified']);

Route::post('/ajoutMaterielDefaillant',[App\Http\Controllers\GestionMaterielsController::class, 'ajoutMaterielDefaillant'])->name('ajout.materiel.defaillant')->middleware(['auth', 'verified']);

Route::get('/ajoutMaterielDefaillant',[App\Http\Controllers\GestionMaterielsController::class, 'materielDefaillant'])->name('materiel.defaillant')->middleware(['auth', 'verified']);

Route::post('/reparationMaterielDefaillant',[App\Http\Controllers\GestionMaterielsController::class, 'reparerMaterielDefaillant'])->name('reparation.materiel.defaillant')->middleware(['auth', 'verified']);

Route::get('/reparationMaterielDefaillant',[App\Http\Controllers\GestionMaterielsController::class, 'materielDefaillant'])->name('materiel.defaillant')->middleware(['auth', 'verified']);

Route::get('/reparationMaintenance',[App\Http\Controllers\GestionMaterielsController::class, 'reparationMaintenance'])->name('materiels.reparationMaintenance')->middleware(['auth', 'verified']);

Route::get('/ajouterEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'ajouterEmprunt'])->name('emprunt.ajout')->middleware(['auth', 'verified']);

Route::get('/envoyerMessage',[App\Http\Controllers\GestionMessagesController::class, 'formulaireMessage'])->middleware(['auth', 'verified'])->name('formulaire.message');

Route::post('/envoyerMessage',[App\Http\Controllers\GestionMessagesController::class, 'envoyerMessage'])->middleware(['auth', 'verified'])->name('envoyer.message');

Route::post('/envoyerEmail',[App\Http\Controllers\GestionMessagesController::class, 'envoyerEmail'])->middleware(['auth', 'verified'])->name('envoyer.email');

Route::get('/listeEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'listeEmprunt'])->middleware(['auth', 'verified'])->name('liste.emprunt');

Route::get('/detailsEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'detailsEmprunt'])->middleware(['auth', 'verified'])->name('details.emprunt');

Route::get('/validerEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'validerEmprunt'])->middleware(['auth', 'verified'])->name('valider.emprunt');

Route::post('/validerEmpruntDateChanger',[App\Http\Controllers\GestionEmpruntsController::class, 'validerEmpruntDateChanger'])->middleware(['auth', 'verified'])->name('valider.emprunt.date.changer');

Route::get('/validerPriseEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'validerPriseEmprunt'])->middleware(['auth', 'verified'])->name('valider.prise.emprunt');

Route::get('/validerRetourEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'validerRetourEmprunt'])->middleware(['auth', 'verified'])->name('valider.retour.emprunt');

Route::post('/rechercherEmpruntAdmin', [App\Http\Controllers\GestionEmpruntsController::class, 'rechercherEmpruntAdmin'])->name('rechercher.emprunt.Admin')->middleware(['auth', 'verified']);

Route::get('/calendrierAdmin', [App\Http\Controllers\CalendriersController::class, 'calendrierAdmin'])->name('calendrierAdmin')->middleware(['auth', 'verified']);


// ROUTE POUR ETUDIANT ET ENSEIGNANT

Route::get('/detailsEmpruntEtudiant',[App\Http\Controllers\GestionEmpruntsController::class, 'detailsEmpruntEtudiant'])->middleware(['auth', 'verified'])->name('details.emprunt.etudiant');

Route::get('/accueiletu',[App\Http\Controllers\AccueilController::class, 'accueiletu'])->name('accueiletu')->middleware(['auth', 'verified']);

Route::post('/detailsMateriel',[App\Http\Controllers\GestionMaterielsController::class, 'detailsMateriel'])->name('details.materiel')->middleware(['auth', 'verified']);

Route::get('/detailsMateriel',[App\Http\Controllers\AccueilController::class, 'accueiletu'])->middleware(['auth', 'verified']);

Route::get('/listeDesEmprunts',[App\Http\Controllers\GestionMaterielsController::class, 'listeEmpruntsEtudiant'])->name('listeEmpruntsEtudiant')->middleware(['auth', 'verified']);

Route::get('/tousMateriels',[App\Http\Controllers\GestionMaterielsController::class, 'tousMateriels'])->name('tousMateriels')->middleware(['auth', 'verified']);

Route::post('/listeMaterielsParCategorie',[App\Http\Controllers\GestionMaterielsController::class, 'listeMaterielsParCategorie'])->name('liste.materiels.par.categorie')->middleware(['auth', 'verified']);

Route::post('/passerEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'passerEmprunt'])->name('passerEmprunt')->middleware(['auth', 'verified']);

Route::get('/annulerEmprunt',[App\Http\Controllers\GestionEmpruntsController::class, 'annulerEmprunt'])->middleware(['auth', 'verified'])->name('annuler.emprunt');

Route::post('/suggestionMateriel',[App\Http\Controllers\GestionEmpruntsController::class, 'suggestionMateriel'])->middleware(['auth', 'verified'])->name('suggestion.materiel');

Route::post('/rechercherMaterielsUtilisateur', [App\Http\Controllers\GestionMaterielsController::class, 'rechercherMaterielsUtilisateur'])->name('rechercher.materiels.utilisateur')->middleware(['auth', 'verified']);

Route::post('/rechercherEmpruntUtilisateur', [App\Http\Controllers\GestionEmpruntsController::class, 'rechercherEmpruntUtilisateur'])->name('rechercher.emprunt.utilisateur')->middleware(['auth', 'verified']);

Route::get('/rechercherMaterielsUtilisateur', [App\Http\Controllers\GestionMaterielsController::class, 'rechercherMaterielsUtilisateur'])->name('rechercheMaterielUtilisateur')->middleware(['auth', 'verified']);

Route::get('/presentation', [App\Http\Controllers\AccueilController::class, 'presentation'])->name('presentation');

Route::get('/contact', [App\Http\Controllers\AccueilController::class, 'contact'])->name('contact');

Route::post('/envoyerEmailtoAdmin',[App\Http\Controllers\GestionMessagesController::class, 'envoyerEmailtoAdmin'])->name('envoyer.email.admin');


//ROUTE POUR CHEF DE DEPARTEMENT

Route::get('/inventaireMateriels',[App\Http\Controllers\GestionMaterielsController::class, 'inventaireMateriels'])->name('inventaire.materiels')->middleware(['auth', 'verified']);

Route::get('/materielsSuggerer',[App\Http\Controllers\GestionMaterielsController::class, 'materielsSuggerer'])->name('materiels.suggerer')->middleware(['auth', 'verified']);

Route::get('/materielsDeffaillants',[App\Http\Controllers\GestionMaterielsController::class, 'materielsDeffaillants'])->name('materiels.deffaillants')->middleware(['auth', 'verified']);

Route::get('/materielsPlusEmprunter',[App\Http\Controllers\GestionEmpruntsController::class, 'materielsPlusEmprunter'])->name('materiels.plusEmprunter')->middleware(['auth', 'verified']);

Route::get('/listeEmprunts',[App\Http\Controllers\GestionEmpruntsController::class, 'listeEmprunts'])->name('liste.emprunts')->middleware(['auth', 'verified']);

Route::post('/detailsUtilisateur',[App\Http\Controllers\GestionComptesController::class, 'detailsUtilisateur'])->name('details.utilisateur')->middleware(['auth', 'verified']);

Route::get('/listeUtilisateurs',[App\Http\Controllers\GestionComptesController::class, 'listeUtilisateurs'])->name('liste.utilisateurs')->middleware(['auth', 'verified']);

Route::get('/RapportInventaireMateriel',[App\Http\Controllers\RapportController::class, 'RapportInventaireMateriel'])->name('Rapport.inventaireMateriel')->middleware(['auth', 'verified']);

Route::get('/rapport/materiels-plus-empruntes', [RapportController::class, 'materielsPlusEmpruntes'])->name('rapport.materiels-plus-empruntes')->middleware(['auth', 'verified']);

Route::get('/rapport/materiels-defaillants/pdf', [RapportController::class, 'genererPDFMaterielsDefaillants'])->name('rapport.materiels-defaillants.pdf')->middleware(['auth', 'verified']);

Route::get('/rapport/materiels-suggerer/pdf', [RapportController::class, 'genererPDFMaterielsSuggerer'])->name('rapport.materiels-suggerer.pdf')->middleware(['auth', 'verified']);

Route::get('/detailsEmpruntcdd',[App\Http\Controllers\GestionEmpruntsController::class, 'detailsEmpruntcdd'])->middleware(['auth', 'verified'])->name('details.emprunt.cdd');

Route::get('/calendrier',[App\Http\Controllers\CalendriersController::class, 'calendrier'])->name('calendrier');

require __DIR__.'/auth.php';