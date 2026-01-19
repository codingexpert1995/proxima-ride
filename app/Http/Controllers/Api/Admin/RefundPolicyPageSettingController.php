<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\RefundPolicyPageSettingResource;
use App\Models\RefundPolicyPageSetting;
use App\Services\RefundPolicyPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class RefundPolicyPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $refundPolicyPageSetting = RefundPolicyPageSetting::query();
        
        $refundPolicyPageSetting = $refundPolicyPageSetting->with(['refundPolicyPageSettingDetail', 'refundPolicyPageSettingDetail.language:id,name']);
        $refundPolicyPageSetting = $refundPolicyPageSetting->first();

        return $this->successResponse($refundPolicyPageSetting ? new RefundPolicyPageSettingResource($refundPolicyPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new RefundPolicyPageSettingService();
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

        $termsOfUsePageSetting = RefundPolicyPageSetting::first();
        if (!$termsOfUsePageSetting) {
            $termsOfUsePageSetting = RefundPolicyPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($termsOfUsePageSetting, $language, $request);
        }

        if ($termsOfUsePageSetting) {
            return $this->successResponse([], "Refund policy page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
