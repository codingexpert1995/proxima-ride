<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\TermsAndConditionPageSettingResource;
use App\Models\TermsAndConditionPageSetting;
use App\Services\TermsAndConditionPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class TermsAndConditionPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $termsAndConditionPageSetting = TermsAndConditionPageSetting::query();
        
        $termsAndConditionPageSetting = $termsAndConditionPageSetting->with(['termsAndConditionPageSettingDetail', 'termsAndConditionPageSettingDetail.language:id,name']);
        $termsAndConditionPageSetting = $termsAndConditionPageSetting->first();

        return $this->successResponse($termsAndConditionPageSetting ? new TermsAndConditionPageSettingResource($termsAndConditionPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new TermsAndConditionPageSettingService();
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

        $termsAndConditionPageSetting = TermsAndConditionPageSetting::first();
        if (!$termsAndConditionPageSetting) {
            $termsAndConditionPageSetting = TermsAndConditionPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($termsAndConditionPageSetting, $language, $request);
        }

        if ($termsAndConditionPageSetting) {
            return $this->successResponse([], "Terms and condition page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
