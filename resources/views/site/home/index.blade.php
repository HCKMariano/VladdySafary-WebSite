@extends('layouts.merge.site')

@section('title', 'Vladdy Safary - Agência de Turismo, Transporte de Gestão de Acomodação')

@section('content')

<!-- Hero Section -->
    <section class="hero-bg text-white py-24 md:py-32">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Descubra o Mundo Conosco</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">Serviços turísticos completos para uma experiência inesquecível</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#services" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                    Nossos Serviços
                </a>
                <a href="#contacts" class="bg-transparent hover:bg-white hover:text-blue-600 text-white font-bold py-3 px-6 border-2 border-white rounded-lg transition duration-300">
                    Contacte-nos
                </a>
            </div>
        </div>
    </section>

    <!-- Sobre Nós Section -->
    <section id="aboutus" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Sobre Nós</h2>
            
            <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h3 class="text-2xl font-semibold mb-4 text-blue-600">Nossa História</h3>
                    <p class="text-gray-600 mb-4">Fundada em 2010, a Vlady Safary nasceu da paixão por viagens e do desejo de proporcionar experiências turísticas excepcionais. Começamos como uma pequena equipe de guias locais e hoje somos uma referência no setor de turismo.</p>
                    <p class="text-gray-600">Ao longo dos anos, expandimos nossos serviços para atender todas as necessidades dos viajantes, desde transporte e hospedagem até soluções tecnológicas personalizadas.</p>
                </div>
                <div class="rounded-lg overflow-hidden shadow-lg">
                    <img src="{{ asset('/site/img/01.jpeg') }}" alt="Vlady Safary" class="w-full h-96">
                </div>
            </div>

            <!-- Missão, Visão, Valores -->
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-blue-50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-bullseye text-blue-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-blue-600">Missão</h3>
                    </div>
                    <p class="text-gray-700">Proporcionar experiências turísticas memoráveis através de serviços integrados de alta qualidade, promovendo o desenvolvimento sustentável e a valorização dos destinos que operamos.</p>
                </div>
                
                <div class="bg-green-50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-eye text-green-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-green-600">Visão</h3>
                    </div>
                    <p class="text-gray-700">Ser reconhecida como a principal referência em serviços turísticos integrados na região até 2030, destacando-nos pela excelência, inovação e compromisso com a satisfação dos nossos clientes.</p>
                </div>
                
                <div class="bg-purple-50 p-6 rounded-lg">
                    <div class="flex items-center mb-4">
                        <div class="bg-purple-100 p-3 rounded-full mr-4">
                            <i class="fas fa-heart text-purple-600 text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-purple-600">Valores</h3>
                    </div>
                    <ul class="text-gray-700 list-disc pl-5">
                        <li>Integridade e transparência</li>
                        <li>Excelência no atendimento</li>
                        <li>Sustentabilidade ambiental</li>
                        <li>Inovação constante</li>
                        <li>Valorização da cultura local</li>
                    </ul>
                </div>
            </div>

            <!-- Objectivos -->
            <div class="mt-16 bg-gray-50 p-8 rounded-lg">
                <h3 class="text-2xl font-semibold mb-6 text-center text-gray-800">Nossos Objectivos</h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="flex items-start">
                        <div class="bg-yellow-100 p-2 rounded-full mr-4 mt-1">
                            <i class="fas fa-check text-yellow-600"></i>
                        </div>
                        <p class="text-gray-700">Expandir nossa rede de destinos turísticos em 30% nos próximos 3 anos</p>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-yellow-100 p-2 rounded-full mr-4 mt-1">
                            <i class="fas fa-check text-yellow-600"></i>
                        </div>
                        <p class="text-gray-700">Implementar tecnologias sustentáveis em todos os nossos serviços até 2025</p>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-yellow-100 p-2 rounded-full mr-4 mt-1">
                            <i class="fas fa-check text-yellow-600"></i>
                        </div>
                        <p class="text-gray-700">Atingir 95% de satisfação dos clientes em nossas métricas de qualidade</p>
                    </div>
                    <div class="flex items-start">
                        <div class="bg-yellow-100 p-2 rounded-full mr-4 mt-1">
                            <i class="fas fa-check text-yellow-600"></i>
                        </div>
                        <p class="text-gray-700">Formar parcerias estratégicas com pelo menos 20 comunidades locais</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sumário Executivo -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Sumário Executivo</h2>
            
            <div class="bg-white p-8 rounded-lg shadow-md">
                <div class="grid md:grid-cols-2 gap-8 items-center mb-8">
                    <div>
                        <h3 class="text-2xl font-semibold mb-4 text-blue-600">Nossa Abordagem</h3>
                        <p class="text-gray-600 mb-4">A Vlady Safary opera com um modelo de negócio integrado que combina serviços tradicionais de turismo com soluções tecnológicas inovadoras. Nossa estrutura permite oferecer pacotes completos ou serviços à la carte, adaptando-nos às necessidades específicas de cada cliente.</p>
                        <p class="text-gray-600">Com uma equipe multidisciplinar de mais de 150 profissionais, cobrimos todas as etapas da experiência turística, desde o planejamento até a execução e pós-viagem.</p>
                    </div>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <h4 class="text-lg font-semibold mb-3 text-blue-600">Destaques</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span class="text-gray-700">+12 anos de experiência no mercado</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span class="text-gray-700">Presentes em 8 países</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span class="text-gray-700">+50.000 clientes satisfeitos</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span class="text-gray-700">Certificação ISO 9001 em gestão de qualidade</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h3 class="text-xl font-semibold mb-4 text-gray-800">Recursos Humanos</h3>
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-blue-600 mb-2">45</div>
                            <div class="text-gray-600">Guias Certificados</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-green-600 mb-2">28</div>
                            <div class="text-gray-600">Especialistas em TI</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-purple-600 mb-2">32</div>
                            <div class="text-gray-600">Profissionais de Logística</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-yellow-600 mb-2">15</div>
                            <div class="text-gray-600">Consultores de Viagens</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfólio de Serviços -->
    <section id="services" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Portfólio</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Transportes e Acomodação -->
                <div class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 transition duration-300">
                    <div class="h-48 bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-bus text-blue-500 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-blue-600">Transportes Turísticos e Acomodação</h3>
                        <p class="text-gray-600 mb-4">Frota moderna de veículos e parcerias com os melhores hotéis e pousadas para garantir conforto e segurança em todos os deslocamentos.</p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Transferes privados e compartilhados</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Aluguel de veículos com motorista</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Reservas em hotéis de várias categorias</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Condutor Guia -->
                <div class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 transition duration-300">
                    <div class="h-48 bg-green-100 flex items-center justify-center">
                        <i class="fas fa-user-tie text-green-500 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-green-600">Condutor Guia</h3>
                        <p class="text-gray-600 mb-4">Profissionais qualificados que combinam habilidades de condução com conhecimento turístico para tornar cada trajeto uma experiência enriquecedora.</p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Fluentes em múltiplos idiomas</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Conhecimento profundo da região</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Treinados em primeiros socorros</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Tradutor Guia -->
                <div class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 transition duration-300">
                    <div class="h-48 bg-purple-100 flex items-center justify-center">
                        <i class="fas fa-language text-purple-500 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-purple-600">Tradutor Guia</h3>
                        <p class="text-gray-600 mb-4">Especialistas em comunicação intercultural que facilitam a interação entre visitantes e comunidades locais, garantindo experiências autênticas.</p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Tradução simultânea e consecutiva</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Mediação cultural</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Interpretação em eventos e reuniões</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Sentinelas Locais -->
                <div class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 transition duration-300">
                    <div class="h-48 bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-shield-alt text-yellow-500 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-yellow-600">Sentinelas Locais</h3>
                        <p class="text-gray-600 mb-4">Profissionais locais que garantem a segurança e o bem-estar dos turistas, além de monitorar e preservar o meio ambiente nas áreas visitadas.</p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Vigilância 24/7 em áreas turísticas</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Monitoramento ambiental</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Assistência em emergências</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Supervisores de Zonas -->
                <div class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 transition duration-300">
                    <div class="h-48 bg-red-100 flex items-center justify-center">
                        <i class="fas fa-map-marked-alt text-red-500 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-red-600">Supervisores de Zonas</h3>
                        <p class="text-gray-600 mb-4">Coordenadores experientes que garantem a qualidade e a organização dos serviços em cada destino, atuando como ponto focal para resolver qualquer questão.</p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Gestão operacional local</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Resolução de problemas</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Controle de qualidade dos serviços</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Manutenção -->
                <div class="service-card bg-white rounded-lg overflow-hidden shadow-md border border-gray-100 transition duration-300">
                    <div class="h-48 bg-indigo-100 flex items-center justify-center">
                        <i class="fas fa-tools text-indigo-500 text-6xl"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-indigo-600">Serviços de Manutenção</h3>
                        <p class="text-gray-600 mb-4">Equipe técnica especializada na manutenção preventiva e corretiva de equipamentos e infraestruturas turísticas, garantindo segurança e funcionalidade.</p>
                        <ul class="text-gray-700 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Manutenção de veículos e equipamentos</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Reparos em infraestrutura turística</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                <span>Inspeções periódicas</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- Services -->
        <section id="hireservices" class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">Serviços de Aluguel</h2>           
                <h3 class="text-2xl font-bold text-center mb-4 text-gray-800">Prestamos os seguintes os seguintes serviços de transporte de apoio:</h3>           
            <div class="overflow-x-auto">
                @isset($servicesHire)
                <table class="min-w-full bg-white min-w-full price-table overflow-hidden shadow-md">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-4 px-6 text-left">Descrição</th>
                        </tr>
                    </thead>
                    @foreach ($servicesHire as $item)
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="py-4 px-6">{{ $item->description }}</td>
                        </tr>
                    </tbody>
                    @endforeach
                </table>
                @endisset
            </div>
            </div>
        </section>

    <!-- Price Section -->
     <section id="prices" class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">Nossos Preços</h2>     
                <h2 class="text-xl font-bold text-center mb-4 text-gray-800">Pacote Grupo de Até 6 Pessoas</h2>     
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white min-w-full price-table overflow-hidden shadow-md">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="py-4 px-6 text-left">Destino</th>
                            <th class="py-4 px-6 text-left">Duração</th>
                            <th class="py-4 px-6 text-left">Inclui</th>
                            <th class="py-4 px-6 text-left">Preço Unitário</th>

                        </tr>
                    </thead>
                    @foreach ($services as $item)
                    <tbody class="divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="py-4 px-6">{{ $item->title }}</td>
                            <td class="py-4 px-6">{{ $item->duration }}</td>
                            <td class="py-4 px-6">{{ $item->description }}</td>
                            <td class="py-4 px-6">{{ $item->price }}</td>
                        </tr>
                    </tbody>
                    @endforeach
                </table>
                <p class="text-center text-gray-600 mb-4">Sem nenhum resultado encontrado</p>         
            </div>
                @if(!$services->isEmpty())
                <div class="mt-8 text-center">
                    <p class="text-gray-600 mb-4">*Preços sujeitos a alteração conforme temporada e disponibilidade</p>
                    <div class="text-gray-600 mt-12">
                        <a href="#"class="inline-flex items-center bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition duration-300">
                            Ver Planos de viagens
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </section>

    <!-- Galeria -->
    <section id="galleries" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">Galeria de Imagens e Vídeos</h2>
            <p class="text-xl text-center mb-16 text-gray-600 max-w-2xl mx-auto">Momentos capturados dos nossos serviços e destino</p>
            
            <!-- Grid de Imagens -->
             @if(!$imageGallery->isEmpty())
             @isset($imageGallery)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($imageGallery as $item)
                <div class="gallery-item rounded-lg overflow-hidden shadow-md transation duraction-300">
                    <img src="{{ url("/storage/$item->image") }}" alt="{{ $item->name }}" class="w-full h-48 object-cover">
                    <div class="p-3 bg-white">
                        <p class="text-sm text-gray-600">{{ $item->name }}</p>
                    </div>
                </div>                
                @endforeach
            </div>            
            <!-- Botão Ver Mais -->
             //@if(!$imageGallery->isEmpty())
            <div class="text-center mt-8">
                <button class="bg-white hover:bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg border border-gray-300 transition duration-300 inline-flex items-center">
                    <i class="fas fa-images mr-2"></i><a href="{{ route('site.image') }}">Ver Mais</a>
                </button>
            </div>
            @endif
            @endisset
            @endif

            <!-- Grid de Section -->
           @isset($videoGallery)
           <div class="mt-16">
             <h3 class="text-2xl font-semihold mb-8 text-center text-gray-800">Nossos Vídeos</h3>
             <div class="grid md:grid-cols-2 gap-8">
                @foreach ($videoGallery as $item)
                <div class="bg-black aspect-w-16 aspect-h-9">
                    <iframe class="w-full h-96" src="{{ $item->link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media, gyroscope; picture-in-picture" allowfullscreen></iframe>
                    <div class="p-3 bg-white">
                        <p class="text-sm text-gray-600">{{ $item->title }}</p>
                    </div>
                </div>                
                @endforeach
            </div>
           </div>
             <!-- Botão Ver Mais -->
            @if(!$imageGallery->isEmpty())
            <div class="text-center mt-8">
                <button class="bg-white hover:bg-gray-200 text-gray-800 font-bold py-2 px-6 rounded-lg border border-gray-300 transition duration-300 inline-flex items-center">
                    <i class="fas fa-video mr-2"></i><a href="{{ route('site.video') }}">Ver Mais</a>
                </button>
            </div>
            @endif
            @endisset   
        </div>
    </section>

    <!-- Destinations Section -->
    <section id="destinations" class="py-16 bg-white">        
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Nossos Destinos Mais Solicitados</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Destination 1 -->
                @foreach($destinyGallery as $item)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-transform duration-300 hover:scale-105">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ url("/storage/$item->path") }}" 
                             alt="{{ $item->title }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $item->title }}</h3>
                        <p class="text-gray-600 mb-4">{!! html_entity_decode($item->body) !!}</p>
                        <div class="flex justify-between items-center">
                            @if(!$destinyGallery->isEmpty())
                            <span class="text-emerald-500 font-bold">A partir de {{ $item->price }}</span>
                            <a href="{{ url("/destiny/show/{$item->id}") }}" class="text-emerald-500 hover:text-emerald-600 font-medium">Ver pacotes</a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach               
            </div>
        </div>
    </section>

     <!-- Contactos -->
    <section id="contacts" class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Contactos</h2>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Pessoas -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-4 text-blue-600 border-b pb-2">Pessoas</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-medium text-gray-800">Atendimento ao Cliente</h4>
                            <p class="text-gray-600">{{ $contact->person_name }}</p>
                            <p class="text-blue-500"><i class="fas fa-phone-alt mr-2"></i> {{ $contact->person_number }}</p>
                            <p class="text-blue-500"><i class="fas fa-envelope mr-2"></i> {{ $contact->person_email }}</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Reservas</h4>
                            <p class="text-gray-600">{{ $contact->bookup_number }}</p>
                            <p class="text-blue-500"><i class="fas fa-phone-alt mr-2"></i> {{ $contact->bookup_number }}</p>
                            <p class="text-blue-500"><i class="fas fa-envelope mr-2"></i> {{ $contact->bookup_email }}</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Emergências 24h</h4>
                            <p class="text-blue-500"><i class="fas fa-phone-alt mr-2"></i> {{ $contact->emergency_number }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Empresas/Parceiros -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-semibold mb-4 text-green-600 border-b pb-2">Empresas/Parceiros</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-medium text-gray-800">Parcerias Comerciais</h4>
                            <p class="text-gray-600">{{ $contact->partner_name }}</p>
                            <p class="text-green-500"><i class="fas fa-phone-alt mr-2"></i> {{ $contact->partner_number }}</p>
                            <p class="text-green-500"><i class="fas fa-envelope mr-2"></i> {{ $contact->partner_email }}</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">Fornecedores</h4>
                            <p class="text-gray-600">{{ $contact->supplier_name }}</p>
                            <p class="text-green-500"><i class="fas fa-phone-alt mr-2"></i> {{ $contact->supplier_number }}</p>
                            <p class="text-green-500"><i class="fas fa-envelope mr-2"></i> {{ $contact->supplier_email }}</p>
                        </div>
                        <div>
                            <h4 class="font-medium text-gray-800">RH e Recrutamento</h4>
                            <p class="text-green-500"><i class="fas fa-envelope mr-2"></i> {{ $contact->human_resourcer_phone_number }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Formulário de Contacto -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    @include('errors.form')
                    <h3 class="text-xl font-semibold mb-4 text-purple-600 border-b pb-2">Envie-nos uma Mensagem</h3>
                    <form class="space-y-4" action="{{ route('site.message.store') }}" method="POST">
                        @csrf
                        <div>
                            <label for="nome" class="block text-gray-700 mb-1">Nome</label>
                            <input type="text" name="name" id="nome" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label for="email" class="block text-gray-700 mb-1">Email</label>
                            <input type="email"  name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <div>
                            <label for="assunto" class="block text-gray-700 mb-1">Assunto</label>
                            <select name="subject" id="assunto" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">Selecione...</option>
                                <option value="reserva">Reserva/Pacotes</option>
                                <option value="parceria">Parceria Comercial</option>
                                <option value="suporte">Suporte Técnico</option>
                                <option value="outro">Outro</option>
                            </select>
                        </div>
                        <div>
                            <label for="mensagem" class="block text-gray-700 mb-1">Mensagem</label>
                            <textarea name="message" id="mensagem" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                            Enviar Mensagem
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Partners -->
             <section id="partners" class="py-16 bg-gray-100">
                <div class="container mx-auto px-4">
                    <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Nossos Parceiros</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($partner as $item)
                        <div class="bg-white rounded-xl overflow-hidden transition-transform duration-300 hover:scale-105">
                            <div class="h-48 overflow-hidden">
                                <img src="{{ url("/storage/$item->logo") }}" 
                                    alt="{{ $item->title }}" class="w-full h-full object-cover">
                            </div>
                            <div class="p-6">
                                <h3 class="text-xl font-bold mb-2 text-gray-800"><a href="{{ $item->link }}" target="_blank">{{ $item->title }}</a></h3>
                            </div>
                        </div>
                        @endforeach               
                    </div>
                </div>
             </section>
                
            <!-- Localização -->
            <div class="mt-12 bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold mb-6 text-center text-gray-800">Nossa Localização</h3>
                <div class="grid md:grid-cols-2 gap-8 items-center">
                    <div>
                        <div class="flex items-start mb-4">
                            <i class="fas fa-map-marker-alt text-red-500 text-xl mt-1 mr-4"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Sede Principal</h4>
                                <p class="text-gray-600">{{ $contact->company_address }}</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-clock text-blue-500 text-xl mt-1 mr-4"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Horário de Funcionamento</h4>
                                <p class="text-gray-600">{{ $contact->time_table }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="h-64 bg-gray-200 rounded-lg overflow-hidden">
                        <!-- Mapa placeholder - substituir por mapa real -->
                        <div class="w-full h-full flex items-center justify-center bg-blue-50">
                            <i class="fas fa-map-marked-alt text-blue-300 text-5xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
