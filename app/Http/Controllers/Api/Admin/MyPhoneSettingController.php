<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\MyPhoneSettingResource;
use App\Models\MyPhoneSetting;
use App\Services\MyPhoneSettingService;
use Illuminate\Http\Request;
use App\Traits\StatusResponser;

class MyPhoneSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myPhoneSetting = MyPhoneSetting::query();

        $myPhoneSetting = $myPhoneSetting->with(['myPhoneSettingDetail', 'myPhoneSettingDetail.language:id,name']);
        $myPhoneSetting = $myPhoneSetting->first();

        return $this->successResponse($myPhoneSetting ? new MyPhoneSettingResource($myPhoneSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyPhoneSettingService();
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

        $myPhoneSettingDetail = MyPhoneSetting::first();
        if (!$myPhoneSettingDetail) {
            $myPhoneSettingDetail = MyPhoneSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myPhoneSettingDetail, $language, $request);
        }

        if ($myPhoneSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
