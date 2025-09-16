<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center mb-4">
                    <i class="fas fa-car text-blue-400 text-2xl mr-2"></i>
                    <h3 class="text-xl font-bold">Rock<span class="text-blue-400">App</span></h3>
                </div>
                <p class="text-gray-400">A melhor escolha para aluguel e compra de veículos com qualidade e segurança.</p>
            </div>
            
            <div>
                <h4 class="text-lg font-bold mb-4">Links úteis</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Termos de uso</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Política de privacidade</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Perguntas frequentes</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Trabalhe conosco</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-bold mb-4">Serviços</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Aluguel de carros</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Venda de veículos</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Seguro automotivo</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition-all">Assistência 24h</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-bold mb-4">Newsletter</h4>
                <p class="text-gray-400 mb-4">Inscreva-se para receber nossas ofertas e novidades.</p>
                <form class="flex">
                    <input type="email" placeholder="Seu e-mail" class="px-4 py-2 rounded-l-lg focus:outline-none text-gray-800 w-full">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-r-lg transition-all">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
        
        <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-400">
            <p>&copy; {{date('Y')}} RockApp. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>

@extends('modal.agent.index')

@extends('message.site.index')
