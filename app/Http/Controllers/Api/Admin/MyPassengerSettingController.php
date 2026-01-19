<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Models\MyPassengerSetting;
use App\Http\Controllers\Controller;
use App\Services\MyPassengerSettingService;
use App\Http\Resources\Admin\MyPassengerSettingResource;

class MyPassengerSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myPassengerSetting = MyPassengerSetting::query();

        $myPassengerSetting = $myPassengerSetting->with(['myPassengerSettingDetail', 'myPassengerSettingDetail.language:id,name']);
        $myPassengerSetting = $myPassengerSetting->first();

        return $this->successResponse($myPassengerSetting ? new MyPassengerSettingResource($myPassengerSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyPassengerSettingService();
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

        $myPassengerSettingDetail = MyPassengerSetting::first();
        if (!$myPassengerSettingDetail) {
            $myPassengerSettingDetail = MyPassengerSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myPassengerSettingDetail, $language, $request);
        }

        if ($myPassengerSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
