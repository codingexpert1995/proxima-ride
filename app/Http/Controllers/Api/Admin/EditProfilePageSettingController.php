<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Models\EditProfilePageSetting;
use App\Services\EditProfileSettingService;
use App\Http\Resources\Admin\EditProfilePageSettingResource;

class EditProfilePageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $editProfilePageSetting = EditProfilePageSetting::query();

        // $defaultLang = getDefaultLanguage();
        // $editProfilePageSetting = $editProfilePageSetting->with(['editProfilePageSettingDetail' => function ($q) use ($defaultLang) {
        //     $q->where('language_id', $defaultLang->id);
        // }]);

        $editProfilePageSetting = $editProfilePageSetting->with(['editProfilePageSettingDetail', 'editProfilePageSettingDetail.language:id,name']);
        $editProfilePageSetting = $editProfilePageSetting->first();

        return $this->successResponse($editProfilePageSetting ? new EditProfilePageSettingResource($editProfilePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new EditProfileSettingService();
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

        $editProfilePageSetting = EditProfilePageSetting::first();
        if (!$editProfilePageSetting) {
            $editProfilePageSetting = EditProfilePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($editProfilePageSetting, $language, $request);
        }

        if ($editProfilePageSetting) {
            return $this->successResponse([], "Edit profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
