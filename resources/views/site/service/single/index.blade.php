@extends('layouts.merge.site')
@section('title', 'Serviço de ' . $service->title)
@section('content')


    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs">
        <div class="page-header d-flex align-items-center" style="background-image: url('');">
            <div class="container position-relative">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-12 text-center">
                        <h3>{{ $service->title }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- End Breadcrumbs -->
    <main id="main">
        <section id="blog" class="blog">
            <div class="container" data-aos="fade-up">
                <div class="row g-5">
                    <div class="col-lg-8 pt-2">
                        <h2 class="title"><a href="#">{{ $service->title }}</a></h2>
                        <div class="content" style="text-align: justify">
                            {!! html_entity_decode($service->description) !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
