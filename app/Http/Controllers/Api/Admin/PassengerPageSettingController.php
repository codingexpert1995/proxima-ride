<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\PassengerPageSettingResource;
use App\Models\PassengerPageSetting;
use App\Services\PassengerPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class PassengerPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $passengerPageSetting = PassengerPageSetting::query();

        // $defaultLang = getDefaultLanguage();
        // $passengerPageSetting = $passengerPageSetting->with(['passengerPageSettingDetail' => function ($q) use ($defaultLang) {
        //     $q->where('language_id', $defaultLang->id);
        // }]);
        
        $passengerPageSetting = $passengerPageSetting->with(['passengerPageSettingDetail', 'passengerPageSettingDetail.language:id,name']);
        $passengerPageSetting = $passengerPageSetting->first();

        return $this->successResponse($passengerPageSetting ? new PassengerPageSettingResource($passengerPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new PassengerPageSettingService();
        $response = $pageSettingService->validation($languages, $validationRule, $errorMessages);
        $validationRule = $response['validation_rules'];
        $errorMessages = $response['error_messages'];
        $niceNames = $response['nice_names'];

        $this->validate(
            $request,
            $validationRule,
            $errorMessages,
            $niceNames
        );

        $passengerPageSetting = PassengerPageSetting::first();
        if (!$passengerPageSetting) {
            $passengerPageSetting = PassengerPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($passengerPageSetting, $language, $request);
        }

        if ($passengerPageSetting) {
            return $this->successResponse([], "Passengers page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
