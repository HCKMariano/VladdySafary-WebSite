@extends('layouts.merge.agent.dashboard')

@section('title', 'RockApp - Painel de Principal')

@section('content')

<!-- Main Content -->
<div class="flex-1 ml-20 md:ml-64 overflow-auto">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm p-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i data-feather="bell" class="w-6 h-6 text-gray-600"></i>
                    <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                </div>
                <div class="flex items-center">
                    <img src="http://static.photos/people/200x200/1" alt="User" class="w-8 h-8 rounded-full">
                    <span class="ml-2 hidden md:block">Admin</span>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="dashboard-card bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i data-feather="dollar-sign" class="w-6 h-6"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-gray-500">Vendas Hoje</p>
                            <h3 class="text-2xl font-bold">R$ 24,500</h3>
                        </div>
                    </div>
                </div>
            <div class="dashboard-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i data-feather="calendar" class="w-6 h-6"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500">Aluguéis Ativos</p>
                        <h3 class="text-2xl font-bold">18</h3>
                    </div>
                </div>
            </div>
            <div class="dashboard-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i data-feather="alert-triangle" class="w-6 h-6"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500">Roubos Reportados</p>
                        <h3 class="text-2xl font-bold">3</h3>
                    </div>
                </div>
            </div>
            <div class="dashboard-card bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i data-feather="users" class="w-6 h-6"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500">Novos Usuários</p>
                        <h3 class="text-2xl font-bold">12</h3>
                    </div>
                </div>
            </div>
         </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Vendas Mensais</h3>
                <canvas id="salesChart" height="250"></canvas>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Tipos de Veículos</h3>
                <canvas id="vehicleTypeChart" height="250"></canvas>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold">Atividade Recente</h3>
            </div>
            <div class="divide-y">
                <div class="p-4 flex items-center hover:bg-gray-50">
                    <img src="http://static.photos/people/200x200/2" alt="User" class="w-10 h-10 rounded-full">
                    <div class="ml-4">
                        <p class="font-medium">João Silva</p>
                        <p class="text-sm text-gray-500">Comprou um Audi A4 2020</p>
                        <p class="text-xs text-gray-400">2 horas atrás</p>
                    </div>
                </div>
                <div class="p-4 flex items-center hover:bg-gray-50">
                    <img src="http://static.photos/people/200x200/3" alt="User" class="w-10 h-10 rounded-full">
                    <div class="ml-4">
                        <p class="font-medium">Maria Souza</p>
                        <p class="text-sm text-gray-500">Alugou um Honda Civic por 30 dias</p>
                        <p class="text-xs text-gray-400">5 horas atrás</p>
                    </div>
                </div>
                <div class="p-4 flex items-center hover:bg-gray-50">
                    <img src="http://static.photos/people/200x200/4" alt="User" class="w-10 h-10 rounded-full">
                    <div class="ml-4">
                        <p class="font-medium">Carlos Oliveira</p>
                        <p class="text-sm text-gray-500">Reportou roubo de Ford Fiesta</p>
                        <p class="text-xs text-gray-400">Ontem</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white py-3 px-4 rounded-lg flex items-center justify-center">
                <i data-feather="plus" class="w-5 h-5 mr-2"></i>
                <span>Nova Venda</span>
            </button>
            <button class="bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg flex items-center justify-center">
                <i data-feather="calendar" class="w-5 h-5 mr-2"></i>
                <span>Novo Aluguel</span>
            </button>
            <button class="bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg flex items-center justify-center">
                <i data-feather="alert-triangle" class="w-5 h-5 mr-2"></i>
                <span>Reportar Roubo</span>
            </button>
            <button class="bg-yellow-500 hover:bg-yellow-600 text-white py-3 px-4 rounded-lg flex items-center justify-center">
                <i data-feather="user-plus" class="w-5 h-5 mr-2"></i>
                <span>Adicionar Usuário</span>
            </button>
        </div>
    </main>
</div>
@endsection