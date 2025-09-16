<script>
    feather.replace();
</script>

@if (session('create'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Cadastrado com sucesso!',
            showConfirmButton: true
        })
</script>
@elseif (session('edit'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'editado com sucesso!',
            showConfirmButton: true
        })
</script>
@elseif(session('catch'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Erro:1364 - Suporte Técnico',
            Text: 'Liga, para o apoio ao cliente',
            showConfirmButton: false,
            timer: 2500
        })
    </script>
@endif