@extends('layouts.template')

@section('content')
    <div class="grid grid-cols-12 gap-4 md:container md:mx-auto  my-6 md:my-10 xl:my-14 px-4 xl:px-0">
        @include('layouts.inc.profile_sidebar')

        <div class="bg-white border rounded p-4 border-gray-200 w-full col-span-12 lg:col-span-9 shadow">
            @if (session('message'))
                <div id="myModal" class="relative z-50" id="delete_message_confirmation" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div onclick="closeModal()"  class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                        <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0 w-full">
                            <div class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                <button type="button" onclick="closeModal()"  class="absolute top-3 right-3 text-gray-400 hover:text-gray-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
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
                                        <div class="mt-2 w-full">
                                            <p class="can-exp-p text-center">{{ session('message') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-4 pb-6 pt-4 flex items-center space-x-2 sm:space-x-4 sm:px-6 justify-center">
                                <input type="hidden" id="notificationId" value="3094">
                                    <a href="#" onclick="closeModal()"  class="button-exp-fill">Close </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div id="myModal" class="relative z-50" id="delete_message_confirmation" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div onclick="closeModal()"  class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                        <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0 w-full">
                            <div class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                <button type="button" onclick="closeModal()"  class="absolute top-3 right-3 text-gray-400 hover:text-gray-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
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
                                        <div class="mt-2 w-full">
                                            <p class="can-exp-p text-center">{{ session('error') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-4 pb-6 pt-4 flex items-center space-x-2 sm:space-x-4 sm:px-6 justify-center">
                                <input type="hidden" id="notificationId" value="3094">
                                    <a href="#" onclick="closeModal()"  class="button-exp-fill">Close </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class=" pb-2">
                <h1 class="mb-0">
                    @isset($phoneSetting->main_heading)
                        {{ $phoneSetting->main_heading }}
                    @endisset
                </h1>
                <p class="text-gray-900">
                    @isset($phoneSetting->phone_no_description_text)
                        {!! $phoneSetting->phone_no_description_text !!}
                    @endisset
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-1 w-full gap-4 mt-4">
                @foreach ($phone_numbers as $phone_number)
                    <div>
                        @if ($phone_number->verified === '1')
                            <p>
                                @isset($phoneSetting->verified_number_label)
                                    {{ $phoneSetting->verified_number_label }}
                                @endisset
                            </p>
                        @else
                            <p>
                                @isset($phoneSetting->unverified_number_label)
                                    {{ $phoneSetting->unverified_number_label }}
                                @endisset
                            </p>
                        @endif
                        <div
                            class="flex flex-col sm:flex-col md:flex-row lg:flex-row justify-between items-center gap-2 mt-1 border p-2 md:p-1.5 w-full text-base lg:text-lg text-left bg-gray-50 rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                            <div class="w-full">
                                {{-- <label for="">Country <span class="text-red-500">*</span></label> --}}
                                <select disabled name="country" id="country-dropdown"
                                    class="bg-white text-base lg:text-lg block mt-1 border p-1.5 w-full rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 placeholder:text-gray-900 {{ $errors->has('country') ? 'border-red-500' : '' }}">
                                    <option value="">Select your country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            {{ old('country', $phone_number->country_id) == $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country')
                                    <div class="relative tooltip -bottom-4 group-hover:flex">
                                        <div role="tooltip"
                                            class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded">
                                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                        </div>
                                    </div>
                                @enderror
                            </div>
                            <p class="w-full text-center">{{ $phone_number->phone }}</p>
                            <div class="w-full">
                                @if ($phone_number->verified === '1')
                                    @if ($phone_number->default !== '1')
                                        <div class="flex items-center space-x-1">
                                            <a href="{{ route('phone.set_default', $phone_number->id) }}"
                                                class="button-exp-fill py-1.5 w-36 px-2 text-center inline-block ">
                                                @isset($phoneSetting->set_as_default_label)
                                                    {{ $phoneSetting->set_as_default_label }}
                                                @endisset
                                            </a>
                                            <a href="{{ route('phone.destroy', $phone_number->id) }}"
                                                class="delete-button button-exp-fill py-1.5 w-36 px-2 text-center inline-block ">
                                                @isset($phoneSetting->delete_button_text)
                                                    {{ $phoneSetting->delete_button_text }}
                                                @endisset
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <div class="flex items-center space-x-1">
                                        <a href="{{ route('send_verification_code', $phone_number->id) }}"
                                            class="button-exp-fill py-1.5 w-36 px-2 text-center inline-block ">
                                            @isset($phoneSetting->web_send_verification_code_button_text)
                                                {{ $phoneSetting->web_send_verification_code_button_text }}
                                            @endisset
                                        </a>
                                        <a href="{{ route('phone.destroy', $phone_number->id) }}"
                                            class="delete-button button-exp-fill py-1.5 w-36 px-2 text-center inline-block ">
                                            @isset($phoneSetting->delete_button_text)
                                                {{ $phoneSetting->delete_button_text }}
                                            @endisset
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="flex justify-center mt-2">
                    <button id="showForm" type="button"
                        @if ($errors->any()) class="button-exp-fill hidden" @else class="button-exp-fill w-fit" @endif>Add
                        new phone number</button>
                </div>

                <form id="addForm" method="POST" action="{{ route('phone.store') }}"
                    @if ($errors->any()) class="" @else class="hidden" @endif>
                    @csrf
                    <div class="mt-12">
                        <p>{{ $phoneSetting->add_another_phone_number_title ?? 'Add another phone number' }}</p>
                    </div>
                    <div class="mt-2">
                        <div class="flex flex-col sm:flex-col md:flex-row lg:flex-row items-start gap-4 mt-1">
                            <div class="w-full md:w-3/6">
                                <label for="">{{ $phoneSetting->country_id_label_web ?? 'Country' }} <span
                                        class="text-red-500">*</span></label>
                                <select name="country" id="country-dropdown"
                                    class="bg-white text-base lg:text-lg block mt-1 border p-1.5 w-full rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 placeholder:text-gray-900 {{ $errors->has('country') ? 'border-red-500' : '' }}">
                                    <option value="">Select your country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            {{ old('country', $user->country) == $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country')
                                    <div class="relative tooltip -bottom-4 group-hover:flex">
                                        <div role="tooltip"
                                            class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded">
                                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                        </div>
                                    </div>
                                @enderror
                            </div>

                            <div class="w-full md:w-3/6">

                                <label for="">{{ $phoneSetting->country_code_label_web ?? 'Country Code' }}<span
                                        class="text-red-500">*</span></label>
                                <input type="tel" name="country_code" value="{{ old('country_code', '+1') }}"
                                    maxlength="5"
                                    class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 {{ $errors->has('country_code') ? 'border-red-500' : '' }}">
                                @error('country_code')
                                    <div class="relative tooltip -bottom-4 group-hover:flex">
                                        <div role="tooltip"
                                            class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded">
                                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                        </div>
                                    </div>
                                @enderror
                            </div>
                            <div class="w-full md:w-4/6">
                                <label for="">{{ $phoneSetting->phone_number_label_web ?? 'Phone  number' }}<span
                                        class="text-red-500">*</span></label>
                                <input type="tel"
                                    pattern="[\+]?[\d\s\(\)-]+" name="phone" value="{{ old('phone') }}"
                                    class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 {{ $errors->has('phone') ? 'border-red-500' : '' }}">
                                @error('phone')
                                    <div class="relative tooltip -bottom-4 group-hover:flex">
                                        <div role="tooltip"
                                            class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded">
                                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                        </div>
                                    </div>
                                @enderror
                            </div>
                        </div>
                        @error('full_phone')
                            <div class="relative tooltip -bottom-4 group-hover:flex">
                                <div role="tooltip"
                                    class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded">
                                    <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                </div>
                            </div>
                        @enderror
                    </div>
                    <input type="hidden" id="error_count" value="{{ $errors->any() ?? '' }}">
                    <div class="mt-6 flex items-center space-x-4 justify-center">
                        <button type="submit" name="action" value="save" class="button-exp-fill">
                            @isset($phoneSetting->save_phoneno_button_text)
                                {{ $phoneSetting->save_phoneno_button_text }}
                            @endisset
                        </button>
                        <button type="submit" name="action" value="send" class="button-exp-fill">
                            @isset($phoneSetting->web_send_verification_code_button_text)
                                {{ $phoneSetting->web_send_verification_code_button_text }}
                            @endisset
                        </button>
                    </div>
                </form>
                {{-- <div class="hidden overflow-x-hidden overflow-y-auto fixed inset-0 z-50 outline-none focus:outline-none justify-center items-center" id="card-modal">
                <div class="relative h-screen my-6 mx-auto flex items-center justify-center w-full">
                    <!-- content -->
                    <div class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg w-full">
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <button type="button" id="hide-modal" class="absolute top-3 right-3 text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                            <div class="sm:flex sm:items-start justify-center">
                                <!-- <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-10 sm:w-10 bg-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-lg text-white w-8 h-8" viewBox="0 0 16 16">
                                        <path d="M7.005 3.1a1 1 0 1 1 1.99 0l-.388 6.35a.61.61 0 0 1-1.214 0zM7 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0"/>
                                    </svg>
                                </div> -->
                            </div>
                            <div class="text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <div class="">
                                    <h3 class="text-3xl text-center font-FuturaMdCnBT font-medium text-gray-900 mb-4" id="modal-title">Are you sure you want to delete this phone number?</h3>
                                </div>
                                <div class="mt-2 w-full">
                                    <p class="can-exp-p text-center">Are you sure you want to delete this phone number?</p>
                                </div>
                            </div>
                        </div>
                        <div class="px-4 pb-6 pt-4 flex items-center space-x-2 sm:space-x-4 sm:px-6 justify-center">
                            <a id="delete-card-link" href="#" class="inline-flex w-full justify-center rounded bg-red-500 px-3 py-2 font-FuturaMdCnBT text-lg font-medium text-white whitespace-nowrap hover:text-white hover:shadow-lg shadow-sm hover:bg-red-400 sm:ml-3 sm:w-24">Delete</a>
                            <button type="button" id="hide-modal" class="button-exp-fill sm:w-24">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="hidden opacity-25 fixed inset-0 z-40 bg-black" id="card-modal-backdrop"></div> --}}
                <div id="modal" class="relative z-50 hidden" aria-labelledby="modal-title" role="dialog"
                    aria-modal="true">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                        <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0 w-full">
                            <div
                                class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg w-full">
                                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                                <button type="button" onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                    <div class="sm:flex sm:items-start justify-center">
                                        <div class="text-3xl text-center font-FuturaMdCnBT text-black">
                                            Alert
                                        </div>
                                    </div>
                                    <div class="mt-2 w-full">
                                        <p class="text-center can-exp-p">Are you sure you want to remove this
                                            phone number from your profile? </p>
                                    </div>
                                </div>
                                <!--footer-->
                                <div class="px-4 pb-6 pt-4  sm:flex sm:flex-row-reverse sm:px-6 justify-center">
                                    <button type="button" id="hide-modal"
                                        class="no-button inline-flex w-full justinline-flex justify-center rounded bg-blue-500 px-3 py-2 font-FuturaMdCnBT text-lg font-medium text-white hover:text-white hover:shadow-lg shadow-sm hover:bg-blue-400 sm:ml-3 sm:w-auto">No,
                                        go back</button>
                                    <a id="delete-card-link"
                                        class="cursor-pointer yes-button inline-flex w-full justinline-flex justify-center rounded bg-blue-500 px-3 py-2 font-FuturaMdCnBT text-lg font-medium text-white hover:text-white hover:shadow-lg shadow-sm hover:bg-blue-400 sm:ml-3 sm:w-auto">Yes,
                                        remove it</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selectedLangForUrl" value="{{ $selectedLanguage->abbreviation }}">

            </div>

        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        function hideTooltip(parms) {
            if ($(this).parent().find('.tooltip').length > 0 && parms != 'label') {
                $(this).parent().find('.tooltip').addClass('hidden');
            }
            else if ($(this).parent().parent().find('.tooltip').length > 0 && parms != 'label') {
                $(this).parent().parent().find('.tooltip').addClass('hidden');
            }
            else if ($(this).parent().parent().parent().find('.tooltip').length > 0) {
                $(this).parent().parent().parent().find('.tooltip').addClass('hidden');
            }
        }

        const inputs = document.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('input', hideTooltip); // no parameter on input typing
        });

        const labels = document.querySelectorAll('label');
        labels.forEach(input => {
            input.addEventListener('click', function (e) {
                hideTooltip.call(this, 'label'); // pass 'testing' on label click
            });
        });
        
        // if (window.location.pathname === '/en/add-phone') {
        //   history.replaceState(null, '', '/en/phone'); // Change the URL back to /en/phone on page reload
        // }
        document.getElementById('showForm').addEventListener('click', function() {
            document.getElementById('addForm').style.display = 'block';
            this.style.display = 'none';
            const lang = document.getElementById('selectedLangForUrl').value;

        const newUrl = `/${lang}/add-phone`;
            history.pushState(null, '', newUrl);

        });
        document.getElementById('showForm').addEventListener('click', function() {
            document.getElementById('addForm').style.display = 'block';
            this.style.display = 'none';
        });

        let countryCodeInput = document.querySelector('input[name="country_code"]');
        let phoneInput = document.querySelector('input[name="phone"]');

        function limitInput() {
            let countryCode = countryCodeInput.value.replace(/\D/g, ''); // Remove non-digits
            let phoneNumber = phoneInput.value.replace(/\D/g, ''); // Remove non-digits
            let totalDigits = countryCode.length + phoneNumber.length;

            // Agar total digits 15 ya us se zyada ho to further typing block kar do
            if (totalDigits >= 16) {
                let remaining = 16 - countryCode.length;
                if (remaining < 0) remaining = 0;
                phoneInput.value = phoneNumber.substring(0, remaining);
            }
        }

        countryCodeInput.addEventListener('input', limitInput);
        phoneInput.addEventListener('input', limitInput);


        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-button'); // Target all delete buttons
            const modal = document.getElementById('modal');
            const backdrop = document.getElementById('card-modal-backdrop');
            const deleteLink = document.getElementById('delete-card-link');
            const hideModalButton = document.getElementById('hide-modal');

            let deleteUrl = ''; // Variable to store the delete URL

            // Show the modal when a delete button is clicked
            deleteButtons.forEach(function(button) {
                button.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent immediate navigation

                    deleteUrl = event.target.href; // Get the delete URL
                    modal.classList.remove('hidden'); // Show modal and backdrop
                    backdrop.classList.remove('hidden');
                    modal.classList.add('block');
                    backdrop.classList.add('block');
                });
            });

            // Handle the "Delete" button inside the modal
            deleteLink.addEventListener('click', function() {
                window.location.href = deleteUrl; // Redirect to delete URL after confirmation
            });

            // Close the modal when the "Close" button is clicked
            hideModalButton.addEventListener('click', function() {
                modal.classList.add('hidden'); // Hide modal and backdrop
                backdrop.classList.add('hidden');
            });
        });

        

    function closeModal() {
        document.getElementById('modal').classList.add('hidden');
    }
    function closeModal() {
    const modal = document.getElementById('myModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}
    </script>
@endsection
