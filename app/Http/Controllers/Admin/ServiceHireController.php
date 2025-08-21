<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\{Log, Message, ServiceHire};

class ServiceHireController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index()
    {
        $response['data'] = ServiceHire::OrderBy('id', 'desc')->get();
        $response['count'] = ServiceHire::count();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Listou a serviço');
        return view('admin.serviceHire.list.index', $response);
    }

    public function create()
    {
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        return view('admin.serviceHire.create.index', $response);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'description' => 'required|min:5|max:255',
            ]
        );
        try {
            $data = ServiceHire::create([
                'description' => $request->description,
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Cadastrou um serviço de aluguel com o titulo ' . $data->title);
        return redirect()->route('admin.serviceHire.index')->with('create', '1');
    }

    public function show($id)
    {
        if (Auth::user()->level != 'Administrador' && Auth::user()->id != $id) {
            return redirect()->route('admin.home')->with('NoAuth', '1');
        } else {
            $response['logs'] = Log::where('USER_ID', $id)->orderBy('id', 'desc')->get();
            $response['data'] = ServiceHire::find($id);
            $response['message'] = Message::where("state", 'Submetido')->count();
            $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
            $this->Logger->log('info', 'Visualizou um serviço de aluguel com o identificador ' . $id);
            return view('admin.serviceHire.details.index', $response);
        }
    }

    public function edit($id)
    {
        if (Auth::user()->level != 'Administrador' && Auth::user()->id != $id) {
            return redirect()->route('admin.home')->with('NoAuth', '1');
        } else {
            $response['data'] = ServiceHire::find($id);
            $response['message'] = Message::where("state", 'Submetido')->count();
            $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
            $this->Logger->log('info', 'Entrou em editar serviço de aluguel com o identificador ' . $id);
            return view('admin.serviceHire.edit.index', $response);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'description' => 'required|min:5|max:255',
            ]
        );
        try {
            ServiceHire::find($id)->update(
                [
                    'description' => $request->description,
                ]
            );
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $response['data'] = ServiceHire::get();
        $this->Logger->log('info', 'Editou o serviço de aluguel com o identificador ' . $id);
        return redirect()->route('admin.serviceHire.index')->with('edit', '1');
    }

    public function destroy($id)
    {
        try {
            ServiceHire::find($id)->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Eliminou um serviço de aluguel com o identificador ' . $id);
        return redirect()->back()->with('destroy', '1');
    }
}
