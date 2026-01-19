<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Language;
use App\Models\Notification;
use App\Models\PhoneNumber;
use App\Models\Step4PageSettingDetail;
use App\Models\SuccessMessagesSettingDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class Step5to5Controller extends Controller
{
    public function create($lang = null){
        $user = auth()->user();
        $countries = Country::where('status', '1')->get();
        $languages = Language::all();
        // Store the selected language in the session
        if ($lang && in_array($lang, $languages->pluck('abbreviation')->toArray())) {
            session(['selectedLanguage' => $lang]);
        }
        $selectedLanguage = session('selectedLanguage');
        $step4Page = null;
        if ($selectedLanguage) {
            // Find the language by abbreviation
            $selectedLanguage = Language::where('abbreviation', $selectedLanguage)->first();
            if ($selectedLanguage) {
                $step4Page = Step4PageSettingDetail::where('language_id', $selectedLanguage->id)->first();
            }
        } else {
            $selectedLanguage = Language::where('is_default', 1)->first();
            if ($selectedLanguage) {
                $step4Page = Step4PageSettingDetail::where('language_id', $selectedLanguage->id)->first();
            }
        }

        $user_id = auth()->user()->id;
        $notifications = Notification::where('is_delete', '0')->where(function ($query) use ($user_id) {
            // Ratings where type is 1 and ride_id belongs to the user
            $query->where('type', '1')
                  ->whereHas('ride', function ($query) use ($user_id) {
                      $query->where('added_by', $user_id);
                  });
        })
        ->orWhere(function ($query) use ($user_id) {
            // Ratings where type is 2 and booking_id belongs to the user
            $query->where('type', '2')
                  ->whereHas('booking', function ($query) use ($user_id) {
                      $query->where('user_id', $user_id);
                  });
        })
        ->orWhere(function ($query) use ($user_id) {
            // Ratings where type is null and receiver_id belongs to the user
            $query->where('type', null)
                  ->whereHas('receiver', function ($query) use ($user_id) {
                      $query->where('id', $user_id);
                  });
        })
        ->orderBy('id', 'desc')
        ->get();

        User::whereId($user_id)->update([
            'step' => '4'
        ]);

        return view('step5to5',['step4Page' => $step4Page, 'user' => $user, 'countries' => $countries, 'notifications' => $notifications, 'languages' => $languages,'selectedLanguage' => $selectedLanguage]);
    }

    public function update($id, Request $request){
        $selectedLanguage = session('selectedLanguage');
        $step4Page = null;
        $niceNames = [];
        $message = null;
        if ($selectedLanguage) {
            $selectedLanguage = Language::where('abbreviation', $selectedLanguage)->first();

            $message = SuccessMessagesSettingDetail::where('language_id', $selectedLanguage->id)->select('admin_block_account_message')->first();

            $step4Page = Step4PageSettingDetail::where('language_id', $selectedLanguage->id)->first();
            $niceNames = [
                'phone' => isset($step4Page->phone_error) ? $step4Page->phone_error : '',
            ];
        } else {
            
            $selectedLanguage = Language::where('is_default', 1)->first();
            $step4Page = Step4PageSettingDetail::where('language_id', $selectedLanguage->id)->first();
            $message = SuccessMessagesSettingDetail::where('language_id', $selectedLanguage->id)->select('admin_block_account_message')->first();
            $niceNames = [
                'phone' => isset($step4Page->phone_error) ? $step4Page->phone_error : '',
            ];
        }

        $user_id = auth()->user()->id;

        $request->merge([
            'full_phone' => str_replace('+', '', $request->country_code) . $request->phone,
        ]);

        $existingPhone = PhoneNumber::where('phone', $request->country_code . $request->phone)->first();

        if ($existingPhone) {
            if ($existingPhone->user_id != $user_id) {
                $otherUser = \App\Models\User::find($existingPhone->user_id);
                if ($otherUser && ($otherUser->admin_deactive_account == 1 || $otherUser->suspand == 1)) {
                    // agar wo user deactivate ya suspend hai to block
                    return back()->withErrors(['phone' => 'This phone number belongs to a suspended or deactivated account.'])->withInput();
                }
            } else {
                // same user apna number dobara add kar raha hai
                return back()->withErrors(['phone' => 'You have already added this phone number.'])->withInput();
            }
        }
        
        $request->validate([
            'phone' => 'required|regex:/^[0-9\-\(\)\s]{1,15}$/',
            'full_phone' => 'max:15|unique:phone_numbers,phone,NULL,id,user_id,'.$user_id,
        ],[
            'phone.regex' => trans('validation.phone.regex'),
        ], $niceNames);


        $phoneNumber = $request->country_code . $request->phone;
        $getBlockPhoneNumberUser = PhoneNumber::where('phone', $phoneNumber)->whereHas('user', function($q){
            $q->where('admin_deactive_account', '1');
        })->first();


        if (isset($getBlockPhoneNumberUser) && !empty($getBlockPhoneNumberUser)) {
            return back()->with(['error' => $message->admin_block_account_message ?? 'Your account is suspended. Please contact us if you feel it should be reinstated'])->withInput();
        }

        $phone = PhoneNumber::create([
            'country_id' => $request->country,
            'user_id' => $user_id,
            'phone' => $request->country_code . $request->phone,
        ]);
        
        if ($request->action === 'send') {
            $verificationCode = rand(1000, 9999);
    
            // Save verification code and its expiration time (10 minutes) to the database
            DB::table('phone_verifications')->insert([
                'phone_number_id' => $phone->id,
                'verification_code' => $verificationCode,
                'expires_at' => Carbon::now()->addMinutes(10),
            ]);
    
            // Send the verification code via Twilio
            $sid = env('TWILIO_ACCOUNT_SID');
            $token = env('TWILIO_AUTH_TOKEN');
            $from = env('TWILIO_PHONE_NUMBER');
    
            if($sid != null){
                $twilio = new Client($sid, $token);
                $to = $phone->phone;
                $message = "Your verification code is: $verificationCode";
        
                try {
                    if(env('APP_ENV') != 'local'){
                        $res = $twilio->messages->create(
                            $to,
                            [
                                'from' => $from,
                                'body' => $message,
                            ]
                        );
                    }
                } catch (\Exception  $e) {
                    Log::info('can not send text to ' . $to . ' and message is ' . $message . ' because ' . $e->getMessage());
                
                    // $phone->delete();
                    // return redirect()->back()->with(['error' => 'Can not send text to ' . $phone->phone . ' because unable to create record: Authenticate']);
                }
            }
            

            return redirect()->route('phone_code_step', ['lang' => $selectedLanguage->abbreviation]);
        }
        
        $user = User::whereId($user_id)->update([
            'step' => '5',
        ]);

        return redirect()->route('profile', ['lang' => $selectedLanguage->abbreviation]);
    }
}
