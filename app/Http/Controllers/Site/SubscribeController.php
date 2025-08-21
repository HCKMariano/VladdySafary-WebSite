<?php

namespace App\Http\Controllers\Site;

use Exception;
use App\Models\Subscribe;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SubscribeController extends Controller
{
   public function store(Request $request)
    {
        $request->validate(
            [
                'email' => 'required|max:50'

            ],
            [
                'email.required' => 'Informar o email'
            ]
        );
        try {
             $exists = Subscribe::where('email', $request['email'])->exists();
            if ($exists) {
            return redirect()->back()->with('subscribe_exists', '1');
        }
            Subscribe::create([
                'email' => $request->email
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        return redirect()->route('site.home')->with('subscribe_message', '1');
    }
}
