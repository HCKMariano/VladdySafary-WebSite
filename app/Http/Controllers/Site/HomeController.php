<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\{Contact, Destiny, Gallery, Partner, Service, ServiceHire, Video};

class HomeController extends Controller
{
    public function index()
    {
        return view('site.home.index');
    }
}