@if (session('create'))
<script>
    Toastify({
        text: 'Conta criada com sucesso',
        duration: 3000,
        close: true,
        gravity: "top",
        position: "right",
        stopOnfocus: true,
        style: {
                background: "linear-gradient(to right, #00b09b, #96c93d)",
        },
            onClick: function(){} // Callback after click
        }).showToast();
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
@elseif (session('exist_email'))
<script>
    Toastify({
    text: 'Conta de email, está sendo usado',
    duration: 3000,
    close: true,
    gravity: "top",
    position: "right",
    stopOnFocus: true,
    style: {
        background: "linear-gradient(to right, #ff5f6d, #ffc371)",
    },
    onClick: function(){} // Callback after click
}).showToast()
</script>
@elseif (session('exist_phone'))
<script>
    Toastify({
    text: 'Número de telefone, está sendo usado',
    duration: 3000,
    close: true,
    gravity: "top",
    position: "right",
    stopOnFocus: true,
    style: {
        background: "linear-gradient(to right, #ff5f6d, #ffc371)",
    },
    onClick: function(){} // Callback after click
}).showToast()
</script>
@endif