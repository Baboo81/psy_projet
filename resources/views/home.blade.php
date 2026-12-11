@extends('layouts.app')

@push('styles')
    @vite([
        'resources/css/reset.css',
        'resources/css/home.css',
    ])
@endpush

@section('title', 'Isabel Rodriguez Perez Psychologue Bruxelles')

@section('meta_description', 'Isabel Rodriguez Perez, psychologue agréée à Bruxelles, propose un accompagnement psychologique adapté aux adultes et adolescents, dans un cadre bienveillant.')

@section('content')

{{-- Section : Banner --}}
<section class="home">
    <div class="home-title">
        <h1>{{ $homeData['banner']['title'] }}</h1>
        <p>{{ $homeData['banner']['subtitle'] }}</p>
    </div>
</section>
{{-- Section : Banner END--}}

{{-- Section : Main --}}
<section class="main-content">
    <div class="part-1">
        <h2 class="section-title text-muted">
            {{ $homeData['main']['title'] }}
        </h2>

        <div class="main-text text-muted my-5">
            @foreach ($homeData['main']['paragraphs'] as $paragraph)
                <p class="p-1">{{ $paragraph }}</p>
            @endforeach
        </div>

        <div class="main-action">
            <x-button href="#contact">
                {{ $homeData['main']['button'] }}
            </x-button>
        </div>
    </div>
    <div class="part-2">
        <div>
            <img src="{{ asset('assets/img/home/isa.webp') }}" alt="Photo d'Isabel Rodriguez Perez" class="img-fluid rounded-5">
        </div>
    </div>
</section>

{{-- Section : Main END--}}
@endsection
