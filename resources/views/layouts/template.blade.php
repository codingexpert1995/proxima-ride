<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="/assets/favicon.png">
    <title>{{ config('app.name', 'Home') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @yield('style')
    <style>
        .tooltip .tooltiptext {
            width: fit-content;
            padding-left: 10px;
            padding-right: 10px;
        }

        .tooltiptext::after {
            content: "";
            border-width: 8px;
            border-style: solid;
            border-color: transparent transparent #2563eb transparent;
            position: absolute;
            top: -15px;
            left: 45%;
        }

        #notification-container {
            position: fixed;
            bottom: 10px;
            right: 10px;
            width: 300px;
        }

        .notification {
            background: #fff;
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }
    </style>
</head>

<body>
    <div class="ridesharing font-sans text-gray-900 antialiased flex flex-col h-full min-h-screen ">
        @include('layouts.inc.navbar')

        <div id="notification-container"></div>

        <div class="flex-auto">
            @yield('content')
        </div>

        <div class="hidden md:block">
            <button type="button" onclick="toggleModal('modal-id')" class="hideLanguageIcon">
                <div class="fixed bottom-14 right-3 z-30">
                    <span
                        class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-gray-600/50 cursor-pointer">
                        <span class="font-semibold text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.5 21l5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 016-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 01-3.827-5.802">
                                </path>
                            </svg>
                        </span>
                    </span>
                </div>
            </button>
        </div>
        <button type="button" data-mdb-ripple="true" data-mdb-ripple-color="light"
            class="hideTopIcon inline-block p-3 w-10 h-10 z-20 fixed bottom-2 right-5 bg-gray-600/50 text-white font-medium text-xs leading-tight uppercase rounded-full shadow-md hover:bg-gray-600 hover:shadow-lg focus:bg-gray-600 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-gray-600 active:shadow-lg transition duration-150 ease-in-out"
            id="btn-back-to-top">
            <svg aria-hidden="true" focusable="false" data-prefix="fas" class="w-4 h-4" role="img"
                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                <path fill="currentColor"
                    d="M34.9 289.5l-22.2-22.2c-9.4-9.4-9.4-24.6 0-33.9L207 39c9.4-9.4 24.6-9.4 33.9 0l194.3 194.3c9.4 9.4 9.4 24.6 0 33.9L413 289.4c-9.5 9.5-25 9.3-34.3-.4L264 168.6V456c0 13.3-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24V168.6L69.2 289.1c-9.3 9.8-24.8 10-34.3.4z">
                </path>
            </svg>
        </button>

        @include('layouts.inc.footer')
    </div>

    <div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 outline-none focus:outline-none justify-center items-center"
        id="modal-id">
        <div class="relative w-full my-6 mx-auto max-w-2xl animate__animated animate__fadeIn">
            <!--content-->
            <div
                class="relative animate__animated animate__fadeIn rounded-lg shadow border-0 flex flex-col w-full bg-white outline-none focus:outline-none max-w-2xl w-full">
                <!--header-->
                <div class="flex items-center justify-between p-4 border-b rounded-t">
                    <h3 class="can-edu-h3 mb-0">Select website language</h3>
                    <div>
                        <button type="button"
                            class="mt-1 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-full border border-primary text-sm p-1 ml-auto inline-flex items-center"
                            data-modal-hide="defaultModal" onclick="toggleModal('modal-id')">
                            <svg aria-hidden="true" class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                </div>
                <!-- Modal body -->
                <div class="p-6 space-y-6">
                    <div class="flex flex-wrap gap-8">
                        @foreach ($languages as $language)
                            @php
                                $languageParameter = 'lang';
                                $currentRoute = app('router')->getCurrentRoute();

                                // Get the parameters from the current route
                                $routeParams = $currentRoute->parameters();

                                // Add lang parameter
                                $routeParams['lang'] = $language->abbreviation;

                                // Preserve existing query parameters
                                $queryParameters = request()->query();
                                $routeParams = array_merge($routeParams, $queryParameters);

                                // Generate the URL
                                if ($currentRoute->getName() === 'news_detail') {
                                    $languageUrl = route('news', ['lang' => $language->abbreviation]);
                                } else {
                                    $languageUrl = route($currentRoute->getName(), $routeParams);
                                }
                            @endphp
                            <div>
                                <a href="{{ $languageUrl }}" class="space-y-2">
                                    <img class="mx-auto" src="{{ $language->flag_icon }}"
                                        style="width: 32px; height: 32px;">
                                    <span
                                        class="pt-2 @isset($selectedLanguage){{ $selectedLanguage->name === $language->name ? 'text-primary font-medium' : 'text-gray-700 font-normal' }}@endisset">{{ $language->name }}</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hidden opacity-25 fixed inset-0 z-40 bg-black" id="modal-id-backdrop"></div>

    @php
        $logoutPage = App\Models\LogoutSettingDetail::where('language_id', $selectedLanguage->id)->first();
    @endphp
    <div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 outline-none focus:outline-none justify-center items-center"
        id="logout-modal">
        <div class="relative h-screen my-6 mx-auto flex items-center justify-center w-full w-full">
            <!--content-->
            <div
                class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <button type="button" onclick="toggleModal('logout-modal')"
                    class="absolute top-3 right-3 text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start justify-center">
                        <!-- <div
                            class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-10 sm:w-10 bg-green-500">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-lg text-white w-8 h-8" viewBox="0 0 16 16">
                                <path d="M7.005 3.1a1 1 0 1 1 1.99 0l-.388 6.35a.61.61 0 0 1-1.214 0zM7 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0"/>
                            </svg>
                        </div> -->
                    </div>
                    <div class="text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <div class="">
                            <h3 class="text-3xl text-center font-FuturaMdCnBT font-medium text-gray-900 mb-4"
                                id="modal-title">{!! session('heading') !!}</h3>
                        </div>
                        <div class="mt-2 w-full">
                            <p class="can-exp-p text-center">
                                {{ $logoutPage->confirmation_message_heading ?? 'Are you sure you want to log out?' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="px-4 pb-6 pt-4 flex items-center space-x-2 sm:space-x-4 sm:px-6 justify-center">
                    <a href="{{ route('logout', ['lang' => optional($selectedLanguage)->abbreviation]) }}"
                        class="inline-flex w-full justify-center rounded bg-greenXS px-3 py-2 font-FuturaMdCnBT text-lg font-medium text-white whitespace-nowrap hover:text-white hover:shadow-lg shadow-sm hover:bg-greenXS sm:ml-3 sm:w-24">{{ $logoutPage->confirmation_yes_label ?? 'Yes' }}</a>
                    <button type="button" onclick="toggleModal('logout-modal')"
                        class="button-exp-fill min-w-24">{{ $logoutPage->confirmation_no_label ?? 'No, stay logged in' }}</button>
                </div>
            </div>
        </div>
    </div>
    <div class="hidden opacity-25 fixed inset-0 z-40 bg-black" id="logout-modal-backdrop"></div>

    <script src="https://unpkg.com/@popperjs/core@2.9.1/dist/umd/popper.min.js" charset="utf-8"></script>
    <script type="text/javascript">
        function toggleModal(modalID) {
            document.getElementById(modalID).classList.toggle("hidden");
            document.getElementById(modalID + "-backdrop").classList.toggle("hidden");
            document.getElementById(modalID).classList.toggle("flex");
            document.getElementById(modalID + "-backdrop").classList.toggle("flex");
        }
    </script>

    <script>
        window.addEventListener('scroll', function() {
            // if (window.pageYOffset > 0) {
            if (window.scrollY > 0) {
                document.getElementById("navbar").style.padding = "4px 0";
                document.getElementById("navbar").style.transition = "all 500ms ease-in-out";


            } else {
                document.getElementById("navbar").style.padding = "8px 0";
                document.getElementById("navbar").style.transition = "all 500ms ease-in-out";
            }
        })

        // const dropdownButton = document.getElementById('dropdownDefaultButton');
        const dropdownMobileButton = document.getElementById('dropdownMobileButton');
        const dropdownProfileButton = document.getElementById('dropdownProfileButton');
        const dropdownNotificationButton = document.getElementById('dropdownNotificationButton');
        // const dropdown = document.getElementById('dropdown');
        const dropdownMobile = document.getElementById('dropdown_mobile');
        const dropdownProfile = document.getElementById('dropdown_profile');
        const dropdownNotification = document.getElementById('dropdown_notification');

        // Add a click event listener to the button
        if (dropdownMobileButton) {
            dropdownMobileButton.addEventListener('click', function() {
                // Toggle the "hidden" class on the dropdown to show/hide it
                dropdownMobile.classList.toggle('hidden');
            });
        }
        if (dropdownProfileButton) {
            dropdownProfileButton.addEventListener('click', function() {
                // Toggle the "hidden" class on the dropdown to show/hide it
                dropdownProfile.classList.toggle('hidden');
            });
        }
        if (dropdownNotificationButton) {
            dropdownNotificationButton.addEventListener('click', function() {
                // Toggle the "hidden" class on the dropdown to show/hide it
                dropdownNotification.classList.toggle('hidden');
            });
        }

        // Close the dropdown when clicking outside of it
        document.addEventListener('click', function(event) {
            if (dropdownMobileButton) {
                if (!dropdownMobileButton.contains(event.target) && !dropdownMobile.contains(event.target)) {
                    dropdownMobile.classList.add('hidden');
                }
            }
        });
        document.addEventListener('click', function(event) {
            if (dropdownProfileButton) {
                if (!dropdownProfileButton.contains(event.target) && !dropdownProfile.contains(event.target)) {
                    dropdownProfile.classList.add('hidden');
                }
            }
        });
        document.addEventListener('click', function(event) {
            if (dropdownNotificationButton) {
                if (!dropdownNotificationButton.contains(event.target) && !dropdownNotification.contains(event
                        .target)) {
                    dropdownNotification.classList.add('hidden');
                }
            }
        });

        // Prevent clicks within the dropdown from closing it
        if (dropdownMobile) {
            dropdownMobile.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        }
        if (dropdownProfile) {
            dropdownProfile.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        }
        if (dropdownNotification) {
            dropdownNotification.addEventListener('click', function(event) {
                event.stopPropagation();
            });
        }

        // JavaScript function to toggle the navbar
        function toggleNavbar() {
            var navbar = document.getElementById("navbar-default");
            if (navbar.style.display === "block") {
                navbar.style.display = "none";
            } else {
                navbar.style.display = "block";
                var profilebar = document.getElementById("profilebar-default");
                if (profilebar.style.display === "block") {
                    profilebar.style.display = "none";
                }
            }
        }

        // Add an event listener to the button to toggle the navbar
        var toggleButton = document.querySelector('[data-collapse-toggle="navbar-default"]');
        toggleButton.addEventListener("click", toggleNavbar);

        function toggleProfilebar() {
            var profilebar = document.getElementById("profilebar-default");
            if (profilebar.style.display === "block") {
                profilebar.style.display = "none";
            } else {
                profilebar.style.display = "block";
                var navbar = document.getElementById("navbar-default");
                if (navbar.style.display === "block") {
                    navbar.style.display = "none";
                }
            }
        }

        // Add an event listener to the button to toggle the navbar
        var toggleProfileButton = document.querySelector('[data-collapse-toggle="profilebar-default"]');
        toggleProfileButton.addEventListener("click", toggleProfilebar);

        // Get the button
        const btn = document.getElementById('btn-back-to-top');

        // Add scroll event listener
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                btn.classList.add('show');
            } else {
                btn.classList.remove('show');
            }
        });

        // Add click event listener to the button
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            // Smooth scroll to the top
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

    <script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/firebase-messaging-sw.js')
                .then(function(registration) {
                    console.log('Service Worker registration successful with scope: ', registration.scope);
                }).catch(function(err) {
                    console.log('Service Worker registration failed: ', err);
                });
        }

        // Your web app's Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyBZT7ai59WwGow0PZWm_SpRd3oVqWfsg1Y",
            authDomain: "proxima-ride-app.firebaseapp.com",
            projectId: "proxima-ride-app",
            storageBucket: "proxima-ride-app.appspot.com",
            messagingSenderId: "663185542429",
            appId: "1:663185542429:web:83293e957423573c3565f4",
            measurementId: "G-33E79Y4BN5"
        };

        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        const messaging = firebase.messaging();

        // Check if user is authenticated (Example: Adjust this to your own authentication check)
        const userIsLoggedIn = {!! json_encode(auth()->check()) !!}; // Assuming you have an auth check in your Laravel blade

        if (userIsLoggedIn) {
            initFirebaseMessagingRegistration();
        }

        function initFirebaseMessagingRegistration() {
            messaging.requestPermission().then(function() {
                return messaging.getToken()
            }).then(function(token) {
                axios.post("{{ route('fcmToken') }}", {
                    _method: "PATCH",
                    token
                }).then(({
                    data
                }) => {
                    console.log(data);
                }).catch(({
                    response: {
                        data
                    }
                }) => {
                    console.error(data);
                });

            }).catch(function(err) {
                console.log(`Token Error :: ${err}`);
            });
        }

        // Foreground message handler
        messaging.onMessage(function(payload) {
            console.log('Message received. ', payload);
            // Display notification in the DOM or use the Notification API
            const notificationTitle = '';
            const notificationOptions = {
                body: payload.notification.body,
                icon: payload.notification.icon
            };

            if (Notification.permission === 'granted') {
                new Notification(notificationTitle, notificationOptions);
            }

            // Optionally, display the notification in a div
            const notificationContainer = document.getElementById('notification-container');
            if (notificationContainer) {
                const notificationElement = document.createElement('div');
                notificationElement.classList.add('notification');
                notificationElement.innerHTML = `
                    <p>${notificationOptions.body}</p>
                `;
                notificationContainer.appendChild(notificationElement);
            }
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function openModal(id) {
            $('#delete_message_confirmation').removeClass('hidden');
            $('#notificationId').val(id);
        }

        function closeNotificationModal(id) {
            $('#delete_message_confirmation').addClass('hidden');
            $('#notificationId').val();
        }

        function delete_notification() {

            // console.log();
            $.ajax({
                url: "{{ route('delete_notifications', ['lang' => $selectedLanguage->abbreviation]) }}",
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: $('#notificationId').val()
                },
                success: function(response) {
                    // alert('Notification deleted successfully');
                    // $('#notification-' + id).remove(); // Remove from DOM
                    window.location.reload();
                },
                error: function(xhr) {
                    console.error(xhr);
                    alert('Failed to delete notification');
                }
            });
        }
    </script>
    @yield('script')
</body>

</html>
