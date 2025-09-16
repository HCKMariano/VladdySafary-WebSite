<!DOCTYPE html>
<html lang="pt-BR">

<head>

    @include('layouts._includes.agent.dashboard.Header')
    
</head>

<body class="bg-gray-100 font-sans">

    @include('layouts._includes.agent.dashboard.Aside')

    @yield('content')

    @include('layouts._includes.agent.dashboard.Footer')

</body>

</html>
