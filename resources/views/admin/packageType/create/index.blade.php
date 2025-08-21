@extends('layouts.merge.dashboard')

@section('title', 'Tipo de pacote - Cadastrar')

@section('content')

    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Layout container -->
            <div class="layout-page">
                @include('layouts._includes.dashboard.NavbarSimple')

                <div class="container justify-content-center mt-4 mb-5">
                    @include('errors.form')
                    <div class="row align-items-center">
                        <form action="{{ route('admin.packageType.store') }}" method="POST">
                            @csrf
                            @include('forms._formPackageType.index')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
