<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

class LanguageController extends Controller
{
    public function switchLang($lang)
    {
        $allowedLangs = ['en', 'tr', 'pl'];

        if (in_array($lang, $allowedLangs)) {
            Session::put('applocale', $lang);
        }

        return Redirect::back();
    }
}