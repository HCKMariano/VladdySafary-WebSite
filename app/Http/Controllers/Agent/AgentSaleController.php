<?php

namespace App\Http\Controllers\Agent;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Models\{ agentSale, agentSaleGallery, Log };
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AgentSaleController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index()
    {
        $response['data'] = agentSale::OrderBy('id', 'desc')->get();
        return view('agent.sale.list.index', $response);
    }

    public function create()
    {
        $response['data'] = agentSale::OrderBy('id', 'desc')->get();
        return view('agent.sale.create.index');
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'category' => 'required',
                'province' => 'required',
                'localization' => 'required|max:50',
                'brand' => 'required|max:255',
                'model' => 'required|max:255',
                'colour' => 'required',
                'madeyear' => 'required',
                'unitprice' => 'required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/',
                'image' => 'required|image|mimes:jpg,png,jpeg|max:5000',
                'body' => 'required',
                'placenumb' => 'required|max:2',
                'doornumb' => 'required|max:2',
                'kilometer' => 'required|max:6',
                'conditionterms' => 'required',
                'fioultype' => 'required',
            ],
            [
                'category.required' => 'Informar categoria',
                'province.required' => 'Informar província',
                'localization.required' => 'Informar localização',
                'brand.required' => 'Informar marca',
                'model.required' => 'Informar modelo',
                'colour.required' => 'Informar a cor',
                'madeyear.required' => 'Informar ano de fabrico',
                'unitprice.required' => 'Informar preço unitário',
                'image.required' => 'Selecionar a imagem de capa',
                'body.required' => 'Informar corpo de descrição',
                'placenumb.required' => 'Informar número de lugar',
                'doornumb.required' => 'Informar número de porta',
                'kilometer.required' => 'Informar kilometragem percorrida',
                'conditionterms.required' => 'Informar termos de condições',
                'fioultype.required' => 'Informar tipo de gasolina',
            ]
        );
        $file = $request->file('image')->store('agent_sale_gallery_main_image');
        try {
            agentSale::create(
                [
                    'image' => $file,
                    'name' => $request->name,
                    'category' => $request->category,
                    'province' => $request->province,
                    'localization' => $request->localization,
                    'brand' => $request->brand,
                    'model' => $request->model,
                    'colour' => $request->colour,
                    'madeyear' => $request->madeyear,
                    'unitprice' => $request->unitprice,
                    'image' => $file,
                    'body' => $request->body,
                    'placenumb' => $request->placenumb,
                    'doornumb' => $request->doornumb,
                    'kilometer' => $request->kilometer,
                    'conditionterms' => $request->conditionterms,
                    'fioultype' => $request->fioultype,
                    'status' => 'Pendente',
                ]
            );
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'agente: ' . $request['name'] . ' cadastrou');
        return redirect()->route('agent.sale.index')->with('create', '1');
    }

    public function show($id)
    {
        $response['data'] = agentSale::find($id);
        $response['count']  = agentSaleGallery::where("fk_idAgentSaleGallery", $id)->get()->count();
        $this->Logger->log('info', 'Visualizou capa de galeria de venda com o identificador ' . $id);
        return view('agent.sale.details.index', $response);
    }

    public function edit($id)
    {
        $response['data'] = agentSale::find($id);
        return view('agent.sale.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $this->validate(
            $request,
            [
                'category' => 'required',
                'province' => 'required',
                'localization' => 'required|max:50',
                'brand' => 'required|max:255',
                'model' => 'required|max:255',
                'colour' => 'required',
                'madeyear' => 'required',
                'unitprice' => ['required', 'numeric', 'regex:/^\d+(\.\d{1,2})?$/'],
                'image' => 'image|mimes:jpg,png,jpeg|max:5000',
                'body' => 'required',
                'placenumb' => 'required|max:2',
                'doornumb' => 'required|max:2',
                'kilometer' => 'required|max:6',
                'conditionterms' => 'required',
                'fioultype' => 'required',
            ],
            [
                'category.required' => 'Informar categoria',
                'province.required' => 'Informar província',
                'localization.required' => 'Informar localização',
                'brand.required' => 'Informar marca',
                'model.required' => 'Informar modelo',
                'colour.required' => 'Informar a cor',
                'madeyear.required' => 'Informar ano de fabrico',
                'unitprice.required' => 'Informar preço unitário',
                'image.required' => 'Selecionar a imagem de capa',
                'body.required' => 'Informar corpo de descrição',
                'placenumb.required' => 'Informar número de lugar',
                'doornumb.required' => 'Informar número de porta',
                'kilometer.required' => 'Informar kilometragem percorrida',
                'conditionterms.required' => 'Informar termos de condições',
                'fioultype.required' => 'Informar tipo de gasolina',
            ]
        );
        if ($file = $request->file('image')) {
            $file = $file->store('agent_sale_gallery_main_image');
        } else {
            $file = agentSale::find($id)->image;
        }
        try {
            agentSale::find($id)->update(
                [
                    'image' => $file,
                    'name' => $request->name,
                    'category' => $request->category,
                    'province' => $request->province,
                    'localization' => $request->localization,
                    'brand' => $request->brand,
                    'model' => $request->model,
                    'colour' => $request->colour,
                    'madeyear' => $request->madeyear,
                    'unitprice' => $request->unitprice,
                    'image' => $file,
                    'body' => $request->body,
                    'placenumb' => $request->placenumb,
                    'doornumb' => $request->doornumb,
                    'kilometer' => $request->kilometer,
                    'conditionterms' => $request->conditionterms,
                    'fioultype' => $request->fioultype
                ]
            );
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Editou um registo de venda com o identificador ' . $id);
        return redirect()->route('agent.sale.index')->with('edit', '1');
    }

    public function destroy($id)
    {
        //
    }
}
