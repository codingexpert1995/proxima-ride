<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ReferralPageSettingResource;
use App\Models\ReferralPageSetting;
use App\Services\ReferralPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class ReferralPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $referralPageSetting = ReferralPageSetting::query();
        
        $referralPageSetting = $referralPageSetting->with(['referralPageSettingDetail', 'referralPageSettingDetail.language:id,name']);
        $referralPageSetting = $referralPageSetting->first();

        return $this->successResponse($referralPageSetting ? new ReferralPageSettingResource($referralPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ReferralPageSettingService();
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

        $referralPageSetting = ReferralPageSetting::first();
        if (!$referralPageSetting) {
            $referralPageSetting = ReferralPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($referralPageSetting, $language, $request);
        }

        if ($referralPageSetting) {
            return $this->successResponse([], "Referral page settings updated successfully.");
        }

        return $this->errorResponse();
    }
}
