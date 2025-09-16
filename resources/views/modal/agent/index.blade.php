<!-- Login Modal -->
<div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Login</h3>
                <button onclick="closeLoginModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
             <div id="loginError"></div>
            <!--<form id="loginForm"> -->
                <form id="loginForm" class="mb-3" action="{{ route('agent.account.login') }}" method="POST">
                @csrf
                <x-auth-validation-errors class="mb-4 alert alert-danger" :errors="$errors" />
                <div class="mb-4">
                    <label for="loginEmail" class="block text-gray-700 font-medium mb-2">E-mail</label>
                    <input id="loginEmail" name="email" placeholder="Informar um email válido" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-6">
                    <label for="loginPassword" class="block text-gray-700 font-medium mb-2">Senha</label>
                    <input type="password" id="loginPassword" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 mt-2 inline-block">Esqueceu sua senha?</a>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all mb-4">
                    Entrar
                </button>
                
                <div class="text-center">
                    <p class="text-gray-600">Não tem uma conta? <button onclick="switchToRegister()" class="text-blue-600 hover:text-blue-800 font-medium">Cadastre-se</button></p>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div id="registerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Criar conta</h3>
                <button onclick="closeRegisterModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="registerError"></div>
            <form id="registerForm" action="{{ route('agent.account.store') }}" method="POST">
                @csrf
                <div class="alert alert-danger print-error-msg" style="display:none">
                    <ul></ul>
                </div>                
                <div>
                    <label for="username" class="block text-gray-700 font-medium mb-2">Nome</label>
                    <input type="text" id="username" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">E-mail</label>
                    <input type="text" id="useremail" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Telefone</label>
                    <input type="tel" id="userphone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div class="alert alert-danger" style="display:none"></div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Senha</label>
                        <input type="password" id="userpassword" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Confirmar senha</label>
                        <input type="password" id="confirmPassword" name="confirmPassword"class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="flex items-center">
                        <span class="ml-2 text-gray-700">Eu concordo com os <a href="#" class="text-blue-600 hover:text-blue-800">Termos de Serviço</a> e <a href="#" class="text-blue-600 hover:text-blue-800">Política de Privacidade</a></span>
                    </label>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition-all mb-4">
                    Criar conta
                </button>
                
                <div class="text-center">
                    <p class="text-gray-600">Já tem uma conta? <button onclick="switchToLogin()" class="text-blue-600 hover:text-blue-800 font-medium">Faça login</button></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="js/agent/modalScript.js"></script>