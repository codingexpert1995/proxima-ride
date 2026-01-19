<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\PostRidePageSettingResource;
use App\Models\PostRidePageSetting;
use App\Services\PostRidePageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class PostRidePageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $postRidePageSetting = PostRidePageSetting::query();
        
        $postRidePageSetting = $postRidePageSetting->with(['postRidePageSettingDetail','postRidePageSettingSubDetail','postRidePageSettingSubDetail.language:id,name', 'postRidePageSettingDetail.language:id,name']);
        $postRidePageSetting = $postRidePageSetting->first();

        return $this->successResponse($postRidePageSetting ? new PostRidePageSettingResource($postRidePageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new PostRidePageSettingService();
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

        $postRidePageSetting = PostRidePageSetting::first();
        if (!$postRidePageSetting) {
            $postRidePageSetting = PostRidePageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($postRidePageSetting, $language, $request);
        }

        if ($postRidePageSetting) {
            return $this->successResponse([], "Post ride page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
