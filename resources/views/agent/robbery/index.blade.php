@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Anúncios')

@section('content')

<div class="flex h-screen overflow-hidden">

    <!-- Main Content -->
        <div class="flex-1 ml-20 md:ml-64 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Reportar Roubo</h1>
                <div class="flex items-center space-x-4">
                    <!-- User profile same as index.html -->
                </div>
            </header>

            <!-- Theft Report Content -->
            <main class="p-6">
                <!-- Report Form -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-lg font-semibold mb-4">Formulário de Ocorrência</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Placa do Veículo</label>
                            <input type="text" class="w-full border rounded-lg px-4 py-2" placeholder="ABC1D23">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Modelo do Veículo</label>
                            <input type="text" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: Honda Civic 2020">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Cor</label>
                            <input type="text" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: Prata">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Data do Roubo</label>
                            <input type="date" class="w-full border rounded-lg px-4 py-2">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 mb-2">Local do Roubo</label>
                            <input type="text" class="w-full border rounded-lg px-4 py-2" placeholder="Endereço ou ponto de referência">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 mb-2">Detalhes do Ocorrido</label>
                            <textarea class="w-full border rounded-lg px-4 py-2 h-32" placeholder="Descreva como ocorreu o roubo..."></textarea>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Fotos (Opcional)</label>
                            <div class="border-2 border-dashed rounded-lg p-4 text-center">
                                <i data-feather="image" class="w-8 h-8 mx-auto text-gray-400"></i>
                                <p class="mt-2 text-sm text-gray-500">Adicione fotos do veículo ou local</p>
                                <input type="file" class="hidden" multiple>
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Informações do Proprietário</label>
                            <input type="text" class="w-full border rounded-lg px-4 py-2 mb-2" placeholder="Nome completo">
                            <input type="text" class="w-full border rounded-lg px-4 py-2" placeholder="Telefone para contato">
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg flex items-center">
                            <i data-feather="alert-triangle" class="w-4 h-4 mr-2"></i>
                            Reportar Roubo
                        </button>
                    </div>
                </div>

                <!-- Recent Reports -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Ocorrências Recentes</h3>
                    </div>
                    <div class="divide-y">
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-medium">Honda Civic 2020 - Prata</p>
                                    <p class="text-sm text-gray-500">Placa: ABC1D23</p>
                                    <p class="text-sm text-gray-500 mt-1">Reportado em: 10/06/2023</p>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Não resolvido</span>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-600">
                                <i data-feather="map-pin" class="w-4 h-4 mr-1"></i>
                                <span>Av. Paulista, 1000 - São Paulo/SP</span>
                            </div>
                            <div class="mt-3 flex justify-end space-x-2">
                                <button class="text-blue-600 hover:text-blue-800 flex items-center text-sm">
                                    <i data-feather="eye" class="w-4 h-4 mr-1"></i>
                                    Detalhes
                                </button>
                                <button class="text-green-600 hover:text-green-800 flex items-center text-sm">
                                    <i data-feather="check" class="w-4 h-4 mr-1"></i>
                                    Resolver
                                </button>
                            </div>
                        </div>
                        <!-- More reports... -->
                    </div>
                </div>
            </main>
        </div>
</div>
@endsection