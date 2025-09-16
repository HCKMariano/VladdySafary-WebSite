@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Listar Vendas')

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
                <!-- Sales Filters -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div class="mb-4 md:mb-0">
                            <h3 class="text-lg font-semibold">Filtrar Vendas</h3>
                        </div>
                        <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-4">
                            <select class="border rounded-lg px-4 py-2">
                                <option>Todos os Status</option>
                                <option>Concluído</option>
                                <option>Pendente</option>
                                <option>Cancelado</option>
                            </select>
                            <input type="date" class="border rounded-lg px-4 py-2">
                            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg flex items-center">
                                <i data-feather="filter" class="w-4 h-4 mr-2"></i>
                                Filtrar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sales Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6 border-b flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Últimas Vendas</h3>
                        <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg flex items-center">
                            <i data-feather="plus" class="w-4 h-4 mr-2"></i>
                            <a href="{{ route('agent.sale.create') }}">Nova Venda</a>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Veículo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($data as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">#{{ $item->id}}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <img src="/storage/{{ $item->image }}" alt="{{ $item->image }}" class="w-12 h-8 object-cover rounded">
                                            <div class="ml-4">
                                                <p class="font-medium">{{ $item->brand }} {{ $item->model }} {{ $item->madeyear }}</p>
                                                <p class="text-sm text-gray-500">{{ $item->colour }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($item->unitprice, 0) }} KZ</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ date('d-m-Y', strtotime($item->created_at)) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->status == 'Concluído')
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">{{ $item->status }}</span>
                                        @elseif($item->status == 'Pendente')
                                        <span class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">{{ $item->status }}</span>
                                        @elseif($item->status == 'Cancelado')
                                        <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <a href="{{ url("agent/sale/detail/{$item->id}") }}">
                                            <i data-feather="eye" class="w-4 h-4"></i>
                                        </button>
                                        <button class="text-blue-600 hover:text-blue-900">
                                            <a href="{{ url("agent/sale/edit/{$item->id}") }}">
                                                <i data-feather="edit" class="w-4 h-4"></i>
                                            </a>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                                <!-- More rows... -->
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Mostrando 1 a 10 de 25 resultados
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 border rounded-md">Anterior</button>
                            <button class="px-3 py-1 border rounded-md bg-indigo-600 text-white">1</button>
                            <button class="px-3 py-1 border rounded-md">2</button>
                            <button class="px-3 py-1 border rounded-md">Próximo</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>
</div>
@endsection