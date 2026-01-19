@extends('layouts.template')

@section('style')
    <style>
        .tooltiptext_icon::after {
    content: "";
    border-width: 10px;
    border-style: solid;
    border-color: #3b82f6 transparent transparent transparent;
    position: absolute;
    bottom: -20px;
    right: 50%;
    }
    </style>
@endsection

@section('content')

<div class="mx-auto max-w-2xl lg:max-w-4xl my-6">
    <div class="bg-white rounded p-4 w-full col-span-12 md:col-span-9 mx-auto">        
        <div class="flex items-center justify-center">
            <p class="text-xl font-semibold">Step 4 of 5: Your preferences</p>
        </div>

        <div class="pb-2 flex items-center justify-center">
            <p class="text-gray-400">(Optional you can always edit your preferences from your profile page)</p>
        </div>

        <div class="pt-2">
            <p class="text-gray-400">These preferences are for both driver and passenger. Please select the ones that apply to you</p>
        </div>
        
        <form method="POST" action="{{ route('step4to5.update',$user->id) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4 mt-4">
                <div>
                    <label for="">Smoking :</label>
                    <div class="flex gap-4 md:justify-normal justify-between md:gap-x-8 items-center mt-2 p-1.5">
                        @isset($postRidePage->smoking_option1)
                            <div>
                                <input id="smoke" type="radio" value="{{ $postRidePage->smoking_option1 }}" name="smoke" {{ old('smoke', $user->smoke) === $postRidePage->smoking_option1 ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                <label for="smoke" class="ml-2 text-gray-500">{{ $postRidePage->smoking_option1 }}</label>
                            </div>
                        @endisset
                        @isset($postRidePage->smoking_option2)
                            <div>
                                <input id="smoke" type="radio" value="{{ $postRidePage->smoking_option2 }}" name="smoke" {{ old('smoke', $user->smoke) === $postRidePage->smoking_option2 ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                <label for="smoke" class="ml-2 text-gray-500">{{ $postRidePage->smoking_option2 }}</label>
                            </div>
                        @endisset
                    </div>
                    @error('smoke')
                      <div class="relative tooltip -bottom-4 group-hover:flex">
                        <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                        </div>
                      </div>
                    @enderror
                </div>
    
                <div class="mt-2 md:col-span-2">
                    <label for="">Pets :</label>
                    <div class="flex gap-4 md:justify-normal justify-between md:gap-x-8 items-center mt-2 p-1.5">
                        @isset($postRidePage->animals_option1)
                            <div>
                                <input id="pets" type="radio" value="{{ $postRidePage->animals_option1 }}" name="pets" {{ old('pets', $user->pets) === $postRidePage->animals_option1 ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                <label for="" class="ml-2 text-gray-500">{{ $postRidePage->animals_option1 }}</label>
                            </div>
                        @endisset
                        @isset($postRidePage->animals_option2)
                            <div>
                                <input id="pets" type="radio" value="{{ $postRidePage->animals_option2 }}" name="pets" {{ old('pets', $user->pets) === $postRidePage->animals_option2 ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                <label for="" class="ml-2 text-gray-500">{{ $postRidePage->animals_option2 }}</label>
                            </div>
                        @endisset
                        @isset($postRidePage->animals_option3)
                            <div>
                                <input id="pets" type="radio" value="{{ $postRidePage->animals_option3 }}" name="pets" {{ old('pets', $user->pets) === $postRidePage->animals_option3 ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                <label for="" class="ml-2 text-gray-500">{{ $postRidePage->animals_option3 }}</label>
                            </div>
                        @endisset
                    </div>
                    @error('pets')
                      <div class="relative tooltip -bottom-4 group-hover:flex">
                        <div role="tooltip" class="relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded" >
                            <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                        </div>
                      </div>
                    @enderror
                </div>
    
                <div class="mt-2 md:col-span-2">
                    <ul class="space-y-4">
                        @isset($postRidePage->features_option1)
                            <li>
                                <div class="flex items-center">
                                    <input id="bordered-radio-1" type="checkbox" disabled value="{{ $postRidePage->features_option1 }}" name="features[]" {{ in_array($postRidePage->features_option1, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500 flex space-x-1">{{ $postRidePage->features_option1 }}
                                        <div class="sups relative">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-info-circle-fill text-gray-400 peer"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z" />
                                            </svg>
                                            <div
                                              class="absolute right-32 tooltip -top-16 group-hover:flex hidden peer-hover:flex"
                                            >
                                              <div
                                                role="tooltip"
                                                class="absolute tooltiptext_icon after:right-1/2 -left-1/2 -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-blue-500  border border-blue-500 text-gray-600 rounded w-[30rem] px-4"
                                              >
                                                <p class="text-white font-semibold text-start leading-none text-sm lg:text-base">
                                                    Only selected female drivers and passengers can use this service. The system will let you know whether you are eligible or not after you complete your registration
                                                </p>
                                              </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option2)
                            <li>
                                <div class="flex items-center">
                                    <input id="bordered-radio-1" type="checkbox" disabled value="{{ $postRidePage->features_option2 }}" name="features[]" {{ in_array($postRidePage->features_option2, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500 flex space-x-1">{{ $postRidePage->features_option2 }}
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
                                                class="absolute tooltiptext_icon after:right-1/2 -left-1/2 -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-blue-500  border border-blue-500 text-gray-600 rounded w-[30rem] px-4"
                                              >
                                                <p class="text-white font-semibold text-start leading-none text-sm lg:text-base">
                                                    Only selected drivers and passengers can use this service. The system will let you know whether you are eligible or not after you complete your registration
                                                </p>
                                              </div>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option3)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option3 }}" name="features[]" {{ in_array($postRidePage->features_option3, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $postRidePage->features_option3 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option4)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option4 }}" name="features[]" {{ in_array($postRidePage->features_option4, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $findRidePage->ride_features_option4 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option5)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option5 }}" name="features[]" {{ in_array($postRidePage->features_option5, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $findRidePage->ride_features_option5 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option6)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option6 }}" name="features[]" {{ in_array($postRidePage->features_option6, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $findRidePage->ride_features_option6 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option7)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option7 }}" name="features[]" {{ in_array($postRidePage->features_option7, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $findRidePage->ride_features_option7 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option8)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option8 }}" name="features[]" {{ in_array($postRidePage->features_option8, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $postRidePage->features_option8 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option9)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option9 }}" name="features[]" {{ in_array($postRidePage->features_option9, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $postRidePage->features_option9 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option10)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option10 }}" name="features[]" {{ in_array($postRidePage->features_option10, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $postRidePage->features_option10 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option11)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option11 }}" name="features[]" {{ in_array($postRidePage->features_option11, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $postRidePage->features_option11 }}</label>
                                </div>
                            </li>
                        @endisset
                        @isset($postRidePage->features_option13)
                            <li>
                                <div>
                                    <input id="bordered-radio-1" type="checkbox" value="{{ $postRidePage->features_option13 }}" name="features[]" {{ in_array($postRidePage->features_option13, old('features', explode(';', $user->features))) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 focus:ring-none">
                                    <label for="" class="ml-2 text-gray-500">{{ $postRidePage->features_option13 }}</label>
                                </div>
                            </li>
                        @endisset
                    </ul>
                </div>
               
                <div class="mt-4 flex justify-center md:col-span-2">
                    <a href="{{ route('step5to5', ['lang' => $selectedLanguage->abbreviation]) }}" class="px-6 py-2 mr-1 bg-blue-600 rounded text-white">Skip</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 rounded text-white">Next</button>
                </div>
            </div>
        </form>
    </div>
</div>
    
@endsection