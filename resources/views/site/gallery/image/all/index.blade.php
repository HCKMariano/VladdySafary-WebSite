@extends('layouts.merge.site')

@section('title', 'Galeria de Imagens')

@section('content')

<!-- Galeria -->
    <section id="galleries" class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-4 text-gray-800">Galeria de Imagens</h2>
            <p class="text-xl text-center mb-16 text-gray-600 max-w-2xl mx-auto">Momentos capturados dos nossos serviços e destino</p>
            <p class="text-xl text-center mb-16 text-gray-600 max-w-2xl mx-auto">{{ $count }} - Imagens foram encontradas</p>
            
            <!-- Grid de Imagens -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($galleries as $item)
                <div class="gallery-item rounded-lg overflow-hidden shadow-md transation duraction-300">
                    <img src="{{ url("/storage/$item->image") }}" alt="{{ $item->name }}" class="w-full h-48 object-cover">
                    <div class="p-3 bg-white">
                        <p class="text-sm text-gray-600">{{ $item->name }}</p>
                    </div>
                </div>                
                @endforeach
            </div>
            <div class="text-center">
                {{ $galleries->links() }}   
            </div>    
        </div>
    </section>

@endsection
