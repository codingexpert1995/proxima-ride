<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Step4PageSettingResource;
use App\Models\Step4PageSetting;
use App\Services\Step4PageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class Step4PageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $step4PageSetting = Step4PageSetting::query();
        
        $step4PageSetting = $step4PageSetting->with(['step4PageSettingDetail', 'step4PageSettingDetail.language:id,name']);
        $step4PageSetting = $step4PageSetting->first();

        return $this->successResponse($step4PageSetting ? new Step4PageSettingResource($step4PageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new Step4PageSettingService();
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

        $step4PageSetting = Step4PageSetting::first();
        if (!$step4PageSetting) {
            $step4PageSetting = Step4PageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($step4PageSetting, $language, $request);
        }

        if ($step4PageSetting) {
            return $this->successResponse([], "Step 4 of 4 page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
