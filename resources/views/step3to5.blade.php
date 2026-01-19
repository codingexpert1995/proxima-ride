@extends('layouts.template')

@section('content')

<div class="mx-auto max-w-2xl lg:max-w-4xl my-6">
    <div class="bg-white rounded p-4 w-full col-span-12 md:col-span-9 mx-auto">
        <div class="bg-white border border-gray-100 pb-8 px-4 shadow rounded-md sm:px-6 my-4">
            <div class="py-2 flex items-center justify-center">
                <h1 class="mb-0">
                    @isset($step3Page->main_heading)
                        {{ $step3Page->main_heading }}
                    @endisset
                </h1>
            </div>
            <h4 class="mb-4 text-red-500 font-FuturaMdCnBT text-center">
                {{ $step3Page->sub_heading ?? "Don’t forget your driver’s license below" }}
            </h4>
            <p for="" class=" text-black mt-8">
                {{ $step3Page->main_label ?? "If you are signing up as a driver, please note that to be eligible to post Pink Rides and Extra-Care Rides, you must state your vehicle details on every ride, and must upload a valid driver’s license " }}
            </p>
            <p for="" class=" text-black mt-8">
                {{ $step3Page->sub_main_label ?? "If you intend to use ProximaRide as a passenger only, then this point is not applicable to you. You may “Skip” it" }}
            </p>
            <div class="pb-2 flex items-center justify-start">
                <p class="text-red-500">*
                    @isset($step3Page->required_label)
                        {{ $step3Page->required_label }}
                    @endisset
                </p>
            </div>
            <form class="rounded-lg" method="POST" action="{{ route('step3to5.store',$user->id) }}" enctype="multipart/form-data">
                @csrf

                <div class="bg-primary text-white rounded-t-lg font-medium text-xl flex items-center justify-center space-x-2 p-4 font-FuturaMdCnBT">
                    {{ $step3Page->vehicle_section_heading ?? "Step 1 of 2 - Your vehicle information" }}
                </div>  

                <div class="bg-white rounded-b-lg overflow-hidden shadow-3xl grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4 p-4">
                    <div>
                        <label for="">
                            @isset($step3Page->make_label)
                                {{ $step3Page->make_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="make" value="{{ old('make') }}"
                            @isset($step3Page->make_placeholder)
                                placeholder="{{ $step3Page->make_placeholder }}"
                            @endisset
                            class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                        @error('make')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                    </div>
                    <div>
                        <label for="">
                            @isset($step3Page->model_label)
                                {{ $step3Page->model_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <input placeholder="Example: Honda, Toyota" type="text" name="model" value="{{ old('model') }}"
                            @isset($step3Page->model_placeholder)
                                placeholder="{{ $step3Page->model_placeholder }}"
                            @endisset
                            class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                        @error('model')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                    </div>
                    <div>
                        <label for="">
                            @isset($step3Page->vehicle_type_label)
                                {{ $step3Page->vehicle_type_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <select id="type" name="type"
                            class="block mt-1 border p-1.5 w-full rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">

                            <option value=""
                                {{ old('type') === '' ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_placeholder ?? "Select" }}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_convertible_value ?? 'Convertable' }}"
                                {{ old('type') === ($step3Page->vehicle_type_convertible_value ?? 'Convertable') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_convertible_text ?? "Convertable"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_coupe_value ??'Coupe' }}"
                                {{ old('type') === ($step3Page->vehicle_type_coupe_value ??'Coupe') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_coupe_text ?? "Coupe"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_hatchback_value ??'Hatchback' }}"
                                {{ old('type') === ($step3Page->vehicle_type_hatchback_value ??'Hatchback') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_hatchback_text ?? "Hatchback"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_minivan_value ??'Minivan' }}"
                                {{ old('type') === ($step3Page->vehicle_type_minivan_value ??'Minivan') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_minivan_text ?? "Minivan"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_sedan_value ??'Sedan' }}"
                                {{ old('type') === ($step3Page->vehicle_type_sedan_value ??'Sedan') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_sedan_text ?? "Sedan"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_station_wagon_value }}"
                                {{ old('type') === ($step3Page->vehicle_type_station_wagon_value ??'Station wagon') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_station_wagon_text ?? "Station wagon"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_suv_value ??'SUV' }}"
                                {{ old('type') === ($step3Page->vehicle_type_suv_value ??'SUV') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_suv_text ?? "SUV"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_truck_value ??'Truck' }}"
                                {{ old('type') === ($step3Page->vehicle_type_truck_value ??'Truck') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_truck_text ?? "Truck"}}
                            </option>
                            <option value="{{ $step3Page->vehicle_type_van_value ??'Van' }}"
                                {{ old('type') === ($step3Page->vehicle_type_van_value ??'Van') ? 'selected' : '' }}>
                                {{ $step3Page->vehicle_type_van_text ?? "Van"}}
                            </option>
                        </select>
                        @error('type')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                    </div>

                    <div>
                        <label for="">
                            @isset($step3Page->color_label)
                                {{ $step3Page->color_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="color" value="{{ old('color') }}" class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                        @error('color')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                    </div>

                    <div>
                        <label for="">
                            @isset($step3Page->license_label)
                                {{ $step3Page->license_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="liscense_no" value="{{ old('liscense_no') }}" class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                        @error('liscense_no')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                    </div>

                    <div>
                        <label for="">
                            @isset($step3Page->year_label)
                                {{ $step3Page->year_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="year" value="{{ old('year') }}" class=" block mt-1 border p-1.5 w-full rounded text-base md:text-lg border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                        @error('year')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                            <label for="" class="mb-2 block">
                                @isset($step3Page->photo_label)
                                    {{ $step3Page->photo_label }}
                                @endisset
                            </label>
                            {{-- <div class="flex flex-col items-center justify-center w-full">
                                <label for="dropzone-file h-52"
                                    class="flex flex-col items-center justify-center w-full h-auto border-2 border-gray-300 border-dashed rounded cursor-pointer bg-white hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        @if ($user->car_image != '')
                                        <img id="profile-image" src="{{ $user->car_image }}" class="w-32 h-32 rounded-full mb-4">
                                        @else
                                            <img id="profile-image" class="w-12 h-12 object-contain mb-4" src="{{ asset('assets/image-placeholder.png')}}">
                                        @endif
                                        <p class="text-base lg:text-lg text-gray-900">Car photo. 
                                            <span class="font-semibold text-primary">Choose file</span>
                                        </p>
                                        <p class="text-sm lg:text-base text-gray-900 font-normal text-center">
                                            (Allowed formats: JPG, JPEG. PNG, and GIF. 10MB max.)
                                        </p>
                                    </div>
                                    <input id="dropzone-file" name="image" type="file" onchange="previewImage(this)" class="hidden" />
                                    @if (session('uploaded_image'))
                                        <input type="hidden" name="existing_image" value="{{ session('uploaded_image') }}">
                                    @endif
                                </label>
                            </div> --}}
                            {{-- <div class="md:col-span-2"> --}}
                                <label for="dropzone-file"
                                    class="flex flex-col items-center justify-center w-full h-auto border-2 border-gray-300 border-dashed rounded cursor-pointer bg-white hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 p-4">
                                    <img id="profile-image" class="w-12 h-12 object-contain mb-3 cursor-pointer" src="{{ asset('assets/image-placeholder.png')}}">
                                    <p class="text-sm lg:text-lg text-gray-900">Vehicle photo 
                                        <span class="font-semibold text-primary"> 
                                            @isset($step3Page->mobile_photo_choose_file_label)
                                            {{ $step3Page->mobile_photo_choose_file_label }}
                                        @endisset    
                                        </span>
                                    </p>
                                    <p class="text-sm lg:text-base text-gray-900 font-normal">
                                        @isset($step3Page->photo_detail_label)
                                            {{ $step3Page->photo_detail_label }}
                                        @endisset
                                    </p>
                                </div>
                                    <input id="dropzone-file" name="image" type="file" onchange="previewImage(this)" class="hidden" />
                                </label>
                                    @error('image')
                                    <div class="relative tooltip -bottom-4 group-hover:flex">
                                        <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                        </div>
                                    </div>
                                @enderror
                        </div>

                    <div class="md:col-span-2">
                        <label for="car_type" class="text-gray-900 mb-2">
                            @isset($step3Page->fuel_label)
                                {{ $step3Page->fuel_label }}
                            @endisset
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="gap-4 md:gap-6 flex items-center mt-4">
                            <div class="flex items-center space-x-1.5 lg:space-x-2 mb-2">
                                <input id="" name="car_type" type="radio" value="Electric"
                                    {{ old('car_type') == 'Electric' ? 'checked' : '' }}
                                    class="h-5 w-5 border-gray-300 bg-gray-200 cursor-pointer text-indigo-600 focus:ring-indigo-600">
                                <label for="" class="block text-gray-900">
                                    @isset($step3Page->electric_option_label)
                                        {{ $step3Page->electric_option_label }}
                                    @endisset
                                </label>
                            </div>
                            <div class="flex items-center space-x-1.5 lg:space-x-2 mb-2">
                                <input id="" name="car_type" type="radio" value="Hybrid"
                                    {{ old('car_type') == 'Hybrid' ? 'checked' : '' }}
                                    class="h-5 w-5 border-gray-300 bg-gray-200 cursor-pointer text-indigo-600 focus:ring-indigo-600">
                                <label for="" class="block text-gray-900">
                                    @isset($step3Page->hybrid_option_label)
                                        {{ $step3Page->hybrid_option_label }}
                                    @endisset
                                </label>
                            </div>
                            <div class="flex items-center space-x-1.5 lg:space-x-2 mb-2">
                                <input id="" name="car_type" type="radio" value="Gas"
                                    {{ old('car_type') == 'Gas' ? 'checked' : '' }}
                                    class="h-5 w-5 border-gray-300 bg-gray-200 cursor-pointer text-indigo-600 focus:ring-indigo-600">
                                <label for="" class="block text-gray-900">
                                    @isset($step3Page->gas_option_label)
                                        {{ $step3Page->gas_option_label }}
                                    @endisset
                                </label>
                            </div>
                        </div>
                        @error('car_type')
                        <div class="relative tooltip -bottom-4 group-hover:flex">
                            <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                            </div>
                        </div>
                        @enderror
                        <div class="mt-4 flex justify-center space-x-2 md:col-span-2">
                            {{-- <a href="{{ route('step5to5', ['lang' => $selectedLanguage->abbreviation]) }}" class="button-exp-fill w-32">
                                @isset($step3Page->skip_button_label)
                                    {{ $step3Page->skip_button_label }}
                                @endisset
                            </a> --}}
                            <button type="submit" name='action' value='skip_vehicle_info' class="button-exp-fill w-36">
                                @isset($step3Page->skip_vehicle_info)
                                    {{ $step3Page->skip_vehicle_info }}
                                @endisset
                            </button>
                        </div>
                    </div>
                </div>


                    <div class="mt-12 bg-primary text-white rounded-t-lg font-medium text-xl flex items-center justify-center space-x-2 p-4 font-FuturaMdCnBT">
                        {{ $step3Page->liecense_section_heading ?? "Step 2 of 2 - Your driver’s license" }}
                    </div>  

                    <div class="bg-white rounded-b-lg overflow-hidden shadow-3xl grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4 p-4">
                        <div class="md:col-span-2">
                            <label for="" class="mb-2 block">
                                @isset($step3Page->driver_license_label)
                                    {{ $step3Page->driver_license_label }}
                                @endisset
                            </label>
                            {{-- <div class="flex flex-col items-center justify-center w-full mb-4">
                                <label for="dropzone-file"
                                    class="flex flex-col items-center justify-center w-full h-auto border-2 border-gray-300 border-dashed rounded cursor-pointer bg-white hover:bg-gray-100">
                                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                        @if ($user->driver_liscense != '')
                                        <img id="license-image" src="{{ $user->driver_liscense }}" class="w-32 h-32 rounded-full mb-4">
                                        @else
                                            <img id="license-image" class="w-12 h-12 object-contain mb-4" src="{{ asset('assets/image-placeholder.png')}}">
                                        @endif
                                        <p class="text-base lg:text-lg text-gray-900">Driver license.
                                            <span class="font-semibold text-primary"> &nbsp; Choose file</span>
                                        </p>
                                        <p class="text-sm lg:text-base text-gray-900 font-normal text-center">
                                            (Allowed formats: JPG, JPEG. PNG, and GIF. 10MB max.)
                                        </p>
                                    </div>
                                    <input id="dropzone-file" name="driver_liscense" type="file" onchange="previewImage(this)" class="hidden" />
                                    @if (session('uploaded_image'))
                                        <input type="hidden" name="existing_image" value="{{ session('uploaded_image') }}">
                                    @endif
                                </label>
                            </div> --}}
                            <label for="dropzone-file1"
                                class="flex flex-col items-center justify-center w-full h-auto border-2 border-gray-300 border-dashed rounded cursor-pointer bg-white hover:bg-gray-100">
                             
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 p-4">
                                    <img id="profile-image1" class="w-12 h-12 object-contain mb-3 cursor-pointer" src="{{ asset('assets/image-placeholder.png')}}">
                                    <p class="text-sm lg:text-lg text-gray-900">Vehicle photo 
                                        <span class="font-semibold text-primary">
                                            @isset($step3Page->mobile_photo_choose_file_label)
                                            {{ $step3Page->mobile_photo_choose_file_label }}
                                        @endisset
                                        
                                    </span>
                                </p>
                                <p class="text-sm lg:text-base text-gray-900 font-normal">
                                        @isset($step3Page->photo_detail_label)
                                            {{ $step3Page->photo_detail_label }}
                                        @endisset
                                    </p>
                                </div>
                                <input id="dropzone-file1" name="driver_liscense" type="file" onchange="previewImage1(this)" class="hidden" />
                            </label>
                            {{-- <input type="file" name="driver_liscense" class=" block mt-1 border p-1.5 w-full text-base md:text-lg bg-gray-50 rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 cursor-pointer"> --}}
                            @error('driver_liscense')
                            <div class="relative tooltip -bottom-4 group-hover:flex">
                                <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                                    <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                                </div>
                            </div>
                            @enderror
                            <div class="mt-4 flex justify-center space-x-2 md:col-span-2">
                                {{-- <a href="{{ route('step5to5', ['lang' => $selectedLanguage->abbreviation]) }}" class="button-exp-fill w-32">
                                    @isset($step3Page->skip_button_label)
                                        {{ $step3Page->skip_button_label }}
                                    @endisset
                                </a> --}}
                                <button type="submit" name='action' value='skip_license' class="button-exp-fill w-32">
                                    @isset($step3Page->skip_license)
                                        {{ $step3Page->skip_license }}
                                    @endisset
                                </button>
                            </div>
                        {{-- <div class="flex items-center">
                                <label for="" class="text-black flex space-x-1">
                                @isset($step3Page->driver_license_sub_label)
                                        {{ $step3Page->driver_license_sub_label }}
                                    @endisset
                                    <div class="sups relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-info-circle-fill text-gray-400 peer"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                                        </svg>
                                        <div
                                        class="absolute right-60 tooltip -top-24 group-hover:flex hidden peer-hover:flex"
                                        >
                                        <div
                                            role="tooltip"
                                            class="absolute tooltiptext_icon after:right-1/2 -left-1/2 -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 bg-blue-500 border border-blue-500 text-gray-600 rounded w-[30rem] px-4"
                                        >
                                            <p class="text-white font-semibold text-start leading-none text-sm lg:text-base">
                                                ProximaRide is all about safety and security of our members; drivers and passengers
                                            </p>
                                            <p class="text-white font-semibold text-start leading-none text-sm lg:text-base">
                                                If you want to drive passengers using our platform, we need to know that you are allowed to drive, and the only way for us to know, is when we receive and validate your driver’s license
                                            </p>
                                            <p class="text-white font-semibold text-start leading-none text-sm lg:text-base">
                                                Passengers rely on us in keeping them safe. Please help us keep ProximaRide as one of the safest ridesharing platforms
                                            </p>
                                        </div>
                                        </div>
                                    </div>
                                </label>
                            </div> --}}
                        </div>
                        

                        {{-- @if ($errors->count() > 1)
                            <div class="md:col-span-2 mt-4 rounded-lg px-6 py-3 bg-red-100 text-gray-600" role="alert">
                                You must enter the required information above
                            </div>
                        @elseif ($errors->count() === 1)
                            <div class="md:col-span-2 mt-4 rounded-lg px-6 py-3 bg-red-100 text-gray-600" role="alert">
                                @php
                                    $errorKeys = array_keys($errors->messages());
                                    $errorField = $errorKeys[0];
                                @endphp
                                Please fill in the {{ $errorField }} field
                            </div>
                        @endif --}}

                        
                    </div>
                    <div class="mt-4 flex justify-center space-x-2 md:col-span-2">
                            <a href="{{ route('step5to5', ['lang' => $selectedLanguage->abbreviation]) }}" class="button-exp-fill w-32">
                                @isset($step3Page->skip_button_label)
                                    {{ $step3Page->skip_button_label }}
                                @endisset
                            </a>
                            <button type="submit" class="button-exp-fill w-32">
                                @isset($step3Page->next_button_label)
                                    {{ $step3Page->next_button_label }}
                                @endisset
                            </button>
                        </div>
            </form>

        </div>
    </div>
</div>

@endsection

@section('script')

<script>
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    let sessionImage = "{{ session('uploaded_profile_image') }}";
    console.log(sessionImage);
    sessionStorage.setItem("uploaded_profile_image", "{{ session('uploaded_profile_image') }}");
    const profileImage = document.getElementById('profile-image');
    const profileImage1 = document.getElementById('profile-image1');

    function previewImage1(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                profileImage1.src = e.target.result;
            };

            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                profileImage.src = e.target.result;
            };

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection
