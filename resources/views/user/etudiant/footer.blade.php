<footer class="flex justify-center w-full bg-gray-900">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!--Grid-->
        <div class="flex flex-col items-center justify-between gap-8 py-16 lg:flex-row">
            <x-application-logo class="block w-auto text-gray-800 fill-current h-9" />

            <ul
                class="justify-center text-lg text-center transition-all duration-500 sm:flex items-cente gap-14 lg:gap-10 xl:gap-14">
                <li>
                    @auth
                        @if (Auth::user()->profil === 'etudiant')
                            <a href="{{ route('accueiletu') }}" class="text-white hover:text-gray-400">Accueil</a>
                        @endif
                        @if (Auth::user()->profil === 'enseignant')
                            <a href="{{ route('accueilEns') }}" class="text-white hover:text-gray-400">Accueil</a>
                        @endif
                    @endauth

                </li>
                <li class="my-2 sm:my-0"><a href="{{ route('listeEmpruntsEtudiant') }}"
                        class="text-white hover:text-gray-400">Emprunts</a></li>
                <li><a href="{{ route('profile.edit') }}" class="text-white hover:text-gray-400">Profil</a></li>
                <li class="my-2 sm:my-0"><a href="{{ route('presentation') }}"
                        class="text-white hover:text-gray-400">Présentation</a>
                </li>
                <li><a href="{{ route('contact') }}" class="text-white hover:text-gray-400">Contactez-nous</a></li>
            </ul>
            <div class="flex space-x-4 sm:justify-center ">
            </div>
        </div>
        <!--Grid-->
        <div class="border-t border-gray-700 py-7">
            <div class="flex items-center justify-center">
                <span class="text-gray-400">© {{ date('Y') }} Gestion_Materiels_TP_TIC. Tous droits réservés.</span>
            </div>
        </div>
    </div>
</footer>
