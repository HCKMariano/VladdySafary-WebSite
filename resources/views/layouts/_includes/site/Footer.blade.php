<!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <a href="{{ route('site.home') }}"><i class="fas fa-globe-europe text-black-400 text-2xl mr-2"></i></a>
                        <a href="{{ route('site.home') }}"><h3 class="text-xl font-bold">Vladdy<span class="text-yellow-400">Safary</span></h3></a>
                    </div>
                    <p class="text-gray-400">Soluções completas em serviços turísticos desde 2019.</p>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Serviços</h4>
                    <ul class="space-y-2">
                        <li><a href="#services" class="text-gray-400 hover:text-white">Transporte e Acomodação</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white">Guias e Tradutores</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white">Serviços de Segurança</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Links Úteis</h4>
                    <ul class="space-y-2">
                        <li><a href="#aboutus" class="text-gray-400 hover:text-white">Sobre Nós</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white">Portfólio</a></li>
                        <li><a href="#hireservices" class="text-gray-400 hover:text-white">Transporte de Apoio</a></li>
                        <li><a href="#prices" class="text-gray-400 hover:text-white">Nossos Preços</a></li>
                        <li><a href="#destinations" class="text-gray-400 hover:text-white">Destinos</a></li>
                        <li><a href="#galleries" class="text-gray-400 hover:text-white">Galeria</a></li>
                        <li><a href="#contacts" class="text-gray-400 hover:text-white">Contactos</a></li>
                        <li><a href="#partners" class="text-gray-400 hover:text-white">Parceiros</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Newsletter</h4>
                    @include('errors.form')
                    <p class="text-gray-400 mb-4">Subscreva para receber as últimas novidades e ofertas.</p>
                    <form class="flex" action="{{ route('site.subscribe.store') }}" method="POST">
                        @csrf
                        <input type="email" name="email" placeholder="Seu email" class="px-4 py-2 w-full rounded-l-lg focus:outline-none text-gray-800">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-4 rounded-r-lg">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-12 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Vladdy Safary. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    @if (session('message'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Mensagem submetido com sucesso...',
            text: 'Iremos responder o mais rápido possível, obrigado',
            showConfirmButton: true
        })
    </script>
    @elseif (session('subscribe_message'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Subscrito com sucesso...',
            text: 'Irá receber todas as novidades em tempo real, obrigado',
            showConfirmButton: true
        })
    </script>
    @elseif (session('subscribe_exists'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'E-mail já subscrito!',
            showConfirmButton: false,
            timer: 2500
        })
    </script>
    @elseif(session('catch'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Erro:1364 - Suporte Técnico',
            showConfirmButton: false,
            timer: 2500
        })
    </script>
    @endif

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>

</html>