<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Models\MyWalletSetting;
use App\Traits\StatusResponser;
use App\Http\Controllers\Controller;
use App\Services\MyWalletSettingService;
use App\Http\Resources\Admin\MyWalletSettingResource;

class MyWalletSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $myWalletSetting = MyWalletSetting::query();

        $myWalletSetting = $myWalletSetting->with(['myWalletSettingDetail', 'myWalletSettingDetail.language:id,name']);
        $myWalletSetting = $myWalletSetting->first();

        return $this->successResponse($myWalletSetting ? new MyWalletSettingResource($myWalletSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new MyWalletSettingService();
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

        $myWalletSettingDetail = MyWalletSetting::first();
        if (!$myWalletSettingDetail) {
            $myWalletSettingDetail = MyWalletSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($myWalletSettingDetail, $language, $request);
        }

        if ($myWalletSettingDetail) {
            return $this->successResponse([], "Profile page setting updated successfully.");
        }

        return $this->errorResponse();
    }
}
