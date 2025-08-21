<!-- Header/Navigation -->
<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center">
                 <a href="{{ route('site.home') }}"><img class="favicon mr-2" src="/site/img/01.jpeg"></a>
                 <a href="{{ route('site.home') }}"><span class="text-xl font-bold text-blue-600">Vladdy Safary</span></a>
            </div>            
            <nav class="hidden md:flex space-x-8">
                <a href="{{ route('site.home') }}" class="nav-link text-blue-700 hover:text-blue-600"><i class="fas fa-home-alt"></a></i>
                <a href="#aboutus" class="nav-link text-gray-700 hover:text-blue-600">Sobre Nós</a>
                <a href="#services" class="nav-link text-gray-700 hover:text-blue-600">Portfólio</a>

                <button id="dropdownDefaultButton" data-dropdown-toggle="dropdown" class="nav-link text-gray-700 hover:text-blue-600" type="button">Serviços <svg class="w-2.5 h-2.5 ms-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                </svg>
                </button>
                <!-- Dropdown menu -->
                <div id="dropdown" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow-sm w-44 dark:bg-gray-700">
                    <ul class="py-2 text-sm text-gray-700 dark:text-gray-200" aria-labelledby="dropdownDefaultButton">
                    <li>
                        <a href="#hireservices" class="block px-4 py-2 hover:bg-white-100 dark:hover:bg-gray-600 dark:hover:text-white">Transporte de Apoio</a>
                    </li>
                    <li>
                        <a href="#prices" class="block px-4 py-2 hover:bg-white-100 dark:hover:bg-gray-600 dark:hover:text-white">Nossos Preços</a>
                    </li>
                    </ul>
                </div>
                
                <a href="#destinations" class="nav-link text-gray-700 hover:text-blue-600">Destinos</a>
                <a href="#galleries" class="nav-link text-gray-700 hover:text-blue-600">Galeria</a>
                <a href="#contacts" class="nav-link text-gray-700 hover:text-blue-600">Contactos</a>
                <a href="#partners" class="nav-link text-gray-700 hover:text-blue-600">Parceiros</a>                
            </nav>
            <button class="md:hidden text-gray-700" id="mobile-menu-button">
                <i class="fas fa-bars text-2xl"></i>
            </button>
    </div>

    <div class="md:hidden hidden mt-4" id="mobile-menu">
        <div class="flex flex-col space-y-3">
            <a href="#aboutus" class="text-gray-700 hover:text-blue-600">Sobre Nós</a>
            <a href="#services" class="text-gray-700 hover:text-blue-600">Portfólio</a>                           
            <a href="#hireservices" class="text-gray-700 hover:text-blue-600">Transporte de Apoio</a>
            <a href="#prices" class="text-gray-700 hover:text-blue-600">Nossos Preços</a>
            <a href="#destinations" class="text-gray-700 hover:text-blue-600">Destinos</a>
            <a href="#galleries" class="text-gray-700 hover:text-blue-600">Galeria</a>
            <a href="#contacts" class="text-gray-700 hover:text-blue-600">Contactos</a>
            <a href="#partners" class="text-gray-700 hover:text-blue-600">Parceiros</a>
        </div>
    </div>

</header>
