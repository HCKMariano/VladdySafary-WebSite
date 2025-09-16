@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Anúncios')

@section('content')

<div class="flex h-screen overflow-hidden">

    <!-- Main Content -->
        <div class="flex-1 ml-20 md:ml-64 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Anúncios</h1>
                <div class="flex items-center space-x-4">
                    <!-- User profile same as index.html -->
                </div>
            </header>

            <!-- Ads Content -->
            <main class="p-6">
                <!-- Create New Ad -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Criar Novo Anúncio</h3>
                        <button class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-lg flex items-center">
                            <i data-feather="plus" class="w-4 h-4 mr-2"></i>
                            Novo Anúncio
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 mb-2">Tipo de Anúncio</label>
                            <select class="w-full border rounded-lg px-4 py-2">
                                <option>Venda</option>
                                <option>Aluguel</option>
                                <option>Promoção</option>
                                <option>Evento</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Título</label>
                            <input type="text" class="w-full border rounded-lg px-4 py-2" placeholder="Ex: Promoção de Verão">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 mb-2">Descrição</label>
                            <textarea class="w-full border rounded-lg px-4 py-2 h-32" placeholder="Descreva seu anúncio..."></textarea>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Imagem</label>
                            <div class="border-2 border-dashed rounded-lg p-4 text-center">
                                <i data-feather="upload" class="w-8 h-8 mx-auto text-gray-400"></i>
                                <p class="mt-2 text-sm text-gray-500">Arraste e solte ou clique para selecionar</p>
                                <input type="file" class="hidden">
                            </div>
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Configurações</label>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <input type="checkbox" id="featured" class="mr-2">
                                    <label for="featured">Destaque</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="active" class="mr-2" checked>
                                    <label for="active">Ativo</label>
                                </div>
                                <div>
                                    <label class="block text-gray-700 mb-1">Data de Expiração</label>
                                    <input type="date" class="w-full border rounded-lg px-4 py-2">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-end">
                        <button class="bg-gray-200 hover:bg-gray-300 text-gray-800 py-2 px-4 rounded-lg mr-2">
                            Cancelar
                        </button>
                        <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">
                            Publicar Anúncio
                        </button>
                    </div>
                </div>

                <!-- Active Ads -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold">Anúncios Ativos</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                        <div class="border rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                            <img src="http://static.photos/automotive/640x360/1" alt="Ad" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <h4 class="font-semibold">Promoção de Verão</h4>
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Ativo</span>
                                </div>
                                <p class="text-sm text-gray-600 mt-2">Desconto especial em todos os veículos até o final do mês.</p>
                                <div class="mt-4 flex justify-between items-center">
                                    <span class="text-xs text-gray-500">Expira em: 30/06/2023</span>
                                    <div class="flex space-x-2">
                                        <button class="text-blue-600 hover:text-blue-800">
                                            <i data-feather="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-800">
                                            <i data-feather="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- More ad cards... -->
                    </div>
                </div>
            </main>
        </div>
</div>
@endsection