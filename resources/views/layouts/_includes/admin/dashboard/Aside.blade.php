<!-- Menu -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('admin.home') }}" class="">
            <img src="{{ asset('site/img/logo.svg') }}" alt="" class="img-fluid">
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboard -->
        <li class="menu-item active">
            <a href="{{ route('admin.home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Painel Principal</div>
            </a>
        </li>

        <!-- Site -->
        <li class="menu-item">
            <a href="{{ route('site.home') }}" class="menu-link" target="_blank">
                <i class='menu-icon tf-icons bx bx-globe'></i>
                <div data-i18n="Analytics">Site</div>
            </a>
        </li>


        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Utilizadores</span>
        </li>

        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Account Settings">Usuários</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.user.create') }}" class="menu-link">
                        <div data-i18n="Account">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.user.index') }}" class="menu-link">
                        <div data-i18n="Notifications">Listar</div>
                    </a>
                </li>
            </ul>
        </li>

        {{--  Slideshow  --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Apresentação</span>
        </li>
        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-slideshow"></i>
                <div data-i18n="Authentications">Slideshow</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.slide.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.slide.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>       
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Serviços e Parceiros</span>
        </li>
        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-phone-call"></i>
                <div data-i18n="Authentications">Serviços</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.service.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.service.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-phone-call"></i>
                <div data-i18n="Authentications">Serviços de aluguel</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.serviceHire.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.serviceHire.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bxs-user-badge"></i>
                <div data-i18n="Authentications">Parceiros</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.partner.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.partner.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>
        
        {{--  Pacotes  --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">INFORMAÇÕES DE PACOTES</span>
        </li>
        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="Authentications">Tipos de Pacotes</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.packageType.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.packageType.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>

        {{--  Destinos  --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">DESTINOS MAIS SOLICITADOS</span>
        </li>
        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="Authentications">Destino</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.destiny.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.destiny.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>        

        {{--  Media  --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Galeria</span>
        </li>
        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon tf-icons bx bx-image' ></i>
                <div data-i18n="Authentications">Imagens</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.gallery.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.gallery.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>
        <li class="menu-item py-1">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon tf-icons bx bxs-video' ></i>
                <div data-i18n="Authentications">Vídeos</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="{{ route('admin.video.create') }}" class="menu-link">
                        <div data-i18n="Basic">Cadastrar</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('admin.video.index') }}" class="menu-link">
                        <div data-i18n="Basic">Listar</div>
                    </a>
                </li>
            </ul>
        </li>      

        {{--  Configurações  --}}
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Configurações</span>
        </li>

        <li class="menu-item py-1">
            <a href="{{ route('admin.contact.show') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-cog"></i>
                <div data-i18n="Authentications">Configurações</div>
            </a>
        </li>
    </ul>
</aside>