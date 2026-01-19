<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Models\ProfilePageSetting;
use App\Http\Controllers\Controller;
use App\Services\ProfilePageSettingService;
use App\Http\Resources\Admin\ProfilePageSettingResource;

class ProfilePageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $profilePageSetting = ProfilePageSetting::query();

        $profilePageSetting = $profilePageSetting->with(['profilePageSettingDetail', 'profilePageSettingDetail.language:id,name']);
        $profilePageSetting = $profilePageSetting->first();

        return $this->successResponse($profilePageSetting ? new ProfilePageSettingResource($profilePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ProfilePageSettingService();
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

        $profilePageSetting = ProfilePageSetting::first();
        if (!$profilePageSetting) {
            $profilePageSetting = ProfilePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($profilePageSetting, $language, $request);
        }

        if ($profilePageSetting) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
