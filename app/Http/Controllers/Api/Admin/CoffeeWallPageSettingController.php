<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\CoffeeWallPageSettingResource;
use App\Models\CoffeeWallPageSetting;
use App\Services\CoffeeWallSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class CoffeeWallPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $coffeeWallPageSetting = CoffeeWallPageSetting::query();
        
        $coffeeWallPageSetting = $coffeeWallPageSetting->with(['coffeeWallPageSettingDetail', 'coffeeWallPageSettingDetail.language:id,name']);
        $coffeeWallPageSetting = $coffeeWallPageSetting->first();

        return $this->successResponse($coffeeWallPageSetting ? new CoffeeWallPageSettingResource($coffeeWallPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new CoffeeWallSettingService();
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

        $coffeeWallSetting = CoffeeWallPageSetting::first();
        if (!$coffeeWallSetting) {
            $coffeeWallSetting = CoffeeWallPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($coffeeWallSetting, $language, $request);
        }

        if ($coffeeWallSetting) {
            return $this->successResponse([], "Coffee wall setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
