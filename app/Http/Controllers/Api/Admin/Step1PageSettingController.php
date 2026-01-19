<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Step1PageSettingResource;
use App\Models\Step1PageSetting;
use App\Services\Step1PageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class Step1PageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $step1PageSetting = Step1PageSetting::query();
        
        $step1PageSetting = $step1PageSetting->with(['step1PageSettingDetail', 'step1PageSettingDetail.language:id,name']);
        $step1PageSetting = $step1PageSetting->first();

        return $this->successResponse($step1PageSetting ? new Step1PageSettingResource($step1PageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new Step1PageSettingService();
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

        $step1PageSetting = Step1PageSetting::first();
        if (!$step1PageSetting) {
            $step1PageSetting = Step1PageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($step1PageSetting, $language, $request);
        }

        if ($step1PageSetting) {
            return $this->successResponse([], "Step 1 of 4 page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
