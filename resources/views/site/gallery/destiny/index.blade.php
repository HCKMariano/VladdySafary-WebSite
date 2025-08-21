@extends('layouts.merge.site')
@section('title', 'Pacote de destino')
@section('content')
    
<section id="pricingPlan" class="py-20 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">Destinos mais solicitados</h2>
                <p class="text-xl text-center mb-16 text-gray-600 max-w-2xl mx-auto">Informação detalhada dos serviços prestados durante a viagem:</p>
                
                <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                    <!-- Basic Plan -->
                    @foreach($data as $item)
                    <div class="price-card bg-white p-8 rounded-lg shadow-md border border-gray-200 transition duration-300">
                        <div class="text-center mb-6">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $item->description }}</h3>
                        </div>
                        <div class="text-center mb-6">
                            <span class="text-2xl font-bold text-blue-500">{{ $item->price }}</span>                            
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Nº de Pessoa: {{ $item->personnumber }}</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Distância: {{ $item->distance }}</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Tempo útil: {{ $item->safetime }}</li>
                            <li class="flex items-center"><i class="fas fa-check text-green-500 mr-2"></i> Acomodação: {{ $item->acommodation }}</li>
                            <li class="flex items-center"><span class="text-gray-400">{!! html_entity_decode($item->body) !!}</span></li>
                        </ul>
                    </div>
                    @endforeach
                </div>
                
                <!-- Budget Section -->
                
            </div>
        </section>
        
@endsection
