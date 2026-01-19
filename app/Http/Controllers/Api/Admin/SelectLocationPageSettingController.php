<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\SelectLocationPageSettingResource;
use App\Models\SelectLocationSetting;
use App\Services\SelectLocationPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class SelectLocationPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $selectLocationPageSetting = SelectLocationSetting::query();
        
        $selectLocationPageSetting = $selectLocationPageSetting->with(['selectLocationSettingDetail', 'selectLocationSettingDetail.language:id,name']);
        $selectLocationPageSetting = $selectLocationPageSetting->first();

        return $this->successResponse($selectLocationPageSetting ? new SelectLocationPageSettingResource($selectLocationPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new SelectLocationPageSettingService();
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

        $selectLocationSetting = SelectLocationSetting::first();
        if (!$selectLocationSetting) {
            $selectLocationSetting = SelectLocationSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($selectLocationSetting, $language, $request);
        }

        if ($selectLocationSetting) {
            return $this->successResponse([], "Page settings updated successfully.");
        }

        return $this->errorResponse();
    }
}
