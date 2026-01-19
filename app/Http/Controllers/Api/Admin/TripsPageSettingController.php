<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\TripsPageSettingResource;
use App\Models\TripsPageSetting;
use App\Services\TripsPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class TripsPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $tripsPageSetting = TripsPageSetting::query();
        
        $tripsPageSetting = $tripsPageSetting->with(['tripsPageSettingDetail', 'tripsPageSettingDetail.language:id,name']);
        $tripsPageSetting = $tripsPageSetting->first();

        return $this->successResponse($tripsPageSetting ? new TripsPageSettingResource($tripsPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new TripsPageSettingService();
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

        $tripsPageSetting = TripsPageSetting::first();
        if (!$tripsPageSetting) {
            $tripsPageSetting = TripsPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($tripsPageSetting, $language, $request);
        }

        if ($tripsPageSetting) {
            return $this->successResponse([], "Page settings updated successfully.");
        }

        return $this->errorResponse();
    }
}
