@extends('base')

@section('content')
    <div class="relative px-1 mx-1 overflow-x-auto sm:rounded-lg w-max">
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

        <div>
            <h1
                class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-center text-blue-700 md:text-4xl lg:text-4xl dark:text-white">
                LISTE DES SOURCES DE FINANCEMENT
            </h1>
        </div>


        {{-- CODE DU PEUTIT MENU QUI S'AFFICHE POUR AJOUTER UNE SOURCE DE FINANCEMENT --}}
        <!-- Main modal -->
        <div id="crud-modal07" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative w-full max-w-md max-h-full p-4">
                <!-- Modal content -->
                <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 border-b rounded-t md:p-5 dark:border-gray-600">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Ajout de nouvelle source de financement
                        </h3>
                        <button type="button"
                            class="inline-flex items-center justify-center w-8 h-8 text-sm text-gray-400 bg-transparent rounded-lg hover:bg-gray-200 hover:text-gray-900 ms-auto dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-toggle="crud-modal07">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <div class="overflow-x-hidden overflow-y-auto text-center">
                        <form action="{{ route('ajouter.sourceFinancement') }}" method="POST">
                            @csrf
                            @method('POST')
                            <input type="text" required placeholder="Entrer le nom de la source de financement"
                                name="nomSource"
                                class="text-white ml-3 sm:w-96 sm:ml-4 sm:mt-3 w-80  bg-gray-700 hover:bg-gray-700/90 focus:ring-4 focus:outline-none focus:ring-gray-700/50 font-medium rounded-lg text-md px-5 py-2.5 text-center inline-flex items-center dark:focus:ring-gray-700/55 me-2 mb-2">
                            <button type="submit"
                                class="text-white ml-3 sm:w-96 sm:ml-4 sm:mt-3 w-80  bg-blue-700 hover:bg-blue-700/90 focus:ring-4 focus:outline-none focus:ring-blue-700/50 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:focus:ring-blue-700/55 me-2 mb-2">
                                VALIDER L'AJOUT</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
        {{-- CODE DU PEUTIT MENU QUI S'AFFICHE --}}

        <button data-modal-target="crud-modal07" data-modal-toggle="crud-modal07" type="button"
            class="inline-flex items-center float-right px-3 py-1 mb-3 font-medium text-center text-white bg-gray-700 rounded-lg text-md hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
            <svg class="w-5 h-5 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 7.757v8.486M7.757 12h8.486M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            Nouvelle source
        </button>
        <table class="w-full text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">
            <thead class="text-white uppercase bg-blue-700 text-md dark:bg-gray-700 dark:text-white">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        #
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nom source
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Date d'enregistrement
                    </th>
                    <th scope="col" class="px-6 py-3">

                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sourceFinancements as $sourceFinancement)
                    <tr
                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <td class="px-6 py-2 font-semibold text-gray-900 dark:text-white">{{ $loop->index + 1 }}</td>
                        <td class="px-6 py-2 font-semibold text-gray-900 dark:text-white">{{ $sourceFinancement->libelle }}
                        </td>
                        <td class="px-6 py-2 font-semibold text-gray-900 dark:text-white">
                            {{ $sourceFinancement->created_at }}</td>
                        <td class="px-0 pt-0">
                            <div class="inline-flex shadow-sm" role="group">

                                <form action="{{ route('versModifier.sourceFinancement') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="idSource" value="{{ $sourceFinancement->id }}">
                                    <button type="submit"
                                        class="inline-flex items-center px-1 py-1 mr-3 text-sm font-medium text-gray-900 bg-transparent hover:bg-gray-300 rounded-xl hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-white hover:text-white"
                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="blue" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z" />
                                        </svg>
                                    </button>
                                </form>


                                <form action="{{ route('supprimer.sourceFinancement') }}" method="POST">
                                    @csrf
                                    @method('POST')
                                    <input type="hidden" value="{{ $sourceFinancement->id }}" name="idSource">
                                    <button type="submit"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette source ?')"
                                        class="inline-flex items-center px-1 py-1 mr-3 text-sm font-medium text-gray-900 bg-transparent hover:bg-gray-300 rounded-xl hover:text-white focus:z-10 focus:ring-2 focus:ring-gray-500 focus:bg-gray-900 focus:text-white dark:border-white dark:text-white dark:hover:text-white dark:hover:bg-gray-700 dark:focus:bg-gray-700">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-white hover:text-white"
                                            aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" fill="red" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M8.586 2.586A2 2 0 0 1 10 2h4a2 2 0 0 1 2 2v2h3a1 1 0 1 1 0 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V8a1 1 0 0 1 0-2h3V4a2 2 0 0 1 .586-1.414ZM10 6h4V4h-4v2Zm1 4a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Zm4 0a1 1 0 1 0-2 0v8a1 1 0 1 0 2 0v-8Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
@endsection
