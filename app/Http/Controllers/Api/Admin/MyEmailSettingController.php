<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Resources\Admin\MyEmailSettingResource;
use App\Models\MyEmailSetting;
use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\MyEmailSettingService;

class MyEmailSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myEmailSetting = MyEmailSetting::query();

        $myEmailSetting = $myEmailSetting->with(['myEmailSettingDetail', 'myEmailSettingDetail.language:id,name']);
        $myEmailSetting = $myEmailSetting->first();

        return $this->successResponse($myEmailSetting ? new MyEmailSettingResource($myEmailSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyEmailSettingService();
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

        $myEmailSettingDetail = MyEmailSetting::first();
        if (!$myEmailSettingDetail) {
            $myEmailSettingDetail = MyEmailSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myEmailSettingDetail, $language, $request);
        }

        if ($myEmailSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
