<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Models\MyStudentCardSetting;
use App\Services\MyStudentCardSettingService;
use App\Http\Resources\Admin\MyStudentCardSettingResource;

class MyStudentCardSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myStudentCardSetting = MyStudentCardSetting::query();

        $myStudentCardSetting = $myStudentCardSetting->with(['myStudentSettingDetail', 'myStudentSettingDetail.language:id,name']);
        $myStudentCardSetting = $myStudentCardSetting->first();

        return $this->successResponse($myStudentCardSetting ? new MyStudentCardSettingResource($myStudentCardSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyStudentCardSettingService();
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

        $StudentCardSettingDetail = MyStudentCardSetting::first();
        if (!$StudentCardSettingDetail) {
            $StudentCardSettingDetail = MyStudentCardSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($StudentCardSettingDetail, $language, $request);
        }

        if ($StudentCardSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
