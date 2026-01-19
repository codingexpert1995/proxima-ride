<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\SignupPageSettingResource;
use App\Models\SignupPageSetting;
use App\Services\SignupPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class SignupPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $signupPageSetting = SignupPageSetting::query();
        
        $signupPageSetting = $signupPageSetting->with(['signupPageSettingDetail', 'signupPageSettingDetail.language:id,name']);
        $signupPageSetting = $signupPageSetting->first();

        return $this->successResponse($signupPageSetting ? new SignupPageSettingResource($signupPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new SignupPageSettingService();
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

        $signupPageSetting = SignupPageSetting::first();
        if (!$signupPageSetting) {
            $signupPageSetting = SignupPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($signupPageSetting, $language, $request);
        }

        if ($signupPageSetting) {
            return $this->successResponse([], "Signup page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
