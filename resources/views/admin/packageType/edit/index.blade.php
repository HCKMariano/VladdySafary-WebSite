@extends('layouts.merge.dashboard')

@section('title', 'Tipo de pacote - Editar')

@section('content')

    <div class="layout-wrapper layout-content-navbar">

        <div class="layout-container">

            <!-- Layout container -->

            <div class="layout-page">

                @include('layouts._includes.dashboard.NavbarSimple')

                <div class="container justify-content-center mt-4 mb-5">
                    {{ $data->description }}</h4>
                    @include('errors.form')
                    <div class="row align-items-center">
                        <form class="col-lg-12 mt-2 col-md-12 col-12 mx-auto" method="POST"
                            action="{{ route('admin.packageType.update', $data->id) }}">
                            @csrf
                            @method('PUT')
                            @include('forms._formPackageType.index')
                        </form>
                    </div>
                </div>

            </div>
            
        </div>
    </div>
@endsection
