<?php

namespace App\Http\Controllers\Site;

use Exception;
use App\Classes\Logger;
use App\Http\Controllers\Controller;
use App\Models\{ Destiny, DestinyPlan };

class DestinyPlanController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function show($id)
    {
        $response['aim'] = Destiny::find($id);
        $response['data'] = DestinyPlan::where('fk_idDestiny', $id)->get();
        return view('site.gallery.destiny.index', $response);
    }
}
