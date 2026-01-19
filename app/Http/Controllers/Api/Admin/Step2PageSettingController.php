<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Step2PageSettingResource;
use App\Models\Step2PageSetting;
use App\Services\Step2PageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class Step2PageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $step2PageSetting = Step2PageSetting::query();
        
        $step2PageSetting = $step2PageSetting->with(['step2PageSettingDetail', 'step2PageSettingDetail.language:id,name']);
        $step2PageSetting = $step2PageSetting->first();

        return $this->successResponse($step2PageSetting ? new Step2PageSettingResource($step2PageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new Step2PageSettingService();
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

        $step2PageSetting = Step2PageSetting::first();
        if (!$step2PageSetting) {
            $step2PageSetting = Step2PageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($step2PageSetting, $language, $request);
        }

        if ($step2PageSetting) {
            return $this->successResponse([], "Step 2 of 4 page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
