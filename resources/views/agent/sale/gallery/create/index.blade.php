@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Galeria de Vendas')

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
                                    <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg flex items-center">
                                        <i data-feather="plus" class="w-4 h-4 mr-2"></i>
                                        <a href='{{ url("agent/sale/galery/index/$data->id") }}'>Visualizar Galeria</a>
                                    </button>
                                    </div>
                                        <img src="/storage/{{ $data->image }}" class="img-fluid" alt="{{ $data->image }}">
                                    </div>
                                </div>

                                <!-- Sales Gallery Content -->
                                <main class="p-6">
                                    @include('errors.Agentform')
                                    <form action='{{ url("agent/sale/galery/store/$data->id") }}' method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @include('forms.agent._formAgentSaleGallery.index')
                                    </form>
                                </main>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div>
</div>

@endsection