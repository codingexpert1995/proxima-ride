<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\LogoutSetting;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\LogoutSettingService;
use App\Http\Resources\Admin\LogoutSettingResource;

class LogoutSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $logoutSetting = LogoutSetting::query();

        $logoutSetting = $logoutSetting->with(['logoutSettingDetail', 'logoutSettingDetail.language:id,name']);
        $logoutSetting = $logoutSetting->first();

        return $this->successResponse($logoutSetting ? new LogoutSettingResource($logoutSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new LogoutSettingService();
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

        $logoutSettingDetail = LogoutSetting::first();
        if (!$logoutSettingDetail) {
            $logoutSettingDetail = LogoutSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($logoutSettingDetail, $language, $request);
        }

        if ($logoutSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
