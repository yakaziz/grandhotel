@extends('layouts.app')

@section('title', 'Контакты - Grand Hotel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/contacts.css') }}">
@endpush

@section('content')

    <section class="contacts-page">
        <div class="contacts-container">
            <!-- Breadcrumb -->
            <div class="contacts-breadcrumb">
                <a href="{{ url('/') }}" class="breadcrumb-link">Главная</a>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current">Контакты</span>
            </div>

            <!-- Page Title -->
            <h1 class="contacts-title">Контакты</h1>

            <!-- Contact Blocks Grid -->
            <div class="contacts-grid">
                <!-- Address Block -->
                <div class="contact-column">
                    <div class="contact-block">
                        <div class="contact-header">
                            <svg class="contact-icon" viewBox="0 0 24 24">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                            <h2 class="contact-block-title">Адрес</h2>
                        </div>
                        <div class="contact-divider"></div>
                        <div class="contact-content">
                            <p class="address-text">353 440, Москва, Московский тракт 1</p>
                        </div>
                    </div>
                </div>

                <!-- Phones Block -->
                <div class="contact-column">
                    <div class="contact-block">
                        <div class="contact-header">
                            <svg class="contact-icon" viewBox="0 0 24 24">
                                <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.24 1.01l-2.2 2.2z"/>
                            </svg>
                            <h2 class="contact-block-title">Телефоны</h2>
                        </div>
                        <div class="contact-divider"></div>
                        <div class="contact-content">
                            <div class="phone-item">
                                <p class="phone-label">Служба бронирования</p>
                                <a href="tel:88005112350" class="phone-link">8 800 511 23 50</a>
                                <p class="phone-note">Часы работы: круглосуточно</p>
                            </div>

                            <div class="phone-item">
                                <p class="phone-label">Служба приёма и размещения</p>
                                <a href="tel:88002227479" class="phone-link">8 800 222 74 79</a>
                            </div>

                            <div class="phone-item">
                                <p class="phone-label">SPA-центр MYSPACOIL</p>
                                <a href="tel:+79385444854" class="phone-link">+7 938 544 48 54</a>
                                <span class="phone-note">Звонок/Макс</span>
                            </div>

                            <div class="phone-item">
                                <p class="phone-label">Служба консьерж-сервиса</p>
                                <a href="tel:+79897600717" class="phone-link">+7 989 760 07 17</a>
                                <span class="phone-note">Звонок/Макс</span>
                            </div>

                            <div class="phone-item">
                                <p class="phone-label">Служба по работе с лояльными гостями</p>
                                <a href="tel:+79280379644" class="phone-link">+7 928 037 96 44</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Block -->
                <!-- Email Block -->
                <div class="contact-column">
                    <div class="contact-block">
                        <div class="contact-header">
                            <svg class="contact-icon" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                            <h2 class="contact-block-title">Почта</h2>
                        </div>
                        <div class="contact-divider"></div>
                        <div class="contact-content">
                            <div class="email-item">
                                <p class="email-label">Отдел продаж</p>
                                <a href="mailto:sale@grandhotel.ru" class="email-link">sale@grandhotel.ru</a>
                            </div>

                            <div class="email-item">
                                <p class="email-label">Бухгалтерия</p>
                                <a href="mailto:account@grandhotel.ru" class="email-link">account@grandhotel.ru</a>
                            </div>

                            <div class="email-item">
                                <p class="email-label">Корпоративным клиентам</p>
                                <a href="mailto:mice@grandhotel.ru" class="email-link">mice@grandhotel.ru</a>
                            </div>

                            <div class="email-item">
                                <p class="email-label">Реклама</p>
                                <a href="mailto:adv@grandhotel.ru" class="email-link">adv@grandhotel.ru</a>
                            </div>

                            <div class="email-item">
                                <p class="email-label">Отдел кадров</p>
                                <a href="mailto:hr@grandhotel.ru" class="email-link">hr@grandhotel.ru</a>
                            </div>

                            <div class="email-item">
                                <p class="email-label">Служба по работе с лояльными гостями</p>
                                <a href="mailto:loyal@grandhotel.ru" class="email-link">loyal@grandhotel.ru</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
