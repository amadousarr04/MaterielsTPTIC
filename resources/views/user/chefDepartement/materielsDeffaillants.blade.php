@extends('user.chefDepartement.base')

@section('content')
    <div class=" sm:ml-64">
        <div class="p-2 mt-2 overflow-auto border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
            <div class="mt-5">
                <div class="flex justify-between w-full p-2 bg-white shadow-xl rounded-xl">
                    <div class="">
                        <strong class="px-3 py-1 text-gray-500">
                            Vous pouvez générer un pdf contenant tout les matériels déffaillants.
                        </strong>
                    </div>
                    <div>
                        <a href="{{ route('rapport.materiels-defaillants.pdf') }}"
                            class="text-white bg-[#4285F4] hover:bg-[#4285F4]/90 focus:ring-4 focus:outline-none focus:ring-[#4285F4]/50 font-medium rounded-lg text-sm px-3 py-1 text-center inline-flex items-center dark:focus:ring-[#4285F4]/55 me-2 mb-1">
                            <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 17v-5h1.5a1.5 1.5 0 1 1 0 3H5m12 2v-5h2m-2 3h2M5 10V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1v6M5 19v1a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-1M10 3v4a1 1 0 0 1-1 1H5m6 4v5h1.375A1.627 1.627 0 0 0 14 15.375v-1.75A1.627 1.627 0 0 0 12.375 12H11Z" />
                            </svg>
                            Telecharger
                        </a>
                    </div>
                </div>
                <div class="relative p-3 mt-4 overflow-x-auto bg-white shadow-md sm:rounded-lg">
                    <div class="text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400">
                        <h3 class="py-2 text-3xl font-extrabold text-center text-blue-700 uppercase bg-gray-200">
                            Matériel déffaillants <small
                                class="px-3 text-gray-500 bg-gray-300 rounded-xl">{{ $materielsDefaillants->count() }}</small>
                        </h3>
                    </div>
                    <table class="w-full overflow-auto text-sm text-left text-gray-500 dark:text-gray-400">

                        <thead class="text-xs text-white uppercase bg-blue-700 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th>#</th>
                                <th scope="col" class="px-6 py-3">
                                    <span class="sr-only">Image</span>
                                </th>
                                <th scope="col" class="px-12 py-3">
                                    ID
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Matériel
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Domaine
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Source Financement
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Catégorie
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Date ajout
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($materielsDefaillants as $materielsDefaillant)
                                <tr
                                    class="font-medium text-black bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td>
                                        {{ $loop->index + 1 }}
                                    </td>
                                    <td>
                                        <img src="{{ $materielsDefaillant->materiel->photo }}"
                                            class="w-4 max-w-full max-h-full md:w-12 rounded-xl" alt="image matériel">
                                    </td>
                                    <td>
                                        <strong>{{ $materielsDefaillant->idExemplaire }}</strong>
                                    </td>
                                    <td>
                                        {{ $materielsDefaillant->materiel->nom }}
                                    </td>
                                    @php
                                        $nomDomaine = \App\Models\Domaines::where(
                                            'id',
                                            $materielsDefaillant->idDom,
                                        )->value('nomDomaine');
                                    @endphp
                                    <td>
                                        {{ $nomDomaine }}
                                    </td>
                                    @php
                                        $nomSource = \App\Models\SourceFinancement::where(
                                            'id',
                                            $materielsDefaillant->idSourceFinancement,
                                        )->value('libelle');
                                    @endphp
                                    <td>
                                        {{ $nomSource }}
                                    </td>
                                    <td>
                                        {{ $materielsDefaillant->materiel->categorie->nomCat }}
                                    </td>
                                    <td>
                                        {{ $materielsDefaillant->created_at }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $materielsDefaillants->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
