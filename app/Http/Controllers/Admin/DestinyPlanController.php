<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\{Destiny, DestinyPlan, Message, PackageType};

class DestinyPlanController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function create($id)
    {
        $response['data'] = Destiny::find($id);
        $response['packageType'] = PackageType::get();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Visualizar o plano de destino com o identificador ' . $id);
        return view('admin.destinyPlan.create.index', $response);
    }

    public function store(Request $request, $id)
    {
        $request->validate(
            [
                'fk_idPackageType' => 'required',
                'price' => 'required|max:25',
                'personnumber' => 'required|min:1|max:5',
                'distance' => 'required|min:5|max:25',
                'safetime' => 'required|min:5|max:25',
                'acommodation' => 'required|min:5|max:25',
                'body' => 'required|min:10',
            ],
            [
                'fk_idPackageType.required' => 'Informar o tipo de pacote',
                'price.required' => 'Informar o preço do pacote',
                'personnumber.required' => 'Informar o número de pessoa',
                'distance.required' => 'Informar o distância a percorrer',
                'safetime.required' => 'Informar o tempo útil',
                'acommodation.required' => 'Informar a acomodação',
                'body.required' => 'Informar o contéudo detalhado'
            ],
        );
         try {
            $destiny = DestinyPlan::create([
                'fk_idDestiny' => $id,
                'description' => $request->fk_idPackageType,
                'price' => $request->price,
                'personnumber' => $request->personnumber,
                'distance' => $request->fk_idPackageType,
                'safetime' => $request->safetime,
                'acommodation' => $request->acommodation,
                'body' => $request->body,
            ]);
         } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Cadastrou um plano de destino com a entidade destino', $destiny->id);
        return redirect("admin/destiny/show/$id")->with('create', '1');
    }
}
