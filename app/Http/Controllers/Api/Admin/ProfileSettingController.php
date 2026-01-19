<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\ProfileSetting;
use App\Traits\StatusResponser;
use App\Models\ProfilePhotoSetting;
use App\Http\Controllers\Controller;
use App\Services\ProfileSettingService;
use App\Http\Resources\Admin\ProfileSettingResource;

class ProfileSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $profileSetting = ProfileSetting::query();

        $profileSetting = $profileSetting->with(['profileSettingDetail', 'profileSettingDetail.language:id,name']);
        $profileSetting = $profileSetting->first();

        return $this->successResponse($profileSetting ? new ProfileSettingResource($profileSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ProfileSettingService();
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

        $profileSettingDetail = ProfileSetting::first();
        if (!$profileSettingDetail) {
            $profileSettingDetail = ProfileSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($profileSettingDetail, $language, $request);
        }

        if ($profileSettingDetail) {
            return $this->successResponse([], "Profile  setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
