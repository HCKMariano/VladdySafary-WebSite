@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Detalhes de Vendas')

@section('content')

<div class="flex h-screen overflow-hidden">
    <!-- Main Content -->
    <div class="flex-1 ml-20 md:ml-64 overflow-auto">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Detalhes de Vendas</h1>
            <div class="flex items-center space-x-4">
                <!-- User profile same as index.html -->
                <p class="text-blue-600 font-medium rounded-lg transition-all">{{ Auth::user()->name }}</p>
            </div>
        </header>
        
        <div class="container justify-content-center mt-4 mb-5">
            <div class="row align-items-center mx-2">
                <div class="col-lg-12 my-2 col-md-6 col-6">
                    <div class="card row align-items-center">
                        <hr>
                        <div class="col-md-4 mb-2">
                            <p class="mb-1 text-dark"><b>Última atualização:</b>
                                {{ date('d-m-Y H:m', strtotime($data->updated_at)) }}
                            </p>
                        </div>
                        <div class="col-md-4 mb-2">
                            <p class="mb-1 text-dark"><b>Categoria:</b>
                                {{ $data->category }}
                            </p>
                        </div>
                        <div class="col-md-4 mb-2">
                            <p class="mb-1 text-dark"><b>Endereço:</b>
                                {{ $data->localization }}, {{ $data->province }}
                            </p>
                        </div>
                        <p class="mb-1 text-dark"><b>Preço unitário:</b> {{ number_format($data->unitprice, 0) }} - Kwanzas
                        /<b>Nº de Lugares:</b> {{ $data->placenumb }} / <b>Nº de Portas:</b> {{ $data->doornumb }}</p>
                         <p class="mb-1 text-dark"><b>Negociavél:</b> {{ $data->conditionterms }}
                        /<b>Tipo de combustivél:</b> {{ $data->fioultype }} / <b>Kilometragem:</b> {{ $data->kilometer }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12 mt-2 col-md-12 col-12">
            <div class="card row align-items-center">
                <div class="card-body">
                    <div class="container-fluid">
                        <div class="row justify-content-center">
                            <div class="col-12 col-lg-10">
                                <div class="row align-items-center my-4">
                                    <div class="bg-white shadow-sm p-4 flex justify-between items-center">
                                        <h3 class="page-title">{{ $data->brand }} {{ $data->model }} {{ $data->madeyear }}</h3>
                                    </div>
                                    <div class="bg-white shadow-sm p-4 flex justify-between">
                                        <textarea class="w-full border rounded-lg px-4 py-2" style="min-height:300px; min-width:100%" readonly>{{ isset($data->body) ? $data->body : old('body') }}</textarea>
                                    </div>
                                </div>

                                <div class="card-deck mb- mx-2">
                                    <div class="card border-0 bg-transparent text-center">                                        
                                    <div class="p-6 border-b flex justify-between items-center">
                                    <h3 class="text-lg font-semibold">Capa principal</h3>
                                    <button class="bg-orange-500 hover:bg-orange-100 text-white py-2 px-2 rounded-lg flex">
                                        <i data-feather="plus" class="w-4 h-4 mr-2"></i>
                                        <a href="{{ url("agent/sale/galery/index/$data->id") }}">Visualizar Galeria</a>
                                    </button>
                                    <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg flex items-center">
                                        <i data-feather="plus" class="w-4 h-4 mr-2"></i>
                                        <a href="{{ url("agent/sale/galery/create/$data->id") }}">Galeria</a>
                                    </button>
                                    </div>
                                        <img src="/storage/{{ $data->image }}" class="img-fluid" alt="{{ $data->image }}">
                                    </div>
                                    <h3 class="page-title">Total Imagens: {{ $count }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>              
    </div>
</div>

@endsection