@extends('user.chefDepartement.base')

@section('content')
    <div class=" sm:ml-64">
        <div class="p-2 mt-2 overflow-auto border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
            <div class="mt-5">
                <div class="relative p-3 mt-4 overflow-x-auto bg-white shadow-md sm:rounded-lg">
                    <div class="text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400">
                        <h3 class="py-2 text-3xl font-extrabold text-center text-blue-700 uppercase bg-gray-200">Liste
                            des
                            comptes <small class="px-3 text-gray-500 bg-gray-300 rounded-xl">{{ $comptes->count() }}</small>
                        </h3>
                    </div>
                    <table class="w-full overflow-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">

                        <thead class="text-xs text-white uppercase bg-blue-700 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th>#</th>
                                <th scope="col" class="px-6 py-3">
                                    Matricule ou Code permanent
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Nom
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Email
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Téléphone
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Profil
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($comptes as $compte)
                                <tr
                                    class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                                    <td>
                                        {{ $loop->index + 1 }}
                                    </td>
                                    <td class="p-2">
                                        {{ $compte->Matriculeoucodepermanent }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                        {{ $compte->name }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $compte->email }}
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                                        {{ $compte->telephone }}
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ $compte->profil }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $comptes->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
