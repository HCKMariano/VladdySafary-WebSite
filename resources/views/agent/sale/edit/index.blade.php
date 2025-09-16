@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Editar Vendas')

@section('content')

<div class="flex h-screen overflow-hidden">
        <!-- Main Content -->
        <div class="flex-1 ml-20 md:ml-64 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Vendas</h1>
                <div class="flex items-center space-x-4">
                    <!-- User profile same as index.html -->
                     <p class="text-blue-600 font-medium rounded-lg transition-all">{{ Auth::user()->name }}</p>
                </div>
            </header>

            <!-- Sales Content -->
            <main class="p-6">
                @include('errors.Agentform')
                <form action="{{ route('agent.sale.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('forms.agent._formSale.index')
                </form>
            </main>
        </div>
</div>

@endsection