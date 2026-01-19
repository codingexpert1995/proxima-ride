@extends('layouts.template')

@section('content')

<div class="mx-auto max-w-2xl lg:max-w-4xl my-6">
    @if(session('error'))
        <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0 w-full">
                    <div
                        class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg w-full">
                        <button type="button" onclick="closeModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start justify-center">
                                <!-- <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full sm:mx-0 sm:h-10 sm:w-10 bg-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclamation-lg text-white w-8 h-8" viewBox="0 0 16 16">
                                        <path d="M7.005 3.1a1 1 0 1 1 1.99 0l-.388 6.35a.61.61 0 0 1-1.214 0zM7 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0"/>
                                    </svg>
                                </div> -->
                            </div>
                            <div class="text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <div class="">
                                    <h3 class="text-3xl text-center font-FuturaMdCnBT font-medium text-gray-900 mb-4" id="modal-title">{!! session('heading') !!}</h3>
                                </div>
                                <div class="mt-2 w-full">
                                    <p class="can-exp-p text-center">{!! session('error') !!}</p>
                                </div>
                            </div>
                        </div>
                        <div class="px-4 pb-6 pt-4 sm:flex sm:flex-row-reverse sm:px-6 justify-center">
                            <a href="" class="inline-flex w-full justinline-flex justify-center rounded bg-red-500 px-3 py-2 font-FuturaMdCnBT text-lg font-medium text-white hover:text-white hover:shadow-lg shadow-sm hover:bg-red-400 sm:ml-3 sm:w-24">Close</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div class="bg-white rounded p-4 w-full col-span-12 md:col-span-9 mx-auto">
        <div class="bg-white border border-gray-100 pb-8 px-4 shadow rounded-md sm:px-10 my-4">
        <div class="pb-2 flex items-center justify-center">
            <h1 class="mb-0">
                @isset($step4Page->main_heading)
                    {{ $step4Page->main_heading }}
                @endisset
            </h1>
        </div>

            <p class="text-black">
                @isset($step4Page->main_label)
                    {{ $step4Page->main_label }}
                @endisset
            </p>

        <form method="POST" action="{{ route('step5to5.update',$user->id) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4 mt-4">
                <div class="us_number mt-2">
                    <label for="">
                        @isset($step4Page->phone_label)
                            {{ $step4Page->phone_label }}
                        @endisset
                    </label>
                    <div class="flex flex-col sm:flex-col md:flex-row lg:flex-row items-start gap-4 mt-1">
                        <div class="w-full md:w-3/6">
                            <select name="country" id="country-dropdown"
                            class="bg-white text-base lg:text-lg block mt-1 border p-1.5 w-full rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 placeholder:text-gray-900  {{ $errors->has('country') ? 'border-red-500' : '' }}">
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
                        
                        <div class="w-full md:w-2/6">
                            <input type="tel" name="country_code" value="{{ old('country_code', '+1') }}" maxlength="5" class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 {{ $errors->has('country_code') ? 'border-red-500' : '' }}">
                            @error('country_code')
                              <div class="relative tooltip -bottom-4 group-hover:flex">
                                <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                    <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                </div>
                              </div>
                            @enderror
                        </div>
                        <div class="w-full md:w-4/6">
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 {{ $errors->has('phone') ? 'border-red-500' : '' }}">
                            @error('phone')
                              <div class="relative tooltip -bottom-4 group-hover:flex">
                                <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                    <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                </div>
                              </div>
                            @enderror
                        </div>
                    </div>
                    @error('full_phone')
                      <div class="relative tooltip -bottom-4 group-hover:flex">
                        <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                        </div>
                      </div>
                    @enderror

                </div>

                    <div class="mt-4 flex flex-col sm:flex-col md:flex-row lg:flex-row items-center gap-2 justify-center md:col-span-2">
                        <button type="submit" name="action" value="send" class="button-exp-fill w-32">
                            @isset($step4Page->verify_button_label)
                                {{ $step4Page->verify_button_label }}
                            @endisset
                        </button>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('profile', ['lang' => $selectedLanguage->abbreviation]) }}" class="button-exp-fill w-32">
                                @isset($step4Page->skip_button_label)
                                    {{ $step4Page->skip_button_label }}
                                @endisset
                            </a>
                            <button type="submit" name="action" value="save" class="button-exp-fill w-32">
                                @isset($step4Page->save_button_label)
                                    {{ $step4Page->save_button_label }}
                                @endisset
                            </button>
                        </div>
                    </div>
            </div>
        </form>
        </div>
    </div>
</div>

@endsection

@section('script')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    function closeModal() {
    // Hide all modals
    document.querySelectorAll('.relative.z-50').forEach(modal => {
        modal.style.display = 'none';
    });

    // Also remove any session messages from the URL
    if (window.history.replaceState) {
        const cleanUrl = window.location.href.split('?')[0];
        window.history.replaceState({}, document.title, cleanUrl);
    }
}
    document.addEventListener('click', function(event) {
    if (event.target.classList.contains('fixed') && event.target.classList.contains('inset-0')) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    function loadStatesByCountry(countryId, selectedState) {
        $.ajax({
            url: "{{ url('get-states-by-country') }}",
            type: "POST",
            data: {
                country_id: countryId,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#state-dropdown').html('<option value="">Select State</option>');
                $.each(result.states, function(key, value) {
                    var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                    if (value.id == selectedState) {
                        option.prop('selected', true);
                    }
                    $("#state-dropdown").append(option);
                });
                $('#city-dropdown').html('<option value="">Select State First</option>');
            }
        });
    }
    function loadCitiesByState(selectedState, selectedCity) {
        $.ajax({
            url: "{{ url('get-cities-by-state') }}",
            type: "POST",
            data: {
                state_id: selectedState,
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(result) {
                $('#city-dropdown').html('<option value="">Select City</option>');
                $.each(result.cities, function(key, value) {
                    var option = $('<option value="' + value.id + '">' + value.name + '</option>');
                    if (value.id == selectedCity) {
                        option.prop('selected', true);
                    }
                    $("#city-dropdown").append(option);
                });
            }
        });
    }

    $(document).ready(function() {
        var countryId = $('#country-dropdown').val();
        if (countryId) {
            var selectedState = "{{ old('state', $user->state) }}";
            loadStatesByCountry(countryId, selectedState);
            if (selectedState) {
                var selectedCity = "{{ old('city', $user->city) }}";
                loadCitiesByState(selectedState, selectedCity);
            }
        }

        $('#country-dropdown').on('change', function() {
            var country_id = this.value;
            $("#state-dropdown").html('');
            $.ajax({
                url:"{{url('get-states-by-country')}}",
                type: "POST",
                data: {
                    country_id: country_id,
                    _token: '{{csrf_token()}}'
                },
                dataType : 'json',
                success: function(result){
                    $('#state-dropdown').html('<option value="">Select State</option>');
                    $.each(result.states,function(key,value){
                        $("#state-dropdown").append('<option value="'+value.id+'">'+value.name+'</option>');
                    });
                    $('#city-dropdown').html('<option value="">Select State First</option>');
                }
            });
        });

        $('#state-dropdown').on('change', function() {
            var state_id = this.value;
            $("#city-dropdown").html('');
            $.ajax({
                url:"{{url('get-cities-by-state')}}",
                type: "POST",
                data: {
                    state_id: state_id,
                    _token: '{{csrf_token()}}'
                },
                dataType : 'json',
                success: function(result){
                    $('#city-dropdown').html('<option value="">Select City</option>');
                    $.each(result.cities,function(key,value){
                        $("#city-dropdown").append('<option value="'+value.id+'">'+value.name+'</option>');
                    });
                }
            });
        });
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
</script>

@endsection
