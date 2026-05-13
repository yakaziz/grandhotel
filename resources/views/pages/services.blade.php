@extends('layouts.app')

@section('title', 'Услуги - Grand Hotel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
@endpush

@section('content')

    <section class="services-showcase">
        <div class="services-wrapper">
            <!-- Breadcrumb -->
            <div class="services-breadcrumb">
                <a href="{{ url('/') }}" class="breadcrumb-anchor">Главная</a>
                <span class="breadcrumb-divider">/</span>
                <span class="breadcrumb-active">Услуги</span>
            </div>

            <!-- Title & Description -->
            <div class="services-intro">
                <h1 class="services-heading">Услуги</h1>
                <p class="services-text">
                    Гранд Отель Анапа славится своим южным гостеприимством. Мы предлагаем<br>
                    нашим гостям премиальный и радушный сервис, а также чуткий подход в<br>
                    решении каждого вопроса и уважение к индивидуальным пожеланиям.
                </p>
            </div>

            <!-- Services Cards Grid -->
            <div class="services-cards">
                <!-- Row 1: Parking + Transfer -->
                <div class="cards-row">
                    <a href="{{ url('/services/parking') }}" class="service-tile">
                        <img src="{{ asset('images/parkovka.png') }}" alt="Парковка" class="service-bg-img">
                        <div class="service-overlay"></div>
                        <h3 class="service-name">Парковка</h3>
                    </a>

                    <a href="{{ url('/services/transfer') }}" class="service-tile">
                        <img src="{{ asset('images/transfer.png') }}" alt="Трансфер" class="service-bg-img">
                        <div class="service-overlay"></div>
                        <h3 class="service-name">Трансфер</h3>
                    </a>
                </div>

                <!-- Row 2: Room Service (full width) -->
                <a href="{{ url('/services/room-service') }}" class="service-tile wide-tile">
                    <img src="{{ asset('images/room.png') }}" alt="Рум сервис" class="service-bg-img">
                    <div class="service-overlay"></div>
                    <h3 class="service-name">Рум сервис</h3>
                </a>
            </div>
        </div>
    </section>

@endsection
