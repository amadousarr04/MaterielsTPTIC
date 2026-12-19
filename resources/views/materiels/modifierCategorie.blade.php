@extends('base')

@section('content')
    {{-- CODE DU PEUTIT MENU QUI S'AFFICHE POUR MODIFIER UNE CATEGORIE --}}
    <!-- Main modal -->

    <div class="relative px-1 mx-1 overflow-x-auto sm:rounded-lg w-max">
        <div>
            <h1
                class="mb-4 text-4xl font-extrabold leading-none tracking-tight text-center text-blue-700 md:text-4xl lg:text-4xl dark:text-white">
                MODIFICATION D'UNE CATEGORIE
            </h1>
        </div>


        <div class="overflow-x-hidden overflow-y-auto text-center">
            <form action="{{ route('modifierCategories.materiels') }}" method="POST">
                @csrf
                @method('POST')
                <input type="hidden" name="idCat" id="idCat" value="{{ $categories->id }}">
                <input type="text" value="{{ $categories->nomCat }}" name="nomCat"
                    class="text-white ml-3 sm:w-96 sm:ml-4 sm:mt-3 w-80  bg-gray-700 hover:bg-gray-700/90 focus:ring-4 focus:outline-none focus:ring-gray-700/50 font-medium rounded-lg text-md px-5 py-2.5 text-center inline-flex items-center dark:focus:ring-gray-700/55 me-2 mb-2">
                <input type="submit"
                    class="text-white ml-3 sm:w-96 sm:ml-4 sm:mt-3 w-80  bg-blue-700 hover:bg-blue-700/90 focus:ring-4 focus:outline-none focus:ring-blue-700/50 font-medium rounded-lg text-md px-5 py-2.5 text-center dark:focus:ring-blue-700/55 me-2 mb-2"
                    value="VALIDER LA MODIFICATION">
            </form>

        </div>
    </div>

    {{-- CODE DU PEUTIT MENU QUI S'AFFICHE --}}
@endsection
