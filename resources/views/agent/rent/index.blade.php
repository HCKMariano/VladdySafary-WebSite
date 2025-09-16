@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Aluguéis')

@section('content')

<div class="flex h-screen overflow-hidden">
    <!-- Main Content -->
    <div class="flex-1 ml-20 md:ml-64 overflow-auto">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Aluguéis</h1>
            <div class="flex items-center space-x-4">
                <!-- User profile same as index.html -->
            </div>
        </header>
        <!-- Rentals Content -->
        <main class="p-6">
            <!-- Rental Status Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500">Ativos</p>
                            <h3 class="text-2xl font-bold">18</h3>
                        </div>
                        <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                            <i data-feather="clock" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500">Finalizados</p>
                            <h3 class="text-2xl font-bold">42</h3>
                        </div>
                        <div class="p-2 rounded-full bg-green-100 text-green-600">
                            <i data-feather="check-circle" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500">Atrasados</p>
                            <h3 class="text-2xl font-bold">3</h3>
                        </div>
                        <div class="p-2 rounded-full bg-red-100 text-red-600">
                            <i data-feather="alert-circle" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500">Receita Total</p>
                            <h3 class="text-2xl font-bold">R$ 85,200</h3>
                        </div>
                        <div class="p-2 rounded-full bg-purple-100 text-purple-600">
                            <i data-feather="dollar-sign" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Rental List -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Aluguéis Ativos</h3>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg flex items-center">
                        <i data-feather="plus" class="w-4 h-4 mr-2"></i>
                        Novo Aluguel
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Veículo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Período</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="http://static.photos/people/200x200/6" alt="User" class="w-8 h-8 rounded-full">
                                        <div class="ml-4">
                                            <p class="font-medium">Roberto Almeida</p>
                                            <p class="text-sm text-gray-500">(11) 98765-4321</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="http://static.photos/automotive/200x200/2" alt="Car" class="w-12 h-8 object-cover rounded">
                                        <div class="ml-4">
                                            <p class="font-medium">Toyota Corolla 2022</p>
                                            <p class="text-sm text-gray-500">Branco</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <p>15/06 - 15/07</p>
                                    <p class="text-sm text-gray-500">30 dias</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">R$ 4,500</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Em andamento</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                        <i data-feather="eye" class="w-4 h-4"></i>
                                    </button>
                                    <button class="text-blue-600 hover:text-blue-900">
                                        <i data-feather="edit" class="w-4 h-4"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- More rows... -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection