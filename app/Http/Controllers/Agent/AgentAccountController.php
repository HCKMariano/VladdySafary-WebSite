<?php

namespace App\Http\Controllers\Agent;

use Exception;
use App\Models\User;
use App\Classes\Logger;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\{Auth, Hash};

class AgentAccountController extends Controller
{
    private $Logger;

    public function __construct()
    {
        $this->Logger = new Logger;
    }

    public function index()
    {
        return view('site.agent.home.index');
    }

    public function store(Request $request)
    {
        $name = $request->input('name');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $password = $request->input('password');

        $data = array(
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'province' => 'Qual é a tua província?',
            'neighborhood' => 'Qual é o teu bairro?',
            'address' => 'Qual é o teu endereço atual?',
            'images' => 'Sem Foto',
            'password' => Hash::make($password),
            'level' => 'Agente',
        );
        $checkemail = User::where('email', $request['email'])->exists();
        $checkphone = User::where('phone', $request['phone'])->exists();
        if ($checkemail) {
            return redirect()->back()->with('exist_email', '1');
        }
        if ($checkphone) {
            return redirect()->back()->with('exist_phone', '1');
        }
        try {
             User::create($data);
        } catch (Exception $e) {
            return redirect()->back()->with('catch', '1');
        }
        return redirect()->back()->with('create', '1');
        $this->Logger->log('info', 'Cadastrou-se utilizador: ' . $request['name']);
    }

    public function login(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        $this->Logger->log('info', 'Iniciou a sessão como agente');

        return redirect()->route('agent.account.home');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy(Request $request)
    {
        $this->Logger->log('info', 'Terminou a sessão');

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('site.home');
    }
}
