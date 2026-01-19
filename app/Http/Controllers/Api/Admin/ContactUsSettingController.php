<?php

namespace App\Http\Controllers\Api\Admin;

use App\Services\ContactProximaSettingService;
use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Models\ContactProximaRideSetting;
use App\Http\Resources\Admin\ContactUsSettingResource;

class ContactUsSettingController extends Controller
{
        use StatusResponser;

    public function show()
    {
        $contactUsSetting = ContactProximaRideSetting::query();

        $contactUsSetting = $contactUsSetting->with(['contactProximaRideSettingDetail', 'contactProximaRideSettingDetail.language:id,name']);
        $contactUsSetting = $contactUsSetting->first();

        return $this->successResponse($contactUsSetting ? new ContactUsSettingResource($contactUsSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ContactProximaSettingService();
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

        $contactUsSettingDetail = ContactProximaRideSetting::first();
        if (!$contactUsSettingDetail) {
            $contactUsSettingDetail = ContactProximaRideSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($contactUsSettingDetail, $language, $request);
        }

        if ($contactUsSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
