@extends('layouts.merge.dashboard')
@section('title', 'Serviço - Detalhes')

@section('content')


    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Layout container -->
            <div class="layout-page">
                @include('layouts._includes.dashboard.NavbarSimple')

                <div class="container justify-content-center mt-4 mb-5">

                    <div class="row align-items-center mx-0">

                        <div class="col-lg-12 my-2 col-md-12 col-12">
                            <div class="card row align-items-center">
                                    <div class="card-body">
                                    <h3>Destino: "{{ $data->title }}"</h3>
                                    <h6>{{ $data->description }}</h6>
                                    <hr>
                                     <div class="row align-items-center">
                                        <div class="col-md-6 mb-2">
                                            <p class="mb-1 text-dark"><b>Preço Unitário:</b>
                                                {{ $data->price }}
                                            </p>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <p class="mb-1 text-dark"><b>Duração:</b>
                                                {{ $data->duration }}
                                            </p>
                                    </div>
                                    </div>
                                    <div class="row align-items-center">
                                        <hr>
                                        <div class="col-md-6 mb-2">
                                            <p class="mb-1 text-dark"><b>Data de cadastro:</b>
                                                {{ date('d-m-Y H:m', strtotime($data->created_at)) }}
                                            </p>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <p class="mb-1 text-dark"><b>Última atualização:</b>
                                                {{ date('d-m-Y H:m', strtotime($data->updated_at)) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                       
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
