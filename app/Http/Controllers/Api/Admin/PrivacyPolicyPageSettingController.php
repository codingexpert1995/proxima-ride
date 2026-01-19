<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\PrivacyPolicyPageSettingResource;
use App\Models\PrivacyPolicyPageSetting;
use App\Services\PrivacyPolicyPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class PrivacyPolicyPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $privacyPolicyPageSetting = PrivacyPolicyPageSetting::query();
        
        $privacyPolicyPageSetting = $privacyPolicyPageSetting->with(['privacyPolicyPageSettingDetail', 'privacyPolicyPageSettingDetail.language:id,name']);
        $privacyPolicyPageSetting = $privacyPolicyPageSetting->first();

        return $this->successResponse($privacyPolicyPageSetting ? new PrivacyPolicyPageSettingResource($privacyPolicyPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new PrivacyPolicyPageSettingService();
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

        $privacyPolicyPageSetting = PrivacyPolicyPageSetting::first();
        if (!$privacyPolicyPageSetting) {
            $privacyPolicyPageSetting = PrivacyPolicyPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($privacyPolicyPageSetting, $language, $request);
        }

        if ($privacyPolicyPageSetting) {
            return $this->successResponse([], "Privacy policy page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
