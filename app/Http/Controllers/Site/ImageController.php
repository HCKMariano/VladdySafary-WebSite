<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\{Gallery, ImageGallery};

class ImageController extends Controller
{
    public function index()
    {
        $response['galleries'] = Gallery::orderBy('id', 'desc')->paginate(30);
        $response['count'] = Gallery::count();
        return view('site.gallery.image.all.index', $response);
    }
}
