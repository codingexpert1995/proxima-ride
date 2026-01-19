<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\FirmCancellationPageSettingResource;
use App\Models\FirmCancellationPageSetting;
use App\Services\FirmCancellationPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class FirmCancellationPolicyPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $cancellationPageSetting = FirmCancellationPageSetting::query();
        
        $cancellationPageSetting = $cancellationPageSetting->with(['CancellationPageSettingDetail', 'CancellationPageSettingDetail.language:id,name']);
        $cancellationPageSetting = $cancellationPageSetting->first();

        return $this->successResponse($cancellationPageSetting ? new FirmCancellationPageSettingResource($cancellationPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();
        
        $pageSettingService = new FirmCancellationPageSettingService();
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
        
        $cancellationPageSetting = FirmCancellationPageSetting::first();
        if (!$cancellationPageSetting) {
            $cancellationPageSetting = FirmCancellationPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($cancellationPageSetting, $language, $request);
        }

        if ($cancellationPageSetting) {
            return $this->successResponse([], "Cancellation page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
