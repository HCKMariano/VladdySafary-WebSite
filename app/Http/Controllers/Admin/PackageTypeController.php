<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\{PackageType, Message, Log};

class PackageTypeController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index()
    {
        $response['data'] = PackageType::OrderBy('id', 'desc')->get();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Listou o tipo de pacote');
        return view('admin.packageType.list.index', $response);
    }

    public function create()
    {
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        return view('admin.packageType.create.index', $response);
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'description' => 'required|min:5|max:255'
            ],
            [
                'description.required' => 'Informar a descrição do tipo de pacote'
            ]
        );
        try {
            packageType::create(
                [
                    'description' => $request->description,
                    'price' => $request->price,
                ]
            );
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Tipo de pacote: ' . $request['description']);
        return redirect()->route('admin.packageType.index')->with('create', '1');
    }

    public function show($id)
    {
        if (Auth::user()->level != 'Administrador' && Auth::user()->id != $id) {
            return redirect()->route('admin.home')->with('NoAuth', '1');
        } else {
            $response['logs'] = Log::where('USER_ID', $id)->orderBy('id', 'desc')->get();
            $response['data'] = packageType::find($id);            
            $response['message'] = Message::where("state", 'Submetido')->count();
            $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
            $this->Logger->log('info', 'Visualizou tipo de pacote com o identificador ' . $id);
            return view('admin.packageType.details.index', $response);
        }
    }

    public function edit($id)
    {
        if (Auth::user()->level != 'Administrador' && Auth::user()->id != $id) {
            return redirect()->route('admin.home')->with('NoAuth', '1');
        } else {
            $response['data'] = packageType::find($id);
            $response['message'] = Message::where("state", 'Submetido')->count();
            $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
            $this->Logger->log('info', 'Entrou em editar o tipo de pacote com o identificador ' . $id);
            return view('admin.packageType.edit.index', $response);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate(
            $request,
            [
                'description' => 'required|min:5|max:255'
            ],
            [
                'description.required' => 'Informar a descrição do tipo de pacote'
            ]
        );
        try {
            packageType::find($id)->update(
                [
                    'description' => $request->description,
                    'price' => $request->price,
                ]
            );
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Editou o tipo de pacote com o identificador ' . $id);
        return redirect()->route('admin.packageType.index')->with('edit', '1');
    }

    public function destroy($id)
    {
        try {
            packageType::find($id)->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Eliminou o tipo de pacote com o identificador ' . $id);
        return redirect()->route('admin.packageType.index')->with('destroy', '1');
    }
}
