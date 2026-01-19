<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\LoginPageSettingResource;
use App\Models\LoginPageSetting;
use App\Services\LoginPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class LoginPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $loginPageSetting = LoginPageSetting::query();
        
        $loginPageSetting = $loginPageSetting->with(['loginPageSettingDetail', 'loginPageSettingDetail.language:id,name']);
        $loginPageSetting = $loginPageSetting->first();

        return $this->successResponse($loginPageSetting ? new LoginPageSettingResource($loginPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new LoginPageSettingService();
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

        $loginPageSetting = LoginPageSetting::first();
        if (!$loginPageSetting) {
            $loginPageSetting = LoginPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($loginPageSetting, $language, $request);
        }

        if ($loginPageSetting) {
            return $this->successResponse([], "Login page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
