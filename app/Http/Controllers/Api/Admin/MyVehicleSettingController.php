<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Models\MyVehicleSetting;
use App\Http\Controllers\Controller;
use App\Services\MyVehicleSettingService;
use App\Http\Resources\Admin\MyVehicleSettingResource;

class MyVehicleSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myVehicleSetting = MyVehicleSetting::query();

        $myVehicleSetting = $myVehicleSetting->with(['myVehicleSettingDetail', 'myVehicleSettingDetail.language:id,name']);
        $myVehicleSetting = $myVehicleSetting->first();

        return $this->successResponse($myVehicleSetting ? new MyVehicleSettingResource($myVehicleSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyVehicleSettingService();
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

        $myVehicleSettingDetail = MyVehicleSetting::first();
        if (!$myVehicleSettingDetail) {
            $myVehicleSettingDetail = MyVehicleSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myVehicleSettingDetail, $language, $request);
        }

        if ($myVehicleSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
