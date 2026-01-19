<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\PaymentSetting;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\PaymentSettingService;
use App\Http\Resources\Admin\PaymentOptionSettingResource;

class PaymentOptionSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $paymentSetting = PaymentSetting::query();

        $paymentSetting = $paymentSetting->with(['paymentSettingDetail', 'paymentSettingDetail.language:id,name']);
        $paymentSetting = $paymentSetting->first();

        return $this->successResponse($paymentSetting ? new PaymentOptionSettingResource($paymentSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new PaymentSettingService();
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

        $paymentSettingDetail = PaymentSetting::first();
        if (!$paymentSettingDetail) {
            $paymentSettingDetail = PaymentSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($paymentSettingDetail, $language, $request);
        }

        if ($paymentSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
