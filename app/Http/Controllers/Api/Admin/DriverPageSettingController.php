<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\DriverPageSettingResource;
use App\Models\DriverPageSetting;
use App\Services\DriverPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class DriverPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $driverPageSetting = DriverPageSetting::query();

        // $defaultLang = getDefaultLanguage();
        // $driverPageSetting = $driverPageSetting->with(['driverPageSettingDetail' => function ($q) use ($defaultLang) {
        //     $q->where('language_id', $defaultLang->id);
        // }]);

        $driverPageSetting = $driverPageSetting->with(['driverPageSettingDetail', 'driverPageSettingDetail.language:id,name']);
        $driverPageSetting = $driverPageSetting->first();

        return $this->successResponse($driverPageSetting ? new DriverPageSettingResource($driverPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new DriverPageSettingService();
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

        $driverPageSetting = DriverPageSetting::first();
        if (!$driverPageSetting) {
            $driverPageSetting = DriverPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($driverPageSetting, $language, $request);
        }

        if ($driverPageSetting) {
            return $this->successResponse([], "Drivers page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
