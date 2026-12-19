@extends('base')

@section('content')
    {{-- COODE DU PETIT MENU  --}}

    <div id="popup-modal12" tabindex="-1"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-lg max-h-full p-4">
            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                <button type="button"
                    class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                    data-modal-hide="popup-modal12">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
                <div class="p-4 text-center md:p-5">


                    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                        <ul class="flex flex-wrap justify-center -mb-px text-sm font-medium text-center" id="default-tab"
                            data-tabs-toggle="#default-tab-content" role="tablist">
                            <li class="me-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="profile-tab"
                                    data-tabs-target="#profile" type="button" role="tab" aria-controls="profile"
                                    aria-selected="false">PAR SMS</button>
                            </li>
                            <li class="me-2" role="presentation">
                                <button
                                    class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300"
                                    id="dashboard-tab" data-tabs-target="#dashboard" type="button" role="tab"
                                    aria-controls="dashboard" aria-selected="false">PAR EMAIL</button>
                            </li>
                        </ul>
                    </div>
                    <div id="default-tab-content">
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="profile" role="tabpanel"
                            aria-labelledby="profile-tab">

                            <form class="max-w-sm mx-auto" action="{{ route('envoyer.message') }}" method="POST">
                                @csrf
                                @method('POST')
                                <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Message à envoyer par sms</label>
                                <div class="container mx-auto">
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

                                    <textarea id="message" rows="6" name="message"
                                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">Cher(e) {{ $utilisateurNom }}, Nous vous prions de bien vouloir rendre le matériel que vous avez emprunté. Vous avez pris ce matériel le {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i') }} et il devait être retourné le {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i') }}. L'identifiant du matériel est : {{ $materiel->idExemplaire }}. Merci de votre compréhension. Cordialement, Le département TIC / UADB</textarea>

                                </div>
                                <input type="hidden" value="{{ $emprunt->idUtilisateur }}" name="utilisateur">
                                <button type="submit"
                                    class="w-full px-4 py-2 my-4 text-white bg-blue-700 rounded-xl">Envoyer
                                    le
                                    SMS</button>
                            </form>

                        </div>
                        <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="dashboard" role="tabpanel"
                            aria-labelledby="dashboard-tab">
                            <form class="max-w-sm mx-auto" action="{{ route('envoyer.email') }}" method="POST">
                                @csrf
                                @method('POST')
                                <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                                    Message à envoyer par email</label>
                                <div class="container mx-auto">
                                    @php
                                        // Exécuter une requête SQL directement dans la vue
                                        $utilisateur = DB::select('select * from users where id = ?', [
                                            $emprunt->idUtilisateur,
                                        ]);
                                        $email = $utilisateur[0]->email;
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

                                    <textarea id="message" rows="6" name="message"
                                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">Cher(e) {{ $utilisateurNom }}, Nous vous prions de bien vouloir rendre le matériel que vous avez emprunté. Vous avez pris ce matériel le {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i') }} et il devait être retourné le {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('d/m/Y') }} à {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i') }}. L'identifiant du matériel est : {{ $materiel->idExemplaire }}. Merci de votre compréhension. Cordialement, Le département TIC / UADB</textarea>

                                </div>
                                <input type="hidden" value="{{ $email }}" name="email">
                                <button type="submit"
                                    class="w-full px-4 py-2 my-4 text-white bg-blue-700 rounded-xl">Envoyer
                                    l'EMAIL</button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- COODE DU PETIT MENU  --}}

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
                        $utilisateur = DB::select('select * from users where id = ?', [$emprunt->idUtilisateur]);
                        $utilisateurNom = count($utilisateur) > 0 ? $utilisateur[0]->name : 'Non spécifié';

                        $sourceFinancement = DB::select('select * from source_financements where id = ?', [
                            $materiel->idSourceFinancement,
                        ]);
                        $sourceFinancementNom =
                            count($sourceFinancement) > 0 ? $sourceFinancement[0]->libelle : 'Non spécifié';

                        $domaine = DB::select('select * from domaines where id = ?', [$materiel->idDom]);
                        $domaineNom = count($domaine) > 0 ? $domaine[0]->nomDomaine : 'Non spécifié';
                    @endphp

                    Ce matériel a été emprunté par <strong>{{ $utilisateurNom }}</strong>.
                    La date de prise est
                    <strong>{{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}</strong>.
                    La date du retour est
                    <strong>{{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}</strong>.
                    Détails supplémentaires du matériel :
                <ul class="ml-4 list-disc list-inside">
                    <li><strong>ID MATERIEL :</strong> {{ $materiel->idExemplaire }}</li>
                    <li><strong>Domaine :</strong> {{ $domaineNom }}</li>
                    <li><strong>Source de financement :</strong> {{ $sourceFinancementNom }}</li>
                </ul>
                </p>

                @if ($emprunt->etatEmprunt == 'enAttentePrise')
                    <div class="w-full mt-8">
                        <a href="{{ route('valider.prise.emprunt') }}?idExemplaire={{ $materiel->idExemplaire }}&idEmprunt={{ $emprunt->idEmprunt }}"
                            onclick="return confirm('Voulez vous Valider la prise du matériel')"
                            class="w-full px-5 py-3 font-semibold text-gray-100 uppercase bg-blue-700 rounded hover:bg-blue-600">Valider
                            la prise du matériel</a>
                    </div>
                @endif
                @if ($emprunt->etatEmprunt == 'enAttente')
                    <div class="inline-block mt-8 ">
                        <a href="{{ route('valider.emprunt') }}?idExemplaire={{ $materiel->idExemplaire }}&idEmprunt={{ $emprunt->idEmprunt }}"
                            onclick="return confirm('Voulez vous valider l\'emprunt ')"
                            class="w-full px-5 py-3 font-semibold text-gray-100 bg-blue-700 rounded hover:bg-blue-600">Valider
                            l'emprunt</a>
                    </div>
                    <div class="inline-block mt-8">
                        <button data-modal-target="authentication-modal" data-modal-toggle="authentication-modal"
                            type="button"
                            class="w-full px-5 py-3 font-semibold text-gray-100 bg-green-700 rounded hover:bg-green-600">Changer
                            date Retour
                        </button>
                    </div>

                    <!-- Main modal -->
                    <div id="authentication-modal" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                        <div class="relative w-full max-w-md max-h-full p-4">
                            <!-- Modal content -->
                            <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                <!-- Modal header -->
                                <div
                                    class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                                        Changement de la date de retour
                                    </h3>
                                    <button type="button"
                                        class="end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                        data-modal-hide="authentication-modal">
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                                </div>
                                <!-- Modal body -->
                                <div class="p-4 md:p-5">
                                    <form class="space-y-6" action="{{ route('valider.emprunt.date.changer') }}"
                                        method="POST">
                                        @csrf
                                        @method('POST')
                                        <input type="hidden" name="idEmprunt" value="{{ $emprunt->idEmprunt }}">
                                        <div>
                                            <p>La date de retour voulu est :
                                                <small class="text-lg text-blue-700 text-bold">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('d/m/Y') }}</h3>
                                                </small>
                                                à
                                                <small class="text-lg text-blue-700 text-bold">
                                                    {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i') }}</h3>
                                                </small>
                                            </p>
                                        </div>
                                        <div>
                                            <label for="dateRetour"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Entrer
                                                la nouvelle date
                                                de retour</label>
                                            <input type="date" name="dateRetour" id="dateRetour"
                                                value="{{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('Y-m-d') }}"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required />
                                        </div>
                                        <div>
                                            <label for="heureRetour"
                                                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Entrer
                                                la nouvelle date
                                                de retour</label>
                                            <input type="time" name="heureRetour" id="heureRetour"
                                                value="{{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i') }}"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white"
                                                required />
                                        </div>
                                        <div>
                                            <button type="submit"
                                                class="w-full text-white uppercase bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                                Valider l'emprunt
                                            </button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if ($emprunt->etatEmprunt == 'enCours')
                    <div class="w-full mt-8">
                        <a href="{{ route('valider.retour.emprunt') }}?idEmprunt={{ $emprunt->idEmprunt }}&idExemplaire={{ $materiel->idExemplaire }}"
                            onclick="return confirm('Voulez vous valider le retour de l\'emprunt ')"
                            class="w-full px-5 py-3 font-semibold text-gray-100 uppercase bg-blue-700 rounded hover:bg-blue-600">Valider
                            retour</a>
                    </div>
                @endif
                @if ($emprunt->etatEmprunt == 'horsDelais')
                    <div class="w-full mt-8">
                        <a href="{{ route('valider.retour.emprunt') }}?idEmprunt={{ $emprunt->idEmprunt }}&idExemplaire={{ $materiel->idExemplaire }}"
                            onclick="return confirm('Voulez vous valider le retour de l\'emprunt ')"
                            class="w-full px-5 py-3 font-semibold text-gray-100 uppercase bg-blue-700 rounded hover:bg-blue-600">Valider
                            retour</a>
                        <button class="inline px-5 py-3 mt-1 text-white uppercase bg-red-600 rounded-lg hover:bg-red-700"
                            data-modal-target="popup-modal12" data-modal-toggle="popup-modal12" type="button">
                            <svg class="inline w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 5.365V3m0 2.365a5.338 5.338 0 0 1 5.133 5.368v1.8c0 2.386 1.867 2.982 1.867 4.175 0 .593 0 1.292-.538 1.292H5.538C5 18 5 17.301 5 16.708c0-1.193 1.867-1.789 1.867-4.175v-1.8A5.338 5.338 0 0 1 12 5.365ZM8.733 18c.094.852.306 1.54.944 2.112a3.48 3.48 0 0 0 4.646 0c.638-.572 1.236-1.26 1.33-2.112h-6.92Z" />
                            </svg> Alerter
                        </button>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
