@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Anúncios')

@section('content')

<div class="flex h-screen overflow-hidden">
<!-- Main Content -->
        <div class="flex-1 ml-20 md:ml-64 overflow-auto">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Usuários</h1>
                <div class="flex items-center space-x-4">
                    <!-- User profile same as index.html -->
                </div>
            </header>

            <!-- Users Content -->
            <main class="p-6">
                <!-- User Filters -->
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                        <div class="mb-4 md:mb-0">
                            <h3 class="text-lg font-semibold">Filtrar Usuários</h3>
                        </div>
                        <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-4">
                            <select class="border rounded-lg px-4 py-2">
                                <option>Todos os Tipos</option>
                                <option>Administrador</option>
                                <option>Vendedor</option>
                                <option>Cliente</option>
                            </select>
                            <input type="text" class="border rounded-lg px-4 py-2" placeholder="Pesquisar...">
                            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg flex items-center">
                                <i data-feather="filter" class="w-4 h-4 mr-2"></i>
                                Filtrar
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Users List -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6 border-b flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Todos os Usuários</h3>
                        <button class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg flex items-center">
                            <i data-feather="user-plus" class="w-4 h-4 mr-2"></i>
                            Adicionar Usuário
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuário</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cadastro</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <img src="http://static.photos/people/200x200/7" alt="User" class="w-10 h-10 rounded-full">
                                            <div class="ml-4">
                                                <p class="font-medium">Ana Carolina</p>
                                                <p class="text-sm text-gray-500">(11) 98765-4321</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">ana@email.com</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Administrador</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">15/01/2023</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Ativo</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                            <i data-feather="eye" class="w-4 h-4"></i>
                                        </button>
                                        <button class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i data-feather="edit" class="w-4 h-4"></i>
                                        </button>
                                        <button class="text-red-600 hover:text-red-900">
                                            <i data-feather="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </td>
                                </tr>
                                <!-- More rows... -->
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Mostrando 1 a 10 de 48 usuários
                        </div>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 border rounded-md">Anterior</button>
                            <button class="px-3 py-1 border rounded-md bg-indigo-600 text-white">1</button>
                            <button class="px-3 py-1 border rounded-md">2</button>
                            <button class="px-3 py-1 border rounded-md">Próximo</button>
                        </div>
                    </div>
                </div>

                <!-- User Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">Distribuição de Usuários</h3>
                        <div class="h-64">
                            <canvas id="userDistributionChart"></canvas>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">Atividade Recente</h3>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="p-2 rounded-full bg-blue-100 text-blue-600 mr-3">
                                    <i data-feather="log-in" class="w-4 h-4"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Carlos Oliveira</p>
                                    <p class="text-sm text-gray-500">Acessou o sistema</p>
                                    <p class="text-xs text-gray-400">10 minutos atrás</p>
                                </div>
                            </div>
                            <!-- More activity items... -->
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">Novos Cadastros</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <img src="http://static.photos/people/200x200/8" alt="User" class="w-8 h-8 rounded-full">
                                <div class="ml-3">
                                    <p class="font-medium">Fernanda Lima</p>
                                    <p class="text-sm text-gray-500">Cliente</p>
                                </div>
                                <span class="ml-auto text-xs text-gray-400">Hoje</span>
                            </div>
                            <!-- More new users... -->
                        </div>
                    </div>
                </div>
            </main>
        </div>
</div>
@endsection