<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\DisputePageSettingResource;
use App\Models\DisputePageSetting;
use App\Services\DisputePageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class DisputePolicyPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $disputePageSetting = DisputePageSetting::query();
        
        $disputePageSetting = $disputePageSetting->with(['disputePageSettingDetail', 'disputePageSettingDetail.language:id,name']);
        $disputePageSetting = $disputePageSetting->first();

        return $this->successResponse($disputePageSetting ? new DisputePageSettingResource($disputePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new DisputePageSettingService();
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

        $disputePageSetting = DisputePageSetting::first();
        if (!$disputePageSetting) {
            $disputePageSetting = DisputePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($disputePageSetting, $language, $request);
        }

        if ($disputePageSetting) {
            return $this->successResponse([], "Dispute page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
