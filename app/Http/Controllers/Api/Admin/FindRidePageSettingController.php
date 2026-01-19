<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\FindRidePageSettingResource;
use App\Models\FindRidePageSetting;
use App\Services\FindRidePageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class FindRidePageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $findRidePageSetting = FindRidePageSetting::query();
        
        $findRidePageSetting = $findRidePageSetting->with(['findRidePageSettingDetail', 'findRidePageSettingDetail.language:id,name']);
        $findRidePageSetting = $findRidePageSetting->first();

        return $this->successResponse($findRidePageSetting ? new FindRidePageSettingResource($findRidePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new FindRidePageSettingService();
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

        $findRidePageSetting = FindRidePageSetting::first();
        if (!$findRidePageSetting) {
            $findRidePageSetting = FindRidePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($findRidePageSetting, $language, $request);
        }

        if ($findRidePageSetting) {
            return $this->successResponse([], "Find ride page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
