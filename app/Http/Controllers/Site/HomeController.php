<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\{Contact, Destiny, Gallery, Partner, Service, ServiceHire, Video};

class HomeController extends Controller
{
    public function index()
    {
        $response["services"] = Service::get();
        $response["servicesHire"] = ServiceHire::get();
        $response["imageGallery"] = Gallery::OrderBy('id', 'desc')->limit(8)->get();
        $response["videoGallery"] = Video::OrderBy('id', 'desc')->limit(2)->get();
        $response["destinyGallery"] = Destiny::OrderBy('id', 'desc')->limit(3)->get();
        $response["partner"] = Partner::OrderBy('id', 'desc')->limit(10)->get();
        $response["contact"] = Contact::first();
        return view('site.home.index', $response);
    }
}