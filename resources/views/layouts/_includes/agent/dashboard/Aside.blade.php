<!-- Sidebar -->
<div class="sidebar bg-indigo-800 text-white w-20 md:w-64 fixed h-full overflow-y-auto">
    <div class="p-4 flex items-center justify-center md:justify-start">
        <i data-feather="car" class="w-8 h-8 mr-2"></i>
        <span class="hidden md:block text-xl font-bold">RockApp</span>
    </div>
    <nav class="mt-8">
        <a href="{{ route('agent.dashboard.home') }}" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="home" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Painel Principal</span>
        </a>
        <a href="{{ route('agent.sale.index') }}" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="dollar-sign" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Vendas</span>
        </a>
        <a href="{{ route('agent.rent.index') }}" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="calendar" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Aluguéis</span>
        </a>
        <a href="{{ route('agent.announce.index') }}" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="plus-circle" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Anúncios</span>
        </a>
        <a href="{{ route('agent.robbery.index') }}" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="alert-triangle" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Reportar Roubo</span>
        </a>
        <a href="#" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="users" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Usuários</span>
        </a>
        <a href="#" class="flex items-center p-4 text-white hover:bg-indigo-700">
            <i data-feather="settings" class="w-6 h-6 mr-3"></i>
            <span class="hidden md:block">Configurações</span>
        </a>
    </nav>
</div>