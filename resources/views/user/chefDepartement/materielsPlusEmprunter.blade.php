@extends('user.chefDepartement.base')

@section('content')
    <div class=" sm:ml-64">
        <div class="p-2 mt-2 overflow-auto border-2 border-gray-200 border-dashed rounded-lg dark:border-gray-700">
            <div class="mt-5">
                <div class="flex justify-between w-full p-2 bg-white shadow-xl rounded-xl">
                    <div class="">
                        <strong class="px-3 py-1 text-gray-500">
                            Vous pouvez générer un pdf contenant tout l'inventaire des
                            matériels les plus empruntés
                        </strong>
                    </div>
                    <div>
                        <a href="{{ route('rapport.materiels-plus-empruntes') }}"
                            class="px-3 py-1 text-white bg-blue-700 rounded-md hover:bg-blue-600">Télécharger</a>
                    </div>
                </div>
                <div class="relative p-3 mt-4 overflow-x-auto bg-white shadow-md sm:rounded-lg">
                    <div class="text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400">
                        <h3 class="py-2 text-3xl font-extrabold text-center text-blue-700 uppercase bg-gray-200">Liste
                            des
                            matériels les plus empruntés
                        </h3>
                    </div>
                    <table class="w-full overflow-auto text-sm text-left text-gray-500 rtl:text-right dark:text-gray-400">

                        <thead class="text-xs text-white uppercase bg-blue-700 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th>#</th>
                                <th scope="col" class="px-6 py-3">
                                    Nom du matériel
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Nombre d'emprunt
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td class="px-6 py-4">{{ $item['nom'] }}</td>
                                    <td class="px-6 py-4">{{ $item['totalEmprunts'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
