<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Step3PageSettingResource;
use App\Models\Step3PageSetting;
use App\Services\Step3PageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class Step3PageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $step3PageSetting = Step3PageSetting::query();
        
        $step3PageSetting = $step3PageSetting->with(['step3PageSettingDetail', 'step3PageSettingDetail.language:id,name']);
        $step3PageSetting = $step3PageSetting->first();

        return $this->successResponse($step3PageSetting ? new Step3PageSettingResource($step3PageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new Step3PageSettingService();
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

        $step3PageSetting = Step3PageSetting::first();
        if (!$step3PageSetting) {
            $step3PageSetting = Step3PageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($step3PageSetting, $language, $request);
        }

        if ($step3PageSetting) {
            return $this->successResponse([], "Step 3 of 4 page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
