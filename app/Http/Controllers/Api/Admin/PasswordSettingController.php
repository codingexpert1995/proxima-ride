<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\PasswordSetting;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\PasswordSettingService;
use App\Http\Resources\Admin\PasswordSettingResource;

class PasswordSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $passwordSetting = PasswordSetting::query();

        $passwordSetting = $passwordSetting->with(['passwordSettingDetail', 'passwordSettingDetail.language:id,name']);
        $passwordSetting = $passwordSetting->first();

        return $this->successResponse($passwordSetting ? new PasswordSettingResource($passwordSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new PasswordSettingService();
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

        $passwordSettingDetail = PasswordSetting::first();
        if (!$passwordSettingDetail) {
            $passwordSettingDetail = PasswordSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($passwordSettingDetail, $language, $request);
        }

        if ($passwordSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
