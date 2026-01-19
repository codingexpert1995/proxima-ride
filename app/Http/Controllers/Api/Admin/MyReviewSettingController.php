<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\MyPhoneSetting;
use App\Models\MyReviewSetting;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\MyPhoneSettingService;
use App\Services\MyReviewSettingService;
use App\Http\Resources\Admin\MyReviewSettingResource;

class MyReviewSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myReviewSetting = MyReviewSetting::query();

        $myReviewSetting = $myReviewSetting->with(['reviewSettingDetail', 'reviewSettingDetail.language:id,name']);
        $myReviewSetting = $myReviewSetting->first();

        return $this->successResponse($myReviewSetting ? new MyReviewSettingResource($myReviewSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyReviewSettingService();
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

        $myReviewSettingDetail = MyReviewSetting::first();
        if (!$myReviewSettingDetail) {
            $myReviewSettingDetail = MyReviewSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myReviewSettingDetail, $language, $request);
        }

        if ($myReviewSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
