<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\DriverSetting;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\MyDriverSettingService;
use App\Http\Resources\Admin\MyDriverSettingResource;

class MyDriverSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myDriverSetting = DriverSetting::query();

        $myDriverSetting = $myDriverSetting->with(['driverSettingDetail', 'driverSettingDetail.language:id,name']);
        $myDriverSetting = $myDriverSetting->first();

        return $this->successResponse($myDriverSetting ? new MyDriverSettingResource($myDriverSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyDriverSettingService();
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

        $myDriverSettingDetail = DriverSetting::first();
        if (!$myDriverSettingDetail) {
            $myDriverSettingDetail = DriverSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myDriverSettingDetail, $language, $request);
        }

        if ($myDriverSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
