<?php

namespace App\Http\Controllers\Agent;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\{ agentSale, agentSaleGallery };

class AgentSaleGalleryController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index($id)
    {
        $response['data'] = agentSale::find($id);
        return view('agent.sale.gallery.list.index', $response);
    }

    public function create($id)
    {
        $response['data'] = agentSale::with(['images'])->find($id);
        return view('agent.sale.gallery.create.index', $response);
    }

    public function store(Request $request, $id)
    {
        $request->validate(
            [
                'images' => 'required|min:1|max:5000',
            ]
        );
        try {
            for ($i = 0; $i < count($request->allFiles()['images']); $i++) {
                $file = $request->allFiles()['images'][$i];
                agentSaleGallery::create([
                    'path' => $file->store("Agent_sale_gallery_cover_image/$id"),
                    'fk_idAgentSaleGallery' => $id
                ]);
            }
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Cadastrou imagens a Galeria de vendas com o identificador ' . $id);
        //return redirect("admin/gallery/show/$id")->with('create_image', '1');
        return redirect()->back()->with('create', '1');
    }

    public function show($id)
    {
        
    }

    public function edit($id)
    {
        
    }

    public function update(Request $request, $id)
    {
        
    }

    public function destroy($id)
    {

    }
}
