<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\{Message, Log, Service};

class ServiceController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index()
    {
        $response['data'] = Service::OrderBy('id', 'desc')->get();
        $response['count'] = Service::count();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Listou a serviço');
        return view('admin.service.list.index', $response);
    }

    public function create()
    {
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        return view('admin.service.create.index', $response);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'title' => 'required|min:5|max:255',
                'price' => 'required|min:5|max:25',
                'description' => 'required|min:5|max:255',
                'duration' => 'required|min:5|max:25',
            ]
        );
        try {
            $data = Service::create([
                'title' => $request->title,
                'description' => $request->description,
                'duration' => $request->duration,
                'price' => $request->price,
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Cadastrou um serviço com o destino ' . $data->title);
        return redirect()->route('admin.service.index')->with('create', '1');
    }

    public function show($id)
    {
        if (Auth::user()->level != 'Administrador' && Auth::user()->id != $id) {
            return redirect()->route('admin.home')->with('NoAuth', '1');
        } else {
            $response['logs'] = Log::where('USER_ID', $id)->orderBy('id', 'desc')->get();
            $response['data'] = Service::find($id);
            $response['message'] = Message::where("state", 'Submetido')->count();
            $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
            $this->Logger->log('info', 'Visualizou um serviço com o identificador ' . $id);
            return view('admin.service.details.index', $response);
        }
    }

    public function edit($id)
    {
        if (Auth::user()->level != 'Administrador' && Auth::user()->id != $id) {
            return redirect()->route('admin.home')->with('NoAuth', '1');
        } else {
            $response['data'] = Service::find($id);
            $response['message'] = Message::where("state", 'Submetido')->count();
            $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
            $this->Logger->log('info', 'Entrou em editar serviço com o identificador ' . $id);
            return view('admin.service.edit.index', $response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'title' => 'required|min:5|max:50',
                'description' => 'required|min:5|max:255',
                'duration' => 'required|min:5|max:25',
                'price' => 'required|min:5|max:25',
            ]
        );
        try {
            Service::find($id)->update(
                [
                    'title' => $request->title,
                    'description' => $request->description,
                    'duration' => $request->duration,
                    'price' => $request->price,
                ]
            );
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $response['data'] = Service::get();
        $this->Logger->log('info', 'Editou o serviço com o identificador ' . $id);
        return redirect()->route('admin.service.index')->with('edit', '1');
    }

    public function destroy($id)
    {
        try {
            Service::find($id)->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Eliminou um serviço com o identificador ' . $id);
        return redirect()->back()->with('destroy', '1');
    }
}
