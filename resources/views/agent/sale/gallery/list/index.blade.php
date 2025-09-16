@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Detalhes de Vendas')

@section('content')

<div class="flex h-screen overflow-hidden">
    <!-- Main Content -->
    <div class="flex-1 ml-20 md:ml-64 overflow-auto">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Galeria de Vendas</h1>
            <div class="flex items-center space-x-4">
                <!-- User profile same as index.html -->
                <p class="text-blue-600 font-medium rounded-lg transition-all">{{ Auth::user()->name }}</p>
            </div>
        </header>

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
                            </div>
                            <div class="card-deck mb- mx-2">
                                <div class="card border-0 bg-transparent text-center">                                        
                                <div class="p-6 border-b flex justify-between items-center">
                                <h3 class="text-lg font-semibold">Capa principal</h3>
                                </div>
                                    <img src="/storage/{{ $data->image }}" class="img-fluid" alt="{{ $data->image }}">
                                </div>                                
                            </div>                          
                            </div>
                            </div>
                        </div>
                    </div>                        
                </div>
        </div>
        
        <div class="col-4">
            <div class="card row align-items-center">
                <div class="card-body">
                    <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-12 col-lg-10">
                            <div class="card-deck mb- mx-2">
                                <div class="card border-0 bg-transparent text-center">                                        
                                <div class="p-6 border-b flex justify-between items-center">
                                </div>
                                    @foreach($data->images as $item)
                                        <img src="/storage/{{ $item->path }}" class="img-fluid" alt="{{ $item->path }}">
                                    @endforeach
                                </div>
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