@extends('user.chefDepartement.base')

@section('content')
    <div class=" sm:ml-64">
        <div class="p-2 mt-2 overflow-auto border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
            <div class="mt-5">
                <div class="relative p-3 mt-4 overflow-x-auto bg-white shadow-md sm:rounded-lg">
                    <div class="text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400">
                        <h3 class="py-2 text-3xl font-extrabold text-center text-blue-700 uppercase bg-gray-200">Liste
                            des emprunts
                        </h3>
                    </div>
                    <table class="w-full overflow-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">

                        <thead class="text-xs text-white uppercase bg-blue-700 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th>#</th>
                                <th scope="col" class="px-6 py-3">
                                    ID EMPRUNT
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    DATE DE PRISE
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    DATE RETOUR
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    UTILISATEUR
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    ÉTAT
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    ACTION
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($emprunts as $emprunt)
                                <tr
                                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td>
                                        {{ $loop->index + 1 }}
                                    </td>
                                    <td class="p-2">
                                        {{ $emprunt->idEmprunt }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                        {{ \Carbon\Carbon::parse($emprunt->datePrise)->format('H:i d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900 ">
                                        {{ \Carbon\Carbon::parse($emprunt->dateRetour)->format('H:i d/m/Y') }}
                                    </td>
                                    @php
                                        // Récupérer le nom de l'utilisateur associé à l'emprunt
                                        $nomUtilisateur = \App\Models\User::where('id', $emprunt->idUtilisateur)->value(
                                            'name',
                                        );
                                    @endphp
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                        <form action="{{ route('details.utilisateur') }}" method="POST">
                                            @csrf
                                            @method('POST')
                                            <input type="hidden" name="idUtilisateur"
                                                value="{{ $emprunt->idUtilisateur }}">
                                            <button type="submit" class="uppercase hover:text-blue-700">
                                                {{ $nomUtilisateur }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($emprunt->etatEmprunt == 'enAttente')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-blue-700 me-2"></div>
                                                En attente
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'enAttentePrise')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-blue-700 me-2"></div>
                                                En attente de prise
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'nonPris')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-gray-700 me-2"></div>
                                                Non pris
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'nonValider')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-purple-700 me-2"></div>
                                                Non validé
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'rendu')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-green-700 me-2"></div>
                                                Emprunt retourné
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'horsDelais')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-red-700 me-2"></div>
                                                Hors délai
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'enCours')
                                            <div class="flex items-center">
                                                <div class="h-2.5 w-2.5 rounded-full bg-pink-500 me-2"></div>
                                                En cours
                                            </div>
                                        @endif
                                        @if ($emprunt->etatEmprunt == 'annuler')
                                            <div class="flex items-center font-extrabold line-through">
                                                <div class="h-2.5 w-2.5 rounded-full bg-yellow-500 me-2"></div>
                                                Annuler
                                            </div>
                                        @endif

                                    </td>
                                    <td class="flex justify-center">
                                        <a href="{{ route('details.emprunt.cdd') }}?id={{ $emprunt->idEmprunt }}"
                                            class="p-3 group">
                                            <svg class="w-6 h-6 text-green-800 group-hover:text-green-500 dark:text-white"
                                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                                height="24" fill="currentColor" viewBox="0 0 24 24">
                                                <path fill-rule="evenodd"
                                                    d="M4.998 7.78C6.729 6.345 9.198 5 12 5c2.802 0 5.27 1.345 7.002 2.78a12.713 12.713 0 0 1 2.096 2.183c.253.344.465.682.618.997.14.286.284.658.284 1.04s-.145.754-.284 1.04a6.6 6.6 0 0 1-.618.997 12.712 12.712 0 0 1-2.096 2.183C17.271 17.655 14.802 19 12 19c-2.802 0-5.27-1.345-7.002-2.78a12.712 12.712 0 0 1-2.096-2.183 6.6 6.6 0 0 1-.618-.997C2.144 12.754 2 12.382 2 12s.145-.754.284-1.04c.153-.315.365-.653.618-.997A12.714 12.714 0 0 1 4.998 7.78ZM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </a>


                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $emprunts->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
