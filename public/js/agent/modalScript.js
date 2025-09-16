// Mobile menu toggle
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
});

// Modal functions
function openLoginModal() {
    document.getElementById('loginModal').classList.remove('hidden');
    document.getElementById('registerModal').classList.add('hidden');
    registerSet();
}
function closeLoginModal() {
    document.getElementById('loginModal').classList.add('hidden');
}
function openRegisterModal() {
    document.getElementById('registerModal').classList.remove('hidden');
    document.getElementById('loginModal').classList.add('hidden');
}
$(document).ready(function () {

/* When click New Agent button */
$('#registerForm').click(function () {
        $('#btn-save').val("Criar conta");
    });
});

const username = document.getElementById('username')
const email = document.getElementById('useremail')
const emailRegex = '/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\'x])(?=.*[!$#@%]).*$/';
const phoneNumber = document.getElementById('userphone')
const password = document.getElementById('userpassword')
const confirmPassword = document.getElementById('confirmPassword')

const usernameSelect = document.querySelector('username')
const emailSelect = document.querySelector('useremail')
const phoneNumberSelect = document.querySelector('userphone')
const passwordSelect = document.querySelector('userpassword')
const confirmPasswordSelect = document.querySelector('confirmPassword')
const span = document.querySelector('.span-required')

const registerErrorElement = document.getElementById('registerError')

function validateEmail(email) {
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return emailPattern.test(email);
}

document.getElementById('registerForm').addEventListener('submit', function(e) {
    let messages = []
    if(!username.value || username.value == null) {
        messages.push('preencher o campo nome completo')
    }
    if(!email.value || email.value == null) {
        messages.push('preencher o campo email')
    }
    if (!validateEmail(email.value)) {
        messages.push('preencher endereço de email inválido')
    }
    if(!password.value) {
        messages.push('Preencher o campo palavra-passe')
    }
    if(password.value.length < 6) {
        messages.push('Palavra-passe deve ter mais de 6 caracteres')
    }
    if(password.value.length > 12) {
       messages.push('Palavra-passe não p ode ter mais de 12 caracteres')
    }
    if(password.value === 'password') {
        messages.push('Palavra-passe não pode ser palavra-passe')
    }
    if(password.value != confirmPassword.value) {
        messages.push('Palavras-passes não combinam')
    }

    if(messages.length > 0) {
        e.preventDefault()
        registerErrorElement.innerText = messages.join(', ')
    }
});

const mail = document.getElementById('loginEmail')
const pwd = document.getElementById('loginPassword')
const regex = '/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\'x])(?=.*[!$#@%]).*$/';
const loginErrorElement = document.getElementById('loginError')

document.getElementById('loginForm').addEventListener('submit', function(e) {
    let msg = []
    if(!mail.value || mail.value == null) {
        msg.push('O campo email é obrigatório.')
    }
    if(!pwd.value || pwd.value == null) {
        msg.push('O campo senha é obrigatório.')
    }
    if(!mail.value || !pwd) {
        msg.push('Essas credenciais não foram encontradas em nossos registros.')
    }
    if (!validateEmail(mail.value)) {
        msg.push('endereço de email inválido')
    }
    if(msg.length > 0) {
        e.preventDefault()
        loginErrorElement.innerText = msg.join(', ')
    }
});

function closeRegisterModal() {
    document.getElementById('registerModal').classList.add('hidden');
}

function switchToRegister() {
    closeLoginModal();
    openRegisterModal();
}

function switchToLogin() {
    closeRegisterModal();
    openLoginModal();
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            targetElement.scrollIntoView({
                behavior: 'smooth'
            });
            
            // Close mobile menu if open
            const mobileMenu = document.getElementById('mobile-menu');
            if (!mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
            }
        }
    });
});

function registerSet()
{
    username.value ='',
    email.value ='',
    phoneNumber.value ='',
    password.value ='',
    confirmPassword.value =''
}

function loginSet()
{
    loginEmail.value ='',
    loginPassword.value =''
}