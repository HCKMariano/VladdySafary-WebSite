@extends('layouts.merge.agent.site')

@section('title', 'RockApp - Venda & Aluguel de locomotivas Qualificado')

@section('content')

<!-- Hero Section -->
    <section class="hero-bg text-white py-20 md:py-32">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Encontre o carro perfeito</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">Aluguel e venda de veículos com as melhores condições do mercado</p>
            
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-xl overflow-hidden form-container">
                <div class="p-4 md:p-6">
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                                <option value="">Tipo de serviço</option>
                                <option value="rent">Aluguel</option>
                                <option value="buy">Compra</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800">
                                <option value="">Marca do veículo</option>
                                <option value="toyota">Toyota</option>
                                <option value="honda">Honda</option>
                                <option value="volkswagen">Volkswagen</option>
                                <option value="ford">Ford</option>
                                <option value="chevrolet">Chevrolet</option>
                            </select>
                        </div>
                        <div class="flex-1">
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all">
                                <i class="fas fa-search mr-2"></i> Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Ad Banner -->
    <section class="ad-banner text-white py-6 my-10">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="mb-4 md:mb-0">
                    <h2 class="text-2xl md:text-3xl font-bold">OFERTA ESPECIAL!</h2>
                    <p class="text-lg">Aluguel de carros por apenas R$99/dia</p>
                </div>
                <button class="bg-white text-blue-600 hover:bg-gray-100 font-bold py-2 px-6 rounded-full transition-all">
                    Saiba mais <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Rental Section -->
    <section id="aluguel" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Carros para Aluguel</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Car 1 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden car-card transition-all">
                    <div class="h-48 bg-gray-200 relative">
                        <img src="https://images.unsplash.com/photo-1541899481282-d53bffe3c35d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Toyota Corolla" class="w-full h-full object-cover">
                        <span class="absolute top-4 right-4 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded-full">POPULAR</span>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold">Toyota Corolla</h3>
                            <span class="text-blue-600 font-bold">R$ 150/dia</span>
                        </div>
                        <p class="text-gray-600 mb-4">Sedan confortável e econômico, perfeito para viagens.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-user mr-1"></i> 5 pessoas</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-gas-pump mr-1"></i> Flex</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-car mr-1"></i> Automático</span>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-all">
                            Alugar agora
                        </button>
                    </div>
                </div>
                
                <!-- Car 2 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden car-card transition-all">
                    <div class="h-48 bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1549317661-bd32ae8e1d6e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Honda Civic" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold">Honda Civic</h3>
                            <span class="text-blue-600 font-bold">R$ 180/dia</span>
                        </div>
                        <p class="text-gray-600 mb-4">Elegante e tecnológico, com ótimo desempenho.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-user mr-1"></i> 5 pessoas</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-gas-pump mr-1"></i> Gasolina</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-car mr-1"></i> Automático</span>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-all">
                            Alugar agora
                        </button>
                    </div>
                </div>
                
                <!-- Car 3 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden car-card transition-all">
                    <div class="h-48 bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1553440569-bcc63803a83d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1025&q=80" alt="Jeep Renegade" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold">Jeep Renegade</h3>
                            <span class="text-blue-600 font-bold">R$ 220/dia</span>
                        </div>
                        <p class="text-gray-600 mb-4">SUV versátil para qualquer tipo de terreno.</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-user mr-1"></i> 5 pessoas</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-gas-pump mr-1"></i> Diesel</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-car mr-1"></i> Automático</span>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-all">
                            Alugar agora
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-10">
                <button class="px-6 py-3 border-2 border-blue-600 text-blue-600 font-bold hover:bg-blue-50 rounded-lg transition-all">
                    Ver mais opções <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Sale Section -->
    <section id="venda" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Carros à Venda</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Car 1 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden car-card transition-all">
                    <div class="h-48 bg-gray-200 relative">
                        <img src="https://images.unsplash.com/photo-1494972308805-463bc619d34e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1473&q=80" alt="Volkswagen Golf" class="w-full h-full object-cover">
                        <span class="absolute top-4 right-4 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">PROMOÇÃO</span>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold">Volkswagen Golf</h3>
                            <span class="text-blue-600 font-bold">R$ 85.900</span>
                        </div>
                        <p class="text-gray-600 mb-4">2020 • 25.000 km • Completo</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-tachometer-alt mr-1"></i> 25.000 km</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-gas-pump mr-1"></i> Flex</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-car mr-1"></i> Automático</span>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-all">
                            Comprar agora
                        </button>
                    </div>
                </div>
                
                <!-- Car 2 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden car-card transition-all">
                    <div class="h-48 bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Ford Mustang" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold">Ford Mustang</h3>
                            <span class="text-blue-600 font-bold">R$ 249.900</span>
                        </div>
                        <p class="text-gray-600 mb-4">2019 • 15.000 km • GT Premium</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-tachometer-alt mr-1"></i> 15.000 km</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-gas-pump mr-1"></i> Gasolina</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-car mr-1"></i> Automático</span>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-all">
                            Comprar agora
                        </button>
                    </div>
                </div>
                
                <!-- Car 3 -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden car-card transition-all">
                    <div class="h-48 bg-gray-200">
                        <img src="https://images.unsplash.com/photo-1550355291-bbee04a92027?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1476&q=80" alt="Chevrolet Onix" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold">Chevrolet Onix</h3>
                            <span class="text-blue-600 font-bold">R$ 62.500</span>
                        </div>
                        <p class="text-gray-600 mb-4">2021 • 30.000 km • LT Turbo</p>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-tachometer-alt mr-1"></i> 30.000 km</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-gas-pump mr-1"></i> Flex</span>
                            <span class="bg-gray-100 px-2 py-1 text-xs rounded"><i class="fas fa-car mr-1"></i> Automático</span>
                        </div>
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition-all">
                            Comprar agora
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-10">
                <button class="px-6 py-3 border-2 border-blue-600 text-blue-600 font-bold hover:bg-blue-50 rounded-lg transition-all">
                    Ver mais opções <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="sobre" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-10">
                    <h2 class="text-3xl font-bold mb-6">Por que escolher a AutoRent?</h2>
                    <p class="text-gray-600 mb-4">Somos líderes no mercado de aluguel e venda de veículos, oferecendo as melhores condições para nossos clientes.</p>
                    <p class="text-gray-600 mb-6">Com mais de 15 anos de experiência, garantimos qualidade, segurança e atendimento personalizado.</p>
                    
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-2 rounded-full mr-4">
                                <i class="fas fa-check-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Frota diversificada</h3>
                                <p class="text-gray-600">Carros para todos os gostos e necessidades</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-2 rounded-full mr-4">
                                <i class="fas fa-check-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Preços competitivos</h3>
                                <p class="text-gray-600">As melhores condições do mercado</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-2 rounded-full mr-4">
                                <i class="fas fa-check-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Atendimento 24/7</h3>
                                <p class="text-gray-600">Suporte disponível a qualquer momento</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="md:w-1/2">
                    <div class="bg-gray-200 rounded-xl overflow-hidden h-96">
                        <img src="https://images.unsplash.com/photo-1485291571150-772bcfc10da5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1528&q=80" alt="Nossa frota" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contato" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Entre em Contato</h2>
            
            <div class="flex flex-col md:flex-row gap-8">
                <div class="md:w-1/2 bg-white rounded-xl shadow-md p-8">
                    <h3 class="text-xl font-bold mb-6">Envie sua mensagem</h3>
                    <form>
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 font-medium mb-2">Nome completo</label>
                            <input type="text" id="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 font-medium mb-2">E-mail</label>
                            <input type="email" id="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-4">
                            <label for="phone" class="block text-gray-700 font-medium mb-2">Telefone</label>
                            <input type="tel" id="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="mb-4">
                            <label for="message" class="block text-gray-700 font-medium mb-2">Mensagem</label>
                            <textarea id="message" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all">
                            Enviar mensagem
                        </button>
                    </form>
                </div>
                
                <div class="md:w-1/2">
                    <div class="bg-white rounded-xl shadow-md p-8 h-full">
                        <h3 class="text-xl font-bold mb-6">Nossas informações</h3>
                        
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-map-marker-alt text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Endereço</h4>
                                    <p class="text-gray-600">Av. Paulista, 1000 - São Paulo/SP</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-phone-alt text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Telefone</h4>
                                    <p class="text-gray-600">(11) 4004-4004</p>
                                    <p class="text-gray-600">WhatsApp: (11) 94004-4004</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-envelope text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">E-mail</h4>
                                    <p class="text-gray-600">contato@autorent.com.br</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <div class="bg-blue-100 p-3 rounded-full mr-4">
                                    <i class="fas fa-clock text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Horário de atendimento</h4>
                                    <p class="text-gray-600">Segunda a sexta: 8h às 18h</p>
                                    <p class="text-gray-600">Sábado: 8h às 12h</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8">
                            <h4 class="font-bold text-gray-800 mb-4">Siga-nos nas redes sociais</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="bg-blue-600 text-white p-3 rounded-full hover:bg-blue-700 transition-all">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="bg-blue-400 text-white p-3 rounded-full hover:bg-blue-500 transition-all">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="bg-pink-600 text-white p-3 rounded-full hover:bg-pink-700 transition-all">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#" class="bg-green-600 text-white p-3 rounded-full hover:bg-green-700 transition-all">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
@endsection
