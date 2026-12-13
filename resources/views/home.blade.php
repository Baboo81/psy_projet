@extends('layouts.app')

@push('styles')
    @vite(['resources/css/reset.css', 'resources/css/home.css'])
@endpush

@section('title', 'Isabel Rodriguez Perez Psychologue Bruxelles')

@section('meta_description', 'Isabel Rodriguez Perez, psychologue agréée à Bruxelles, propose un accompagnement
    psychologique adapté aux adultes et adolescents, dans un cadre bienveillant.')

@section('content')

    {{-- Section : Banner --}}
    <section class="home">
        <div class="home-title">
            <h1>{{ $homeData['banner']['title'] }}</h1>
            <p>{{ $homeData['banner']['subtitle'] }}</p>
        </div>
    </section>
    {{-- Section : Banner END --}}

    {{-- Section : Main --}}
    <section class="main-content py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="part-1 col-12">
                    <h2 class="section-title text-muted">
                        {{ $homeData['main']['title'] }}
                    </h2>

                    <div class="main-text text-muted my-5">
                        @foreach ($homeData['main']['paragraphs'] as $paragraph)
                            <p class="p-3">{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    <div class="main-action">
                        <x-button href="#contact">
                            {{ $homeData['main']['button'] }}
                        </x-button>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="part-2 col-12 d-flex flex-wrap align-items-center justify-content-center g-5">
                    <div class="col-6">
                        <img src="{{ asset('assets/img/home/isa.webp') }}" alt="Photo d'Isabel Rodriguez Perez"
                            class="img-fluid rounded-5">
                    </div>
                    <div class="col-6 p-4 text-muted main-text">
                        @foreach ($homeData['part-2']['paragraphs'] as $paragraph)
                            <p class="p-3">{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="row align-items-center g-5">
                <div class="part-3 col-12">
                    <div class="main-text text-muted my-5">
                        @foreach ($homeData['part-3']['paragraphs'] as $paragraphTemp)
                            <p class="p-3">{{ $paragraphTemp }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="">
                    <ul class="essential-questions list-unstyled my-4">
                        @foreach ($homeData['part-3']['questions'] as $question)
                            <li class="p-3">{{ $question }}</li>
                        @endforeach
                    </ul>
                    <p classs="mt-4">
                        {{ $homeData['part-3']['conclusion'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section : Main END --}}
@endsection
