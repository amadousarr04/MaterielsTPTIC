@extends('user.chefDepartement.base')

@section('content')
    <div class="mt-5 sm:ml-64">
        <div class="p-2 mt-2 border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
            <div class="mt-10">

                <div class="mt-5">
                    <div class="mt-4">
                        @if (session('success'))
                            <div class="alert alert-success">
                                <div id="toast-success"
                                    class="flex items-center w-full p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                                    role="alert">
                                    <div
                                        class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                                        </svg>
                                        <span class="sr-only">Check icon</span>
                                    </div>
                                    <div class="text-sm font-normal ms-3">{{ session('success') }}</div>
                                    <button type="button"
                                        class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                                        data-dismiss-target="#toast-success" aria-label="Close">
                                        <span class="sr-only">Close</span>
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                        @if (session('error'))
                            <div id="alert-2"
                                class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
                                role="alert">
                                <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                                </svg>
                                <span class="sr-only">Info</span>
                                <div class="text-sm font-medium ms-3">
                                    {{ session('error') }}
                                </div>
                                <button type="button"
                                    class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8 dark:bg-gray-800 dark:text-red-400 dark:hover:bg-gray-700"
                                    data-dismiss-target="#alert-2" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-center w-full px-2 py-2 mt-8 ">

                        <div class="bg-white rounded-xl lg:mx-8 lg:flex lg:max-w-5xl lg:shadow-lg">

                            <div class="lg:w-1/2">
                                <div class="bg-cover bg-[50%] bg-no-repeat border rounded-xl shadow-xl lg:scale-110 h-80 lg:h-full lg:rounded-lg"
                                    style="background-image:url('{{ $materiel->materiel->photo }}');">
                                </div>
                            </div>
                            <div
                                class="max-w-xl px-6 py-12 border rounded-xl lg:px-12 lg:max-w-5xl lg:w-1/2 bg-cover bg-[100%] bg-no-repeat bg-[url('../../public/assets/images/others/ap.svg')]">
                                <h2 class="text-3xl font-bold text-gray-800">
                                    ID : {{ $emprunt->idEmprunt }}
                                    <br><span class="text-blue-700">{{ $materiel->materiel->nom }}</span>
                                </h2>
                                <p class="mt-4 text-justify text-gray-600">
                                    @php
                                        // Exécuter une requête SQL directement dans la vue
                                        $utilisateur = DB::select('select * from users where id = ?', [
                                            $emprunt->idUtilisateur,
                                        ]);
                                        $utilisateurNom =
                                            count($utilisateur) > 0 ? $utilisateur[0]->name : 'Non spécifié';

                                        $sourceFinancement = DB::select(
                                            'select * from source_financements where id = ?',
                                            [$materiel->idSourceFinancement],
                                        );
                                        $sourceFinancementNom =
                                            count($sourceFinancement) > 0
                                                ? $sourceFinancement[0]->libelle
                                                : 'Non spécifié';

                                        $domaine = DB::select('select * from domaines where id = ?', [
                                            $materiel->idDom,
                                        ]);
                                        $domaineNom = count($domaine) > 0 ? $domaine[0]->nomDomaine : 'Non spécifié';
                                    @endphp

                                    Ce matériel a été emprunté par
                                    <strong>
                                        <form action="{{ route('details.utilisateur') }}" method="POST">
                                            @csrf
                                            @method('POST')
                                            <input type="hidden" name="idUtilisateur"
                                                value="{{ $emprunt->idUtilisateur }}">
                                            <button type="submit" class="uppercase hover:text-blue-700">
                                                {{ $utilisateurNom }}.
                                            </button>
                                        </form>
                                    </strong>La date de prise est <strong>{{ $emprunt->datePrise }}</strong>.
                                    La date du retour est <strong>{{ $emprunt->dateRetour }}</strong>
                                    Détails supplémentaires du matériel :
                                <ul class="ml-4 list-disc list-inside">
                                    <li><strong>ID de l'exemplaire :</strong> {{ $materiel->idExemplaire }}</li>
                                    <li><strong>Domaine :</strong> {{ $domaineNom }}</li>
                                    <li><strong>Source de financement :</strong> {{ $sourceFinancementNom }}</li>
                                </ul>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
