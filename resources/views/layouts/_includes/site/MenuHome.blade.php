<!-- Header/Navbar -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <i class="fas fa-car text-blue-600 text-3xl mr-2"></i>
                    <h1 class="text-2xl font-bold text-blue-600">Rock<span class="text-blue-800">App</span></h1>
                </div>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="#" class="text-gray-800 hover:text-blue-600 font-medium">Início</a>
                    <a href="#aluguel" class="text-gray-800 hover:text-blue-600 font-medium">Aluguel</a>
                    <a href="#venda" class="text-gray-800 hover:text-blue-600 font-medium">Venda</a>
                    <a href="#sobre" class="text-gray-800 hover:text-blue-600 font-medium">Sobre Nós</a>
                    <a href="#contato" class="text-gray-800 hover:text-blue-600 font-medium">Contato</a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    Olá,<label class="px-2 py-2 text-blue-600 font-medium rounded-lg transition-all">{{ Auth::user()->name }}</label>
                    <button class="px-4 py-2 text-blue-600 font-medium hover:bg-blue-50 rounded-lg transition-all">
                        <a href="{{ route('agent.dashboard.home') }}">Painel Principal</a>
                    </button>
                    <button href="#" class="px-4 py-2 bg-blue-600 text-white font-medium hover:bg-blue-700 rounded-lg transition-all" id="new-partner">
                        Torna-te Membro
                    </button>
                    <button class="px-4 py-2 bg-red-600 text-white font-medium hover:bg-white-700 rounded-lg transition-all" id="new-partner">
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                        document.getElementById('logout-form').submit();">
                            <i class="bx bx-power-off me-2 text-danger"></i>
                            <span class="align-middle text-danger">Sair</span>
                        </a>
                        <form id="logout-form" action="{{ route('agent.account.logout') }}" method="POST" class="d-none">
                        @csrf
                        </form>
                    </button>
                    <button href="#" class="md:hidden text-gray-800" id="mobile-menu-button">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div class="md:hidden hidden mt-4 pb-2" id="mobile-menu">
                <a href="#" class="block py-2 text-gray-800 hover:text-blue-600">Início</a>
                <a href="#aluguel" class="block py-2 text-gray-800 hover:text-blue-600">Aluguel</a>
                <a href="#venda" class="block py-2 text-gray-800 hover:text-blue-600">Venda</a>
                <a href="#sobre" class="block py-2 text-gray-800 hover:text-blue-600">Sobre Nós</a>
                <a href="#contato" class="block py-2 text-gray-800 hover:text-blue-600">Contato</a>
            </div>
        </div>
    </header>
