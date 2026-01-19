<?php

use App\Models\Language;
use Illuminate\Support\Facades\Session;

if (!function_exists('getAllLanguages')) {
    function getAllLanguages()
    {
        return Language::get();
    }
}

if (!function_exists('getDefaultLanguage')) {
    function getDefaultLanguage($isWeb = false)
    {
        $lang = '';
        $webLanguage = Session::get('webLanguage');
        if ($isWeb && isset($webLanguage) && !empty($webLanguage)) {
            $lang = Language::where('id', $webLanguage)->first();
        } else {
            $lang = Language::whereIsDefault(1)->first();
        }

        return $lang ? $lang : Language::first();
    }
}

if (!function_exists("updateLangByAbber")) {
    function updateLangByAbber($abbreviation)
    {
        $language = Language::where('abbreviation', $abbreviation)->first();
        if (!$language) {
            $language = getDefaultLanguage(true);
        }
        Session::put('webLanguage', $language->id);
        return 1;
    }
}

if (!function_exists('numberToWords')) {
    function numberToWords($number)
    {
        if (!is_numeric($number)) {
            return $number;
        }

        $f = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
        $words = $f->format($number);
        return ucfirst($words);
    }
}

