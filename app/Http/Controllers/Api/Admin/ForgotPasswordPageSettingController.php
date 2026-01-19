<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ForgotPasswordPageSettingResource;
use App\Models\ForgotPasswordPageSetting;
use App\Services\ForgotPasswordPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class ForgotPasswordPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $forgotPasswordPageSetting = ForgotPasswordPageSetting::query();
        
        $forgotPasswordPageSetting = $forgotPasswordPageSetting->with(['forgotPasswordPageSettingDetail', 'forgotPasswordPageSettingDetail.language:id,name']);
        $forgotPasswordPageSetting = $forgotPasswordPageSetting->first();

        return $this->successResponse($forgotPasswordPageSetting ? new ForgotPasswordPageSettingResource($forgotPasswordPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ForgotPasswordPageSettingService();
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

        $forgotPasswordPageSetting = ForgotPasswordPageSetting::first();
        if (!$forgotPasswordPageSetting) {
            $forgotPasswordPageSetting = ForgotPasswordPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($forgotPasswordPageSetting, $language, $request);
        }

        if ($forgotPasswordPageSetting) {
            return $this->successResponse([], "Forgot password page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
