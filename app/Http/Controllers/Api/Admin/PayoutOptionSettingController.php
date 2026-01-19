<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Models\PayoutOptionSetting;
use App\Http\Controllers\Controller;
use App\Services\PayoutSettingService;
use App\Http\Resources\Admin\PayoutOptionSettingResource;

class PayoutOptionSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $payoutSetting = PayoutOptionSetting::query();

        $payoutSetting = $payoutSetting->with(['payoutOptionSettingDetail', 'payoutOptionSettingDetail.language:id,name']);
        $payoutSetting = $payoutSetting->first();

        return $this->successResponse($payoutSetting ? new PayoutOptionSettingResource($payoutSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new PayoutSettingService();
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

        $payoutOptionSettingDetail = PayoutOptionSetting::first();
        if (!$payoutOptionSettingDetail) {
            $payoutOptionSettingDetail = PayoutOptionSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($payoutOptionSettingDetail, $language, $request);
        }

        if ($payoutOptionSettingDetail) {
            return $this->successResponse([], "Payout option page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
