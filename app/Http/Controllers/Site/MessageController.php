<?php

namespace App\Http\Controllers\Site;

use Exception;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|min:5|max:50',
                'email' => 'required|max:50',
                'subject' => 'required|min:5|max:50',
                'message' => 'required|min:10',

            ],
            [
                'name.required' => 'Informar o nome',
                'email.required' => 'Informar o email',
                'subject.required' => 'Informar o assunto',
                'message.required' => 'Informar a mensagem',
            ]
        );
        try {
            Message::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message,
                'state' => 'Submetido',
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        return redirect()->route('site.home')->with('message', '1');
    }
}