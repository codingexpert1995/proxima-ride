<?php

namespace App\Http\Controllers\Api\Admin;

use App\Services\CloseAccountSettingService;
use Illuminate\Http\Request;
use App\Models\CloseAccountSetting;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\CloseAccountSettingResource;
use App\Traits\StatusResponser;

class CloseAccountSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $closeAccountSetting = CloseAccountSetting::query();

        $closeAccountSetting = $closeAccountSetting->with(['closeAccountSettingDetail', 'closeAccountSettingDetail.language:id,name']);
        $closeAccountSetting = $closeAccountSetting->first();

        return $this->successResponse($closeAccountSetting ? new CloseAccountSettingResource($closeAccountSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new CloseAccountSettingService();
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

        $closeAccountSettingDetail = CloseAccountSetting::first();
        if (!$closeAccountSettingDetail) {
            $closeAccountSettingDetail = CloseAccountSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($closeAccountSettingDetail, $language, $request);
        }

        if ($closeAccountSettingDetail) {
            return $this->successResponse([], "Close account page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
