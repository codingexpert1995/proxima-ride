<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ResetPasswordPageSettingResource;
use App\Models\ResetPasswordPageSetting;
use App\Services\ResetPasswordPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class ResetPasswordPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $resetPasswordPageSetting = ResetPasswordPageSetting::query();
        
        $resetPasswordPageSetting = $resetPasswordPageSetting->with(['resetPasswordPageSettingDetail', 'resetPasswordPageSettingDetail.language:id,name']);
        $resetPasswordPageSetting = $resetPasswordPageSetting->first();

        return $this->successResponse($resetPasswordPageSetting ? new ResetPasswordPageSettingResource($resetPasswordPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ResetPasswordPageSettingService();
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

        $resetPasswordPageSetting = ResetPasswordPageSetting::first();
        if (!$resetPasswordPageSetting) {
            $resetPasswordPageSetting = ResetPasswordPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($resetPasswordPageSetting, $language, $request);
        }

        if ($resetPasswordPageSetting) {
            return $this->successResponse([], "Reset password page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
