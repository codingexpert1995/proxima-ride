<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Models\BillingAddressSetting;
use App\Services\BillingAddressSettingService;
use App\Http\Resources\Admin\BillingAddressSettingResource;

class BillingAdressSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $billingAddressSetting = BillingAddressSetting::query();

        $billingAddressSetting = $billingAddressSetting->with(['billingAddressSettingDetail', 'billingAddressSettingDetail.language:id,name']);
        $billingAddressSetting = $billingAddressSetting->first();

        return $this->successResponse($billingAddressSetting ? new BillingAddressSettingResource($billingAddressSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new BillingAddressSettingService();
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

        $billingAddressSettingDetail = BillingAddressSetting::first();
        if (!$billingAddressSettingDetail) {
            $billingAddressSettingDetail = BillingAddressSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($billingAddressSettingDetail, $language, $request);
        }

        if ($billingAddressSettingDetail) {
            return $this->successResponse([], "billing address page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
