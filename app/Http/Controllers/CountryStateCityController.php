<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class CountryStateCityController extends Controller
{
    public function getState(Request $request)
    {
        $data['states'] = State::where("country_id",$request->country_id)->where('status', '1')
                    ->orderBy("name", "asc")->get(["name","id"]);
        return response()->json($data);
    }

    public function getCity(Request $request)
    {
        $cities = City::with(['state:id,abrv,country_id', 'state.country:id,name'])->where('status', '1');

        if(isset($request->state_id) && $request->state_id != 0){
            $cities = $cities->where('state_id', $request->state_id);
        }

        if(isset($request->search) && $request->search != ""){
            $cities = $cities->where('name', 'like', $request->search.'%');
        }

        $cities = $cities->orderBy('name', 'asc')->get();


        $data['cities'] = $cities;
        return response()->json($data);
    }

    public function getCityDistance(Request $request)
    {
        $distance= 0;
        $googleApiData = $this->getDataFromGoogleApi($request->searchData, $request->search);
        if(isset($googleApiData) && !empty($googleApiData)){
            
            $distance = isset($googleApiData['rows']) && isset($googleApiData['rows'][0]) && isset($googleApiData['rows'][0]['elements']) && isset($googleApiData['rows'][0]['elements'][0]) && isset($googleApiData['rows'][0]['elements'][0]['distance']) ? $googleApiData['rows'][0]['elements'][0]['distance']['value'] : 0;
        }
        
        if($distance != 0){
            $distance = round(($distance / 1000), 2);
        }

        $siteSetting = SiteSetting::first();

        $pricePerKm = $siteSetting->price_per_km;

        $pricePerKm = isset($pricePerKm) ? $pricePerKm : 0;

        $pricePerKm = $pricePerKm * $distance; 

        $data['pricePerKm'] = round($pricePerKm, 2); // $pricePerKm;
        return response()->json($data);
    }

    public function getDataFromGoogleApi($from, $to){

        $apiKey = env('GOOGLE_API_KEY');
        $ch = curl_init();

        $from = str_replace(" ", "", $from);
        $to = str_replace(" ", "", $to);

        curl_setopt($ch, CURLOPT_URL, "https://maps.googleapis.com/maps/api/distancematrix/json?origins=".$from."&destinations=".$to."&units=imperial&key=".$apiKey."");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if(curl_errno($ch)) {
            echo 'cURL Error: ' . curl_error($ch);
        }

        curl_close($ch);

        $data = json_decode($response, true);


        return $data;
    }
}
