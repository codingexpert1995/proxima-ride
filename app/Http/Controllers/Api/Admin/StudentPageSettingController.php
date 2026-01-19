<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\StudentPageSettingResource;
use App\Models\StudentPageSetting;
use App\Services\StudentPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class StudentPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $studentPageSetting = StudentPageSetting::query();

        // $defaultLang = getDefaultLanguage();
        // $studentPageSetting = $studentPageSetting->with(['studentPageSettingDetail' => function ($q) use ($defaultLang) {
        //     $q->where('language_id', $defaultLang->id);
        // }]);
        
        $studentPageSetting = $studentPageSetting->with(['studentPageSettingDetail', 'studentPageSettingDetail.language:id,name']);
        $studentPageSetting = $studentPageSetting->first();

        return $this->successResponse($studentPageSetting ? new StudentPageSettingResource($studentPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new StudentPageSettingService();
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

        $studentPageSetting = StudentPageSetting::first();
        if (!$studentPageSetting) {
            $studentPageSetting = StudentPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($studentPageSetting, $language, $request);
        }

        if ($studentPageSetting) {
            return $this->successResponse([], "Students page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
