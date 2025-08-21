<?php

namespace App\Http\Controllers\Admin;

use App\Classes\Logger;
use App\Models\Subscribe;
use App\Http\Controllers\Controller;

class SubscribeController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger();
    }

    public function index()
    {
        $response['data'] = Subscribe::orderBy('id', 'Desc')->get();
        return view('admin.subscribe.list.index', $response);
    }
}
