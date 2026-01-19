<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\ChatsPageSettingResource;
use App\Models\ChatsPageSetting;
use App\Services\ChatsPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class ChatsPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $chatsPageSetting = ChatsPageSetting::query();
        
        $chatsPageSetting = $chatsPageSetting->with(['chatsPageSettingDetail', 'chatsPageSettingDetail.language:id,name']);
        $chatsPageSetting = $chatsPageSetting->first();

        return $this->successResponse($chatsPageSetting ? new ChatsPageSettingResource($chatsPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new ChatsPageSettingService();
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

        $chatsPageSetting = ChatsPageSetting::first();
        if (!$chatsPageSetting) {
            $chatsPageSetting = ChatsPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($chatsPageSetting, $language, $request);
        }

        if ($chatsPageSetting) {
            return $this->successResponse([], "Page settings updated successfully.");
        }

        return $this->errorResponse();
    }
}
