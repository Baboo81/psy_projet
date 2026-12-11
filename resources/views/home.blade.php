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
</section
{{-- Section : Banner END--}}
@endsection
