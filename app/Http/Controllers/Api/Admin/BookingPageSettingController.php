<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\BookingPageSettingResource;
use App\Models\BookingPageSetting;
use App\Services\BookingPageSettingService;
use App\Traits\StatusResponser;
use Illuminate\Http\Request;

class BookingPageSettingController extends Controller
{
    use StatusResponser;

    public function show()
    {
        $bookingPageSetting = BookingPageSetting::query();
        
        $bookingPageSetting = $bookingPageSetting->with(['bookingPageSettingDetail', 'bookingPageSettingDetail.language:id,name']);
        $bookingPageSetting = $bookingPageSetting->first();

        return $this->successResponse($bookingPageSetting ? new BookingPageSettingResource($bookingPageSetting) : [], 'Data Get Successfully!');
    }

    public function update(Request $request)
    {
        $validationRule = [];
        $errorMessages = [];
        $languages = getAllLanguages();

        $pageSettingService = new BookingPageSettingService();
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

        $bookingPageSetting = BookingPageSetting::first();
        if (!$bookingPageSetting) {
            $bookingPageSetting = BookingPageSetting::create([]);
        }
        foreach ($languages as $language) {
            $pageSettingService->update($bookingPageSetting, $language, $request);
        }

        if ($bookingPageSetting) {
            return $this->successResponse([], "Booking page settings updated successfully.");
        }

        return $this->errorResponse();
    }
}
