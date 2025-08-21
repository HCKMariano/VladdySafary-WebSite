<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Models\{ Destiny, DestinyPlan, Message };
use App\Http\Controllers\Controller;

class DestinyController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index()
    {
        $response['data'] = Destiny::OrderBy('id', 'desc')->get();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Listou as Noticias');
        return view('admin.destiny.list.index', $response);
    }

    public function create()
    {
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Entrou em Criar destino');
        return view('admin.destiny.create.index', $response);
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'path' => 'required|image|mimes:jpg,png,jpeg|max:5000',
                'title' => 'required|min:5|max:50',
                'price' => 'required|min:5|max:25',
                'body' => 'required|min:10',

            ],
            [
                'title.required' => 'Informar o título',
                'body.required' => 'Informar o conteúdo',
                'path.required' => 'Informar a imagem de capa',
                'price.required' => 'Informar a preço inicial',
            ]
        );
        $file = $request->file('path')->store('destiny_image');
        try {
            $destiny = Destiny::create([
                'path' => $file,
                'title' => $request->title,
                'body' => $request->body,
                'price' => $request->price,
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Cadastrou uma destino com o titulo ' . $destiny->title);
        return redirect()->route('admin.destiny.index')->with('create', '1');
    }

    public function show($id)
    {
        $response['data'] = Destiny::find($id);        
        $response['count']  = DestinyPlan::where("fk_idDestiny", $id)->get()->count();
        $response['plans']  = DestinyPlan::where("fk_idDestiny", $id)->get();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_internship'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Visualizar o destino com o identificador ' . $id);
        return view('admin.destiny.details.index', $response);
    }

    public function edit($id)
    {
        $response['data'] = Destiny::find($id);
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Entrou em editar destino com o identificador ' . $id);
        return view('admin.destiny.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'title' => 'required|min:5|max:50',
                'price' => 'required|min:5|max:25',
                'body' => 'required|min:10',
            ],
            [
                'title.required' => 'Informar o título',
                'body.required' => 'Informar o conteúdo',
                'price.required' => 'Informar a preço inicial',
            ]
        );
        if ($file = $request->file('path')) {
            $file = $file->store('news_image');
        } else {
            $file = Destiny::find($id)->path;
        }
        try {
            Destiny::find($id)->update([
                'path' => $file,
                'title' => $request->title,
                'body' => $request->body,
                'price' => $request->price
            ]);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Editou um destino  com o identificador ' . $id);
        return redirect()->route('admin.destiny.index')->with('edit', '1');
    }

    public function destroy($id)
    {
        try {
            Destiny::find($id)->delete();
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Eliminou um destino com o identificador ' . $id);
        return redirect()->back()->with('destroy', '1');
    }
}
