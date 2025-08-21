@extends('layouts.merge.site')

@section('title', 'Galeria de Vídeos')

@section('content')

    <div class="breadcrumbs">
        <div class="page-header d-flex align-items-center" style="font-size: 24px; font-weight:500; color:black;">
            <div class="container position-relative">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-12 text-center">
                        <h1>Galeria de vídeos</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main id="main">
        <!-- ======= Blog Section ======= -->
        <section id="blog" class="blog">
            <div class="container" data-aos="fade-up">                
                <div class="row gy-4 posts-list" style="display: flex; gap:10px; flex-direction:column; padding:2%">

                    @foreach ($videos as $item)
                        <div class="col-xl-4 col-md-6">
                            <article style="display: flex; gap:10px">
                                <div class="post-img">
                                    <iframe class="img-center glightbox" width="500" height="300"
                                        style="max-width: 100%;" src="{{ $item->link }}"
                                        data-gallery="portfolio-gallery-app" frameborder="0 "
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture "
                                        allowfullscreen>
                                    </iframe>
                                </div>
                                <div style="width: 60%;">
                                    <h2 class="title" style="font-size: 24px; font-weight:500; color:black;">
                                        {{ $item->title }}
                                    </h2>
                                    <p class="post-category">{{ $item->description }}</p>
                                </div>

                            </article>
                        </div><!-- End post list item -->
                    @endforeach




                </div><!-- End blog posts list -->

                <nav class="justify-content-center d-flex mt-0">
                    <b> {{ $videos->links() }}</b>
                </nav>

            </div>
        </section><!-- End Blog Section -->
    </main>

@endsection