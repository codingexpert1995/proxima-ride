<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\CancellationPageSettingResource;
use App\Models\CancellationPageSetting;
use App\Services\CancellationPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class CancellationPolicyPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $cancellationPageSetting = CancellationPageSetting::query();
        
        $cancellationPageSetting = $cancellationPageSetting->with(['cancellationPageSettingDetail', 'cancellationPageSettingDetail.language:id,name']);
        $cancellationPageSetting = $cancellationPageSetting->first();

        return $this->successResponse($cancellationPageSetting ? new CancellationPageSettingResource($cancellationPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new CancellationPageSettingService();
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

        $cancellationPageSetting = CancellationPageSetting::first();
        if (!$cancellationPageSetting) {
            $cancellationPageSetting = CancellationPageSetting::create([]);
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
