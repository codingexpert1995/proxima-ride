<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\TermsOfUsePageSettingResource;
use App\Models\TermsOfUsePageSetting;
use App\Services\TermsOfUsePageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class TermsOfUsePageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $termsOfUsePageSetting = TermsOfUsePageSetting::query();
        
        $termsOfUsePageSetting = $termsOfUsePageSetting->with(['termsOfUsePageSettingDetail', 'termsOfUsePageSettingDetail.language:id,name']);
        $termsOfUsePageSetting = $termsOfUsePageSetting->first();

        return $this->successResponse($termsOfUsePageSetting ? new TermsOfUsePageSettingResource($termsOfUsePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new TermsOfUsePageSettingService();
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

        $termsOfUsePageSetting = TermsOfUsePageSetting::first();
        if (!$termsOfUsePageSetting) {
            $termsOfUsePageSetting = TermsOfUsePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($termsOfUsePageSetting, $language, $request);
        }

        if ($termsOfUsePageSetting) {
            return $this->successResponse([], "Terms of use page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
