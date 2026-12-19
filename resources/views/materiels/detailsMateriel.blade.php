@extends('user.etudiant.base')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            <div id="toast-success"
                class="flex items-center w-full p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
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
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                </button>
            </div>
        </div>
    @endif
    @if (session('erreur'))
        <div class="alert alert-success">
            <div id="toast-success"
                class="flex items-center p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                    </svg>
                    <span class="sr-only">Check icon</span>
                </div>
                <div class="text-sm font-normal ms-3">{{ session('erreur') }}</div>
                <button type="button"
                    class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                    data-dismiss-target="#toast-success" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                </button>
            </div>
        </div>
    @endif


    <div class="p-6">
        <div
            class="container font-sans bg-cover bg-no-repeat bg-[url('../../public/assets/images/others/ap.svg')] rounded-xl">
            <div class="max-w-2xl p-6 lg:max-w-7xl max-lg:mx-auto">
                <div class="grid items-start grid-cols-1 gap-12 lg:grid-cols-5">
                    <div class="top-0 w-full text-center lg:col-span-3 lg:sticky">
                        <div class="px-4 py-12 bg-white rounded-xl">
                            <img src="{{ $materiel->photo }}" alt="Product" class="object-cover w-4/5 mx-auto rounded" />
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <h2 class="text-3xl font-semibold text-black">{{ $materiel->nom }}</h2>
                        <div class="flex flex-wrap gap-4 mt-4">
                            <div class="flex items-center">
                                <strong class="text-black">Catégorie :</strong>
                                <p class="ml-2 text-2xl font-semibold text-black">{{ $materiel->nomCat }}</p>
                            </div>

                            <p class="text-2xl font-semibold text-black">Quantité en stock
                                <strong class="px-2 text-white bg-blue-600 rounded-xl">{{ $quantiteDispo }}</strong>
                            </p>

                        </div>
                        <form action="{{ route('passerEmprunt') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" value="{{ $materiel->id }}" name="idMateriel">
                            <div class="flex flex-wrap gap-4 mt-8">
                                <div class="w-full">
                                    <p class="text-black">Date de prise</p>
                                    <input type="date" id="datePrise" required name="datePrise"
                                        class="w-full px-4 font-semibold text-black bg-transparent border rounded border-white-300">
                                </div>
                                <div class="w-full">
                                    <p class="text-black">Heure de prise</p>
                                    <input type="time" id="heurePrise" required name="heurePrise"
                                        class="w-full px-4 font-semibold text-black bg-transparent border rounded border-white-300">
                                </div>
                                <div class="w-full">
                                    <p class="text-black">Date de retour voulu</p>
                                    <input type="date" id="dateRetour" required name="dateRetour"
                                        class="w-full px-4 font-semibold text-black bg-transparent border rounded border-white-300">
                                </div>
                                <div class="w-full">
                                    <p class="text-black">Heure de retour voulu</p>
                                    <input type="time" id="heureRetour" required name="heureRetour"
                                        class="w-full px-4 font-semibold text-black bg-transparent border rounded border-white-300">
                                </div>
                                <div id="message" class="hidden inline text-red-700 message">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="red"
                                        class="inline w-4 h-4 text-gray-500 bi bi-exclamation-triangle-fill group-hover:text-gray-900"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5m.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                                    </svg>
                                    La date de retour doivent être
                                    supérieures à la date de prise.
                                </div>
                                @if ($quantiteDispo !== 0)
                                    <div class="w-full">
                                        <input type="hidden" value="1" name="quantite"
                                            class="w-full px-4 font-semibold text-black bg-transparent border rounded border-white-300">
                                    </div>
                                @else
                                    <div class="w-full">
                                        <p class="text-black">Quantité <small class="text-red-700">Désolé, il n'y a pas
                                                d'exeplaire
                                                disponible pour ce matériel</small></p>
                                        <input type="hidden" value="1" name="quantite"
                                            class="w-full px-4 font-semibold text-black bg-transparent border rounded border-white-300">
                                    </div>
                                @endif

                            </div>
                            <div class="mt-0">
                                <button type="submit"
                                    class="hover:bg-blue-800 w-full mt-4 px-4 py-2.5 bg-blue-700 border text-white shadow-xl text-gray-800 font-bold rounded-xl">VALIDER
                                    L'EMPRUNT
                                </button>
                            </div>
                        </form>

                        @if ($quantiteDispo <= 0)
                            <p class="p-8 text-red-700 ">Ce matériel est actuellement indisponible ! </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="m-6">
        <h2 class="py-3 my-5 text-3xl text-center text-white uppercase bg-blue-700 rounded-xl text-bold">
            Matériels de même catégorie
        </h2>
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($matérielsMemeCatégorie as $materiel)
                <!-- CARD 1 -->
                <div class="flex flex-col overflow-hidden rounded shadow-lg">
                    <a href="#"></a>
                    <div class="relative">
                        <div>
                            <img class="w-full h-56" src="{{ $materiel->photo }}" alt="img materiel">
                            <div
                                class="absolute top-0 bottom-0 left-0 right-0 transition duration-300 bg-gray-900 opacity-25 hover:bg-transparent">
                            </div>
                        </div>
                        @php
                            // Récupérer le nom de l'utilisateur associé à l'emprunt
                            $nomCategorie = \App\Models\Categories::where('id', $categorie)->value('nomCat');
                        @endphp
                        <form action="{{ route('liste.materiels.par.categorie') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="idCategorie" value="{{ $categorie }}">
                            <button type="submit"
                                class="absolute top-0 right-0 px-4 py-2 mt-3 mr-3 font-bold text-blue-700 transition duration-500 ease-in-out bg-gray-200 rounded-md hover:bg-blue-700 hover:text-white">
                                {{ $nomCategorie }}
                            </button>
                        </form>
                    </div>
                    <div class="px-6 py-4 mb-auto">
                        <div class="inline-block mb-2 text-lg font-medium transition duration-500 ease-in-out">
                            {{ Str::limit($materiel->nom, 35) }}</div>
                        {{-- <p class="text-sm text-gray-500">
                                texte
                            </p> --}}

                    </div>
                    <div class="flex flex-row items-center justify-between px-6 py-3 bg-gray-100">

                        <span href="#"
                            class="flex flex-row items-center py-1 mr-1 text-xs text-gray-900 font-regular">
                            <form action="{{ route('details.materiel') }}" method="POST">
                                @csrf
                                @method('POST')
                                <input type="hidden" name="idMat" value="{{ $materiel->id }}">

                                <button
                                    class="hover:bg-blue-500 inline-block w-full rounded bg-blue-700 px-6 p-1 text-sm font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-blue-700-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-blue-700-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-blue-700-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] lg:mb-0">Emprunter</button>
                            </form>
                        </span>

                        <span href="#"
                            class="flex flex-row items-center py-1 mr-1 text-xs text-gray-900 font-regular">
                            <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                            </svg>
                            <span class="ml-1">{{ $materiel->quantite }}</span>
                        </span>
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
        {{-- <div class="grid justify-center mt-0 mb-5 text-center">
            {{ $matérielsMemeCatégorie->links() }} --}}
    </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const datePrise = document.getElementById('datePrise');
            const heurePrise = document.getElementById('heurePrise');
            const dateRetour = document.getElementById('dateRetour');
            const heureRetour = document.getElementById('heureRetour');
            const message = document.getElementById('message');

            function validateDateTime() {
                const priseDateTime = new Date(datePrise.value + 'T' + heurePrise.value);
                const retourDateTime = new Date(dateRetour.value + 'T' + heureRetour.value);

                if (retourDateTime < priseDateTime) {
                    dateRetour.value = datePrise.value;
                    heureRetour.value = heurePrise.value;
                    message.style.display = 'block';
                } else {
                    message.style.display = 'none';
                }
            }

            datePrise.addEventListener('change', validateDateTime);
            heurePrise.addEventListener('change', validateDateTime);
            dateRetour.addEventListener('change', validateDateTime);
            heureRetour.addEventListener('change', validateDateTime);
        });
    </script>
@endsection
