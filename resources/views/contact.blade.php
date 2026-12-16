@extends('layouts.app')

@section('hide_footer', 'true')

@push('styles')
    @vite(['resources/css/reset.css', 'resources/css/contact.css'])
@endpush

@section('title', 'Contact et rendez-vous | Isabel Rodriguez Perez')

@section('meta_description',
    'Prenez rendez-vous avec Isabel Rodriguez Perez,
    psychologue à Bruxelles, par téléphone ou par e-mail.')

@section('content')

    {{-- Section : Contact --}}
    <section class="contact-content py-5">
        <div class="container">

            <h1 class="section-title text-muted">
                {{ $contactData['title'] }}
            </h1>

            <div class="contact-card mt-5">

                <div class="row align-items-center g-4">

                    {{-- Illustration --}}
                    <div class="col-12 col-md-5 text-center">

                        <img src="{{ asset('assets/img/svg/rdv.svg') }}" alt="" class="img-fluid contact-image">

                    </div>

                    {{-- Coordonnées --}}
                    <div class="col-12 col-md-7 text-muted">

                        {{-- Téléphone --}}
                        <div class="contact-item d-flex align-items-start gap-3 mb-4">

                            {{-- Icône téléphone --}}
                            <img src="{{ asset($contactData['phone']['icon']) }}" alt="" class="contact-icon">

                            {{-- Informations téléphoniques --}}
                            <div>
                                <h2 class="contact-subtitle">
                                    {{ $contactData['phone']['title'] }}
                                </h2>

                                <a href="{{ $contactData['phone']['href'] }}" class="contact-phone">
                                    {{ $contactData['phone']['number'] }}
                                </a>
                            </div>

                        </div>

                        {{-- Email --}}
                        <div class="contact-item d-flex align-items-start gap-3">

                            {{-- Icône email --}}
                            <img src="{{ asset($contactData['email']['icon']) }}" alt="" class="contact-icon">

                            {{-- Informations électroniques --}}
                            <div>
                                <h2 class="contact-subtitle">
                                    {{ $contactData['email']['title'] }}
                                </h2>

                                @if ($contactData['email']['address'])
                                    <x-button :href="'mailto:' . $contactData['email']['address']">
                                        {{ $contactData['email']['button'] }}
                                    </x-button>
                                @endif
                            </div>

                        </div>

                    </div>

                </div>

            </div>
    </section>
    {{-- Section : Contact END --}}

@endsection
