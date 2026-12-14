@extends('layouts.app')

@push('styles')
    @vite(['resources/css/reset.css', 'resources/css/home.css'])
@endpush

@section('title', 'Isabel Rodriguez Perez Psychologue Bruxelles')

@section('meta_description',
    'Isabel Rodriguez Perez, psychologue agréée à Bruxelles, propose un accompagnement
    psychologique adapté aux adultes et adolescents, dans un cadre bienveillant.')

@section('content')
{{-- Section : Banner --}}
    <div class="infos-banner" aria-hidden="true">
        <img
            src="{{ asset('assets/img/infos/infos_landing.webp') }}"
            alt=""
            class="infos-banner-image"
        >
    </div>
    {{-- Section : Banner END --}}


    {{-- Section : Informations utiles --}}
    <section class="infos-content py-5">
        <div class="container">

            <h1 class="section-title text-muted">
                {{ $infosData['infos']['title'] }}
            </h1>

            {{-- À qui cela s'adresse-t-il ? --}}
            <div class="main-text text-muted mt-4">

                <h2 class="infos-subtitle text-center mb-4">
                    {{ $infosData['infos']['audience']['title'] }}
                </h2>

                <p>
                    {{ $infosData['infos']['audience']['intro'] }}
                </p>

                <ul class="infos-list">
                    @foreach ($infosData['infos']['audience']['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

            </div>

            {{-- Qu'est-ce que la psychologie ? --}}
            <div class="main-text text-muted mt-5">

                <h2 class="infos-subtitle text-center mb-4">
                    {{ $infosData['infos']['psychology']['title'] }}
                </h2>

                @foreach ($infosData['infos']['psychology']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

            </div>

        </div>
    </section>
    {{-- Section : Informations utiles END --}}


    {{-- Section : En pratique --}}
    <section class="practice-content py-5">
        <div class="container">

            <h2 class="section-title text-muted">
                {{ $infosData['practice']['title'] }}
            </h2>

            <div class="main-text text-muted mt-4">

                @foreach ($infosData['practice']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

            </div>

            {{-- Conditions d'annulation --}}
            <div class="cancellation-content main-text text-muted mt-4">

                <h3 class="infos-subtitle mb-3">
                    {{ $infosData['practice']['cancellation']['title'] }}
                </h3>

                @foreach ($infosData['practice']['cancellation']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

            </div>

        </div>
    </section>
    {{-- Section : En pratique END --}}


    {{-- Section : Intervention de votre mutuelle --}}
    <section class="insurance-content py-5">
        <div class="container">

            <h2 class="section-title text-muted">
                {{ $infosData['insurance']['title'] }}
            </h2>

            <div class="main-text text-muted mt-4">

                @foreach ($infosData['insurance']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

                <h3 class="infos-subtitle mt-4 mb-3">
                    {{ $infosData['insurance']['procedure']['title'] }}
                </h3>

                @foreach ($infosData['insurance']['procedure']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

            </div>

        </div>
    </section>
    {{-- Section : Intervention de votre mutuelle END --}}
@endsection
