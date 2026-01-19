<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\RideDetailPageSettingResource;
use App\Models\RideDetailPageSetting;
use App\Services\RideDetailPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class RideDetailPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $rideDetailPageSetting = RideDetailPageSetting::query();

        // $defaultLang = getDefaultLanguage();
        // $rideDetailPageSetting = $rideDetailPageSetting->with(['rideDetailPageSettingDetail' => function ($q) use ($defaultLang) {
        //     $q->where('language_id', $defaultLang->id);
        // }]);
        
        $rideDetailPageSetting = $rideDetailPageSetting->with(['rideDetailPageSettingDetail', 'rideDetailPageSettingDetail.language:id,name']);
        $rideDetailPageSetting = $rideDetailPageSetting->first();

        return $this->successResponse($rideDetailPageSetting ? new RideDetailPageSettingResource($rideDetailPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new RideDetailPageSettingService();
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

        $rideDetailPageSetting = RideDetailPageSetting::first();
        if (!$rideDetailPageSetting) {
            $rideDetailPageSetting = RideDetailPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($rideDetailPageSetting, $language, $request);
        }

        if ($rideDetailPageSetting) {
            return $this->successResponse([], "Trip detail page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
