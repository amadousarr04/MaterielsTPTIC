@extends('user.etudiant.base')

@section('content')
    <div class="p-6">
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
        @if (session('error'))
            <div id="toast-danger"
                class="flex items-center w-full p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        viewBox="0 0 20 20">
                        <path
                            d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                    </svg>
                    <span class="sr-only">Error icon</span>
                </div>
                <div class="text-sm font-normal ms-3">{{ session('error') }}</div>
                <button type="button"
                    class="ms-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 dark:text-gray-500 dark:hover:text-white dark:bg-gray-800 dark:hover:bg-gray-700"
                    data-dismiss-target="#toast-danger" aria-label="Close">
                    <span class="sr-only">Close</span>
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                    </svg>
                </button>
            </div>
        @endif
        {{-- CODE DE LA BARRE DE RECHERCHE --}}
        <form class="mx-auto mb-0 max-w" method="POST" action="{{ route('rechercher.materiels.utilisateur') }}">
            @csrf
            @method('POST')
            <label for="default-search"
                class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Recherche</label>
            <div class="relative">
                <div class="absolute inset-y-0 flex items-center pointer-events-none start-0 ps-3">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="searchInput" name="nomMateriel"
                    class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg ps-10 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Rechercher ici un matériel" required />
                <button type="submit"
                    class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Rechercher</button>
            </div>
        </form>
        {{-- CODE DE LA BARRE DE RECHERCHE --}}
        <div class="grid grid-cols-1 gap-10 my-4 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($materiels as $materiel)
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
                        <form action="{{ route('liste.materiels.par.categorie') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="idCategorie" value="{{ $materiel->idCat }}">
                            <button type="submit"
                                class="absolute top-0 right-0 px-4 py-2 mt-3 mr-3 font-bold text-blue-700 transition duration-500 ease-in-out bg-gray-200 rounded-md hover:bg-blue-700 hover:text-white">
                                {{ $materiel->nomCategorie }}
                            </button>
                        </form>
                    </div>
                    <div class="px-6 py-4 mb-auto">
                        <div class="inline-block mb-2 text-lg font-medium transition duration-500 ease-in-out">
                            {{ Str::limit($materiel->nom, 35) }}</div>
                        {{-- <p class="text-sm text-gray-500">
                                Lorem Ipsum is simply dummy text of the printing and typesetting industry.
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
        </div><br>

        {{-- <div class="grid grid-cols-1 grid-rows-1 gap-8 p-5 mb-8 md:grid-cols-4"> --}}

        {{-- CODE CARD DU MATERIEL --}}
        {{-- @foreach ($materiels as $materiel)
                <div
                    class="bg-white border border-2 border-blue-500 rounded-lg shadow hover:scale-95 dark:bg-gray-800 dark:border-gray-700">
                    <div class="">
                        <div class="grid justify-center">
                            <img class="h-48 p-8 rounded-t-lg" src="{{ $materiel->photo }}" alt="product image" />
                        </div>
                        <hr>
                        <p class="text-center uppercase text-bold">{{ Str::limit($materiel->nom, 20) }}</p>
                        <form action="{{ route('details.materiel') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="hidden" name="idMat" value="{{ $materiel->id }}">
                            <button
                                class="mb-6 hover:bg-blue-500 inline-block w-full rounded bg-blue-700 px-6 pt-2.5 pb-2 text-sm font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-blue-700-600 hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:bg-blue-700-600 focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:outline-none focus:ring-0 active:bg-blue-700-700 active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] lg:mb-0">Emprunter</button>
                        </form>

                    </div>

                </div>
            @endforeach --}}

        {{-- CODE CARD DU MATERIEL --}}

        {{-- </div> --}}
    </div>
@endsection
