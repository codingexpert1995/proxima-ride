{{-- @extends('layouts.app')

@section('content')

@endsection --}}
@extends('layouts.template')

@section('content')
<div class="relative z-50 hidden" id="delete_message_confirmation" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
  <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
      <div class="flex min-h-full items-center justify-center p-4 text-center sm:items-center sm:p-0 w-full">
          <div
              class="relative animate__animated animate__fadeIn transform overflow-hidden rounded-2xl bg-white text-center shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
              <button type="button" onclick="closeModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-500">
                  <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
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
                          <h3 class="text-3xl text-center font-FuturaMdCnBT font-medium text-gray-900 mb-4" id="modal-title">{!! session('heading') !!}</h3>
                      </div>
                      <div class="mt-2 w-full">
                          <p class="can-exp-p text-center">{{ $notificationPage->notification_delete_text?? ' Are you sure you want to delete?'}}</p>
                      </div>
                  </div>
              </div>
              <div class="px-4 pb-6 pt-4 flex items-center space-x-2 sm:space-x-4 sm:px-6 justify-center">
                <input type="hidden" id="notificationId">
                  <a href="#" onclick="closeModal()"
                      class="button-exp-fill">{{ $successMessage->cancel_button ??'Close'}} </a>
                      <a href="#" onclick="delete_notification()"
                      class="button-exp-fill">{{ $successMessage->delete_button?? 'Yes'}} </a>
              </div>
          </div>
      </div>
  </div>
</div>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">All Notifications</h1>

        <!-- Filters -->
        <div class="bg-white p-4 rounded-lg shadow mb-4">
            <form action="{{ route('notifications', ['lang' => $selectedLanguage->abbreviation]) }}" method="GET"
                class="flex flex-col sm:flex-col md:flex-row lg:flex-row gap-4">

                <div>
                    <label for="booking_type" class="block text-sm font-medium text-gray-700">Booking Type</label>
                    {{-- <select name="booking_type" id="booking_type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
          <option value="">All</option>
          @if ($bookingOptions)
            <option :value="$bookingOptions->booking_option1" {{ request('booking_type') == 'instant_booking' ? 'selected' : '' }}>{{ $bookingOptions->booking_option1 }}</option>
            <option :value="$bookingOptions->booking_option2" {{ request('booking_type') == 'request_to_book' ? 'selected' : '' }}>{{ $bookingOptions->booking_option2 }}</option>
          @endif
        </select> --}}
                    {{-- <select name="booking_type" id="booking_type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
            <option value="">All</option>
            @if ($paymentMethodOptions)
        <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option1 }}</option>
        <option value="online_payment" {{ request('payment_method') == 'online_payment' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option2 }}</option>
        <option value="secured_cash" {{ request('payment_method') == 'secured_cash' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option3 }}</option>
        <option value="another_payment" {{ request('payment_method') == 'another_payment' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option4 }}</option>
      @endif --}}
                    <select name="booking_type" id="booking_type"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        <option value="">All</option>
                        @if ($bookingOptions)
                            <option value="{{ $bookingOptions->booking_option1->features_setting_id }}"
                                {{ request('booking_type') == $bookingOptions->booking_option1->features_setting_id ? 'selected' : '' }}>
                                {{ $bookingOptions->booking_option1->name }}
                            </option>
                            <option value="{{ $bookingOptions->booking_option2->features_setting_id }}"
                                {{ request('booking_type') == $bookingOptions->booking_option2->features_setting_id ? 'selected' : '' }}>
                                {{ $bookingOptions->booking_option2->name }}
                            </option>
                        @endif
                    </select>
                </div>

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                    <select name="payment_method" id="payment_method"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                        {{-- @if ($paymentMethodOptions) --}}
                        {{-- <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option1 }}</option>
            <option value="online_payment" {{ request('payment_method') == 'online_payment' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option2 }}</option>
            <option value="secured_cash" {{ request('payment_method') == 'secured_cash' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option3 }}</option>
            <option value="another_payment" {{ request('payment_method') == 'another_payment' ? 'selected' : '' }}>{{ $paymentMethodOptions->payment_methods_option4 }}</option> --}}
                        {{-- @endif --}}
                        @if ($paymentMethodOptions)
                            <option value="" {{ request('payment_method') == '' ? 'selected' : '' }}>
                                {{ $paymentMethodOptions->payment_methods_option1 }}
                            </option>
                            <option value="{{ $paymentMethodOptions->payment_methods_option2->features_setting_id }}"
                                {{ request('payment_method') == $paymentMethodOptions->payment_methods_option2->features_setting_id ? 'selected' : '' }}>
                                {{ $paymentMethodOptions->payment_methods_option2->name }}
                            </option>
                            <option value="{{ $paymentMethodOptions->payment_methods_option3->features_setting_id }}"
                                {{ request('payment_method') == $paymentMethodOptions->payment_methods_option3->features_setting_id ? 'selected' : '' }}>
                                {{ $paymentMethodOptions->payment_methods_option3->name }}
                            </option>
                            <option value="{{ $paymentMethodOptions->payment_methods_option4->features_setting_id }}"
                                {{ request('payment_method') == $paymentMethodOptions->payment_methods_option4->features_setting_id ? 'selected' : '' }}>
                                {{ $paymentMethodOptions->payment_methods_option4->name }}
                            </option>
                        @endif
                    </select>
                </div>

                <div class="self-end">
                    <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Apply</button>
                </div>
            </form>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            @if ($notifications && $notifications->count() > 0)
                <ul>
                    @foreach ($notifications as $notification)
                        <li class="relative">
                            <button type="button" onclick="openModal('{{ $notification->id }}')" class="button-exp-fill absolute top-0 right-4 top-[28px]">
                                Delete
                            </button>
                            @if ($notification->from)
                                <a
                                    @if ($notification->type == '1') href="{{ route('ride_detail', [
                                        'lang' => $selectedLanguage->abbreviation,
                                        'departure' => $notification->rideDetail->departure ?? 'unknown-departure',
                                        'destination' => $notification->rideDetail->destination ?? 'unknown-destination',
                                        'id' => $notification->ride_id,
                                    ]) }}"
                                    @elseif ($notification->type == '2')
                                        href="{{ route('ride_detail', [
                                            'lang' => $selectedLanguage->abbreviation,
                                            'departure' => $notification->rideDetail->departure ?? 'unknown-departure',
                                            'destination' => $notification->rideDetail->destination ?? 'unknown-destination',
                                            'id' => $notification->ride_id,
                                        ]) }}"
                                    @elseif ($notification->type == null)
                                        href="{{ route('my_chats', ['lang' => optional($selectedLanguage)->abbreviation]) }}" @endif>

                                    <li class="flex gap-2 items-center justify-between w-full px-4 py-2 hover:bg-gray-100">
                                        <div class="flex items-start gap-3">
                                            <img class="w-10 h-10 rounded-full mt-1"
                                                src="{{ $notification->from->profile_image }}" alt="">
                                            <div>
                                                <p>{{ $notification->from->first_name }}</p>
                                                <p>{{ $notification->message }}</p>
                                                <p>{{ \Carbon\Carbon::parse($notification->added_on)->format('M d, Y') }} at
                                                    {{ \Carbon\Carbon::parse($notification->added_on)->format('h:i A') }} </p>
                                            </div>
                                        </div>
                                        
                                    </li>
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">No notifications found.</p>
            @endif
        </div>
    </div>
@endsection
@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
      function openModal(id){
        $('#delete_message_confirmation').removeClass('hidden');
        $('#notificationId').val(id);
      }
       function closeModal(id){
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
@endsection
