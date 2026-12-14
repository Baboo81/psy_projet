@extends('layouts.app')

@push('styles')
    @vite(['resources/css/reset.css', 'resources/css/home.css'])
@endpush

@section('title', 'Isabel Rodriguez Perez Psychologue Bruxelles')

@section('meta_description',
    'Isabel Rodriguez Perez, psychologue agréée à Bruxelles, propose un accompagnement
    psychologique adapté aux adultes et adolescents, dans un cadre bienveillant.')

@section('content')
{{-- Section : Approche thérapeutique --}}
    <section class="therapeutic-approach py-5">
        <div class="container">

            <h1 class="section-title text-muted">
                {{ $approcheTherapeutique['approach']['title'] }}
            </h1>

            <div class="main-text text-muted mt-4">
                <p>
                    {{ $approcheTherapeutique['approach']['intro'] }}
                </p>
            </div>

            {{-- Photo et description --}}
            <div class="row align-items-center g-4 my-4">

                <div class="col-12 col-lg-6 text-center">
                    <img
                        src="{{ asset('assets/img/approche_therapeutique/approche_therap.webp') }}"
                        alt="{{ $approcheTherapeutique['approach']['image_alt'] }}"
                        class="img-fluid rounded-5 therapy-photo"
                    >
                </div>

                <div class="col-12 col-lg-6 main-text text-muted">
                    <p>
                        {{ $approcheTherapeutique['approach']['description'] }}
                    </p>
                </div>

            </div>

            {{-- Paragraphes complémentaires --}}
            <div class="main-text text-muted">
                @foreach ($approcheTherapeutique['approach']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

        </div>
    </section>
    {{-- Section : Approche thérapeutique END --}}


    {{-- Section : Public cible --}}
    <section class="target-audience py-5">
        <div class="container">

            <h2 class="section-title text-muted">
                {{ $approcheTherapeutique['audience']['title'] }}
            </h2>

            <div class="main-text text-muted mt-4">

                <p>
                    {{ $approcheTherapeutique['audience']['intro'] }}
                </p>

                <ul class="audience-list">
                    @foreach ($approcheTherapeutique['audience']['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

            </div>

        </div>
    </section>
    {{-- Section : Public cible END --}}


    {{-- Section : Formations personnelles --}}
    <section class="qualifications py-5">
        <div class="container">

            <h2 class="section-title text-muted">
                {{ $approcheTherapeutique['qualifications']['title'] }}
            </h2>

            <div class="main-text text-muted mt-4">

                <ul class="qualifications-list">
                    @foreach ($approcheTherapeutique['qualifications']['degrees'] as $degree)
                        <li>{{ $degree }}</li>
                    @endforeach
                </ul>

                <h3 class="rights-title text-center my-4">
                    {{ $approcheTherapeutique['qualifications']['rights']['title'] }}
                </h3>

                <ul class="qualifications-list">
                    @foreach ($approcheTherapeutique['qualifications']['rights']['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

            </div>

        </div>
    </section>
    {{-- Section : Formations personnelles END --}}
@endsection
