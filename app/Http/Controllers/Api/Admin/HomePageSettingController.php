<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\HomePageSettingResource;
use App\Models\HomePageSetting;
use App\Services\HomePageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class HomePageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $homePageSetting = HomePageSetting::query();

        // $defaultLang = getDefaultLanguage();
        // $homePageSetting = $homePageSetting->with(['homePageSettingDetail' => function ($q) use ($defaultLang) {
        //     $q->where('language_id', $defaultLang->id);
        // }]);
        
        $homePageSetting = $homePageSetting->with(['homePageSettingDetail', 'homePageSettingDetail.language:id,name']);
        $homePageSetting = $homePageSetting->first();

        return $this->successResponse($homePageSetting ? new HomePageSettingResource($homePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new HomePageSettingService();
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

        $homePageSetting = HomePageSetting::first();
        if (!$homePageSetting) {
            $homePageSetting = HomePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($homePageSetting, $language, $request);
        }

        if ($homePageSetting) {
            return $this->successResponse([], "Home page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
