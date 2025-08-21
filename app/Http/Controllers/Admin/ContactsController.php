<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Models\{ Contact, Message};
use App\Http\Controllers\Controller;

class ContactsController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function show()
    {
        $response['data'] = Contact::first();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Visualizou o contacto');
        return view('admin.contact.details.index', $response);
    }

    public function edit()
    {
        $response['data'] = Contact::first();
        $response['message'] = Message::where("state", 'Submetido')->count();
        $response['data_message'] = Message::OrderBy('id', 'desc')->where("state", 'Submetido')->get();
        $this->Logger->log('info', 'Entrou em editar o contacto');
        return view('admin.contact.edit.index', $response);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(
            [
                'person_name' => 'required|min:10|max:50',
                'person_number' => 'required|max:20',
                'person_email' => ['required', 'string', 'email', 'max:255'],
                
                'bookup_name' => 'required|min:10|max:50',
                'bookup_number' => 'required|max:20',
                'bookup_email' => ['required', 'string', 'email', 'max:255'],
                
                'partner_name' => 'required|min:10|max:50',
                'partner_number' => 'required|max:20',
                'partner_email' => ['required', 'string', 'email', 'max:255'],
                
                'supplier_name' => 'required|min:10|max:50',
                'supplier_number' => 'required|max:20',
                'supplier_email' => ['required', 'string', 'email', 'max:255'],
                
                'emergency_number' => 'required|max:20',
                'human_resourcer_phone_number' => 'required|max:20',

                'company_address' => 'required|min:5|max:255',
                'time_table' => 'required|min:5|max:255',
            ],
            [
                'person_name.required' => 'Informar o nome da pessoa',
                'person_number.required' => 'Informar o número de telefone da pessoa',
                'person_email.required' => 'Informar o e-mail da pessoa',

                'bookup_name.required' => 'Informar o nome da bookup',
                'bookup_number.required' => 'Informar o número de telefone da bookup',
                'bookup_email.required' => 'Informar o e-mail da bookup',

                'partner_name.required' => 'Informar o nome do parceiro',
                'partner_number.required' => 'Informar o número de telefone do parceiro',
                'partner_email.required' => 'Informar o e-mail do parceiro',

                'supplier_name.required' => 'Informar o nome do fornecedor',
                'supplier_number.required' => 'Informar o número de telefone do fornecedor',
                'supplier_email.required' => 'Informar o e-mail do fornecedor',

                'emergency_number.required' => 'Informar o número de emergência',
                'human_resourcer_phone_number.required' => 'Informar o número do R.H',

                'company_address.required' => 'Informar o endereço da empresa',

                'time_table.required' => 'Informar o horário de funcionamento da empresa'
            ]
        );
        try {
            Contact::find($id)->update($data);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        $this->Logger->log('info', 'Editou um contacto com o identificador ' . $id);
        return redirect()->route('admin.contact.show')->with('edit', '1');
    }
}
