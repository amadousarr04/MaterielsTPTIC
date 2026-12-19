<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        // Récupérer l'utilisateur à partir de l'e-mail
        if($user = User::where('email', $credentials['email'])->first()){

        if ($user && Hash::check($credentials['password'], $user->password)) {

            if ($user && $user->etat == 'attenteValidation') {
                // Le compte de l'utilisateur n'est pas valider
                return redirect()->route('login')->with('account_status', 'Votre compte est en attente de validation.')->withInput($request->only('email'));
            }

            if ($user && $user->etat == 'suspendu') {
                // Le compte de l'utilisateur est suspendu
                return redirect()->route('login')->with('account_status', 'Votre compte est suspendu. Veuillez contacter l\'administrateur.')->withInput($request->only('email'));
            }

            if ($user && $user->etat !== 'valide') {
                // Le compte de l'utilisateur est suspendu
                return redirect()->route('login')->with('account_status', 'Votre compte est en attente de validation ou suspendu. Veuillez contacter l\'administrateur.')->withInput($request->only('email'));
            }

            if (Auth::attempt($credentials)) {

                $request->session()->regenerate();

                // Récupérer l'utilisateur authentifié
                $user = Auth::user();

                // Vérifier le contenu de la colonne "profil"
                if ($user->profil === 'etudiant') {
                    return redirect()->route('accueiletu');
                }

                elseif ($user->profil === 'administrateur') {
                    return redirect()->route('dashboard');
                }

                elseif ($user->profil === 'chefDeDepartement') {
                    return redirect()->route('accueilChefDeDepartement');
                }

                elseif ($user->profil === 'enseignant') {
                    return redirect()->route('accueilEns');
                }

                return redirect()->route('dashboard');
            }

            // Si l'authentification échoue pour une autre raison
            return redirect()->route('login')->withErrors(['email' => 'Adresse e-mail ou mot de passe incorrect.'])->withInput($request->only('email'));

            }
            else {
                // Si l'authentification échoue pour une autre raison
                return redirect()->route('login')->withErrors(['password' => 'Mot de passe incorrect.'])->withInput($request->only('email'));
            }
            }
            else{
            // Si l'authentification échoue pour une autre raison
            return redirect()->route('login')->withErrors(['email' => 'Ce compte n\'existe pas.']);
            }

        }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}