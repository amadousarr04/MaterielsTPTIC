<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between font-body">
            <div>
                <button type="button" onClick=" history.back();" class="inline text-black hover:text-blue-700">
                    <svg class="inline w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14M5 12l4-4m-4 4 4 4" />
                    </svg>Retour
                </button>

            </div>
            <div>
                <h2 class="text-3xl font-semibold leading-tight text-blue-700 uppercase">
                    {{ __('Modification du mot de passe ') }}
                </h2>
            </div>
            <div>

            </div>
        </div>

    </x-slot>

    <div class="py-12 font-body">
        <div class="mx-auto space-y-6 max-w-7xl sm:px-6 lg:px-8">
            {{-- <div class="p-4 bg-white shadow sm:p-8 sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div> --}}
            <div
                class="flex justify-center p-8 bg-white bg-center bg-no-repeat bg-cover rounded-lg shadow-lgbg-cover bg-[50%] bg-no-repeat bg-[url('../../public/assets/images/others/ap2.jpg')]">
                <div class="max-w-xl p-6 bg-white rounded-lg bg-opacity-90">
                    <div class="flex items-center mb-4 ">
                        <svg class="w-6 h-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 10-8 0 4 4 0 008 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-800"><small class="px-3">Nom complet :</small>
                            {{ Auth::user()->name }}</h3>
                    </div>
                    <div class="flex items-center mb-4">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                        </svg>

                        <h3 class="text-xl font-semibold text-gray-800"><small class="px-3">Email :</small>
                            {{ Auth::user()->email }}</h3>
                    </div>
                    <div class="flex items-center mb-4">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.427 14.768 17.2 13.542a1.733 1.733 0 0 0-2.45 0l-.613.613a1.732 1.732 0 0 1-2.45 0l-1.838-1.84a1.735 1.735 0 0 1 0-2.452l.612-.613a1.735 1.735 0 0 0 0-2.452L9.237 5.572a1.6 1.6 0 0 0-2.45 0c-3.223 3.2-1.702 6.896 1.519 10.117 3.22 3.221 6.914 4.745 10.12 1.535a1.601 1.601 0 0 0 0-2.456Z" />
                        </svg>

                        <h3 class="text-xl font-semibold text-gray-800"><small class="px-3">Téléphone :</small>
                            {{ Auth::user()->telephone }}</h3>
                    </div>
                    <div class="flex items-center mb-4">
                        <svg class="w-6 h-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c1.104 0 2 .896 2 2s-.896 2-2 2-2-.896-2-2 .896-2 2-2zm0 6c2.209 0 4 1.791 4 4H8c0-2.209 1.791-4 4-4zM4 4h16M4 20h16">
                            </path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-800"><small class="px-3">Profil :</small>
                            {{ Auth::user()->profil }}</h3>
                    </div>
                </div>
            </div>


            <div
                class="flex justify-center p-4 bg-white shadow sm:p-8 sm:rounded-lg bg-cover bg-[100%] bg-no-repeat bg-[url('../../public/assets/images/others/ap.svg')]">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            {{--
            <div class="p-4 bg-white shadow sm:p-8 sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>
