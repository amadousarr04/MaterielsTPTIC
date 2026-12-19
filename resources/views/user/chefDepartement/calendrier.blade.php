@extends('user.chefDepartement.base')

@section('content')
    <div class="mt-5 sm:ml-64">
        <div class="p-4 mt-2 border-2 rounded-lg dark:border-gray-700">
            <div class="mt-0">
                <div class="p-2 m-0 bg-white rounded-xl">
                    <div class="mt-4">
                        @if (session('success'))
                            <div class="alert alert-success">
                                <div id="toast-success"
                                    class="flex items-center w-full p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                                    role="alert">
                                    <div
                                        class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="currentColor" viewBox="0 0 20 20">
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
                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 14 14">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endif
                        @if (session('error'))
                            <div id="alert-2"
                                class="flex items-center p-4 mb-4 text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
                                role="alert">
                                <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                                </svg>
                                <span class="sr-only">Info</span>
                                <div class="text-sm font-medium ms-3">
                                    {{ session('error') }}
                                </div>
                                <button type="button"
                                    class="ms-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg focus:ring-2 focus:ring-red-400 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8 dark:bg-gray-800 dark:text-red-400 dark:hover:bg-gray-700"
                                    data-dismiss-target="#alert-2" aria-label="Close">
                                    <span class="sr-only">Close</span>
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                    <div class="container px-4 mx-auto">
                        <div class="mx-auto mt-6 overflow-hidden ">
                            <div class="flex justify-between">
                                <h2 class="text-2xl font-bold whitespace-nowrap">Calendrier des Emprunts</h2>
                            </div>
                            <div id='calendar' class="mt-4"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var emprunts = @json($emprunts); // Assurez-vous que les emprunts sont passés à la vue

            var events = [];

            emprunts.forEach(function(emprunt) {
                var bgColor = getRandomColor();

                var event = {
                    title: emprunt.materiel, // Afficher le nom du matériel emprunté
                    start: emprunt.datePrise, // Date de début de l'emprunt
                    end: emprunt.dateRetour, // Date de fin de l'emprunt
                    backgroundColor: bgColor,
                    borderColor: bgColor,
                    extendedProps: {
                        utilisateur: emprunt.utilisateur // Nom de l'utilisateur qui a emprunté
                    }
                };

                events.push(event);
            });

            $('#calendar').fullCalendar({
                locale: 'fr',
                editable: false,
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaWeek,agendaDay'
                },
                events: events,
                // eventRender: function(event, element) {
                //     element.qtip({
                //         content: {
                //             text: `Emprunté par: ${event.extendedProps.utilisateur}`
                //         },
                //         style: {
                //             classes: 'qtip-dark qtip-shadow'
                //         }
                //     });
                // }
            });
        });

        // Fonction pour obtenir une couleur aléatoire
        function getRandomColor() {
            var letters = '0123456789ABCDEF';
            var color = '#';
            for (var i = 0; i < 6; i++) {
                color += letters[Math.floor(Math.random() * 16)];
            }
            return color;
        }
    </script>
@endsection
