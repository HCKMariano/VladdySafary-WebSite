<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use App\Models\Message;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }
    
    public function index()
    {
        $response['data'] = Message::OrderBy('id', 'desc')->get();
        
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['messaged'] = Message::where("state", 'Visto')->count();        
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        return view('admin.message.list.index', $response);
    }

    public function show($id)
    {
        $response['data'] = Message::find($id);
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();

        Message::find($id)->update([
                'state' => 'Visto'
            ]);

            return view('admin.message.details.index', $response);        
    }

    public function destroy($id)
    {
        try {
            Message::find($id)->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Eliminou uma mensagem com o identificador ' . $id);
        return redirect()->back()->with('destroy', '1');
    }
}
