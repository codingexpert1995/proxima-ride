<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Models\ProfilePhotoSetting;
use App\Http\Controllers\Controller;
use App\Services\ProfilePhotoSettingService;
use App\Http\Resources\Admin\ProfilePhotoSettingResource;

class ProfilePhotoSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $profilePageSetting = ProfilePhotoSetting::query();

        $profilePageSetting = $profilePageSetting->with(['profilePhotoSettingDetail', 'profilePhotoSettingDetail.language:id,name']);
        $profilePageSetting = $profilePageSetting->first();

        return $this->successResponse($profilePageSetting ? new ProfilePhotoSettingResource($profilePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ProfilePhotoSettingService();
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

        $profilePhotoSettingDetail = ProfilePhotoSetting::first();
        if (!$profilePhotoSettingDetail) {
            $profilePhotoSettingDetail = ProfilePhotoSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($profilePhotoSettingDetail, $language, $request);
        }

        if ($profilePhotoSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
