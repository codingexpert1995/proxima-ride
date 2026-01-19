@extends('layouts.template')

@section('content')

<div class="mx-auto max-w-2xl lg:max-w-4xl my-6">
    <div class="bg-white rounded p-4 w-full col-span-12 md:col-span-9 mx-auto">
        <div class="pb-2 flex items-center justify-center">
            <p class="text-xl font-semibold">Step 4 of 4: Verify your phone number</p>
        </div>

        <div class="pb-2 flex items-center justify-center">
            <p class="text-gray-400">(Optional. Do it to be eligible for the "Pink rides" and "Extra-Care Rides")</p>
        </div>

        <form method="POST" action="{{ route('step5to5.update',$user->id) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4 mt-4">
                <div class="us_number mt-2">
                    <label for="">Phone number</label>
                    <div class="flex items-start space-x-4 mt-1">
                        <select name="country_code" id="country_code-dropdown" class="bg-gray-50 text-base lg:text-lg block border p-1.5 w-2/6 rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600 text-gray-500">
                            <option value="+1 ">Canada (+1)</option>
                        </select>
                        <div class="w-4/6">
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

                    <div class="mt-6 flex items-center space-x-4">
                        <button type="submit" name="action" value="save" class="button-exp-fill">Save phone number</button>
                        <button type="submit" name="action" value="send" class="button-exp-fill">Send verification code</button>
                    </div>
                </div>


                <div class="mt-4 flex justify-end md:col-span-2">
                    <a href="{{ route('profile', ['lang' => $selectedLanguage->abbreviation]) }}" class="px-6 py-2 mr-1 bg-blue-600 rounded text-white">Skip</a>
                </div>
            </div>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('verify_number') }}" >
    @csrf
    <div class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0 w-full">
                <div
                    class="relative animate__animated animate__fadeIn transform overflow-hidden rounded bg-white text-center shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-md">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="mt-2">
                          <p class="text-left">Please enter the four digit code you received on your phone number</p>
                          <p class="text-center mt-2">Enter code</p>
                          <div class="flex justify-center mt-4 space-x-2">
                            <input type="hidden" name="step" value="1" class="w-10 h-10 text-center block mt-1 border p-1.5 text-base lg:text-lg rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600">
                            <input type="text" name="code[]" maxlength="1" class="w-10 h-10 text-center block mt-1 border p-1.5 text-base lg:text-lg rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600" id="code1">
                            <input type="text" name="code[]" maxlength="1" class="w-10 h-10 text-center block mt-1 border p-1.5 text-base lg:text-lg rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600" id="code2">
                            <input type="text" name="code[]" maxlength="1" class="w-10 h-10 text-center block mt-1 border p-1.5 text-base lg:text-lg rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600" id="code3">
                            <input type="text" name="code[]" maxlength="1" class="w-10 h-10 text-center block mt-1 border p-1.5 text-base lg:text-lg rounded border-gray-300 focus:ring-none focus:outline-none focus:border-blue-600" id="code4">
                          </div>
                          @error('code')
                            <div class="relative tooltip -bottom-4 group-hover:flex left-0 right-0 mx-auto">
                              <div role="tooltip" class="mt-2 relative tooltiptext -top-2 z-10 leading-none transition duration-150 ease-in-out shadow-lg p-2 flex bg-primary text-gray-600 w-full md:w-1/2 rounded mx-auto" >
                                <p class="text-white leading-none text-sm lg:text-base">{{ $message }}</p>
                              </div>
                            </div>
                          @enderror
                        </div>
                    </div>
                    <div class="px-4 pb-6 pt-4  sm:flex sm:flex-row-reverse sm:px-6 justify-center">
                        <button type="submit"
                            class="inline-flex w-full justify-center rounded bg-primary px-3 py-2 font-FuturaMdCnBT text-lg font-medium text-white hover:text-white hover:shadow-lg shadow-sm hover:bg-blue-400 sm:ml-3 sm:w-36">Verify phone number</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@section('script')

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const inputs = document.querySelectorAll("input[name='code[]']");
    
        inputs.forEach((input, index) => {
            // Move to the next field on input
            input.addEventListener("input", function() {
                if (this.value.length === 1 && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });
    
            // Handle backspace to move to previous field
            input.addEventListener("keydown", function(event) {
                if (event.key === "Backspace" && this.value === "" && index > 0) {
                    inputs[index - 1].focus();
                }
            });
    
            // Paste event to split the code into inputs
            input.addEventListener("paste", function(event) {
                event.preventDefault();
                const pastedData = event.clipboardData.getData("text").trim();
                if (pastedData.length === inputs.length) {
                    pastedData.split("").forEach((char, i) => {
                        if (inputs[i]) {
                            inputs[i].value = char;
                        }
                    });
                    inputs[inputs.length - 1].focus(); // Move focus to the last field
                }
            });
        });
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Focus first input on page load
    const code1 = document.getElementById('code1');
    code1.focus();
    
    // Add event listeners to all code inputs
    const inputs = document.querySelectorAll('input[name="code[]"]');
    
    inputs.forEach((input, index) => {
        // Move to next input when current input has a value
        input.addEventListener('input', function() {
            if (this.value.length === 1) {
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            }
        });
        
        // Allow backspace to move to previous input
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value.length === 0) {
                if (index > 0) {
                    inputs[index - 1].focus();
                }
            }
        });
    });
});
</script>
@endsection