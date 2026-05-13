@extends('layouts.app')

@section('title', 'Комфортные номера - Grand Hotel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/comfort.css') }}">
@endpush

@section('content')

    <section class="accommodation-showcase">
        <div class="container">
            <h2 class="lodging-heading">Комфортные и уютные номера</h2>

            <div class="lodging-intro">
                <p>Насладитесь отдыхом на море в комфортных номерах «Гранд Отель Анапа».<br>
                    Мы создали спокойную расслабленную атмосферу в рамках классического<br>
                    стиля и предусмотрели все до мелочей. Вам осталось только выбрать<br>
                    предпочтительную категорию.<br>
                    Представляем Вашему вниманию основные категории: от практичных<br>
                    двухместных номеров с видом на город или море до роскошных<br>
                    апартаментов с персональным бассейном.</p>
            </div>

            <!-- Большой блок с девушкой у бассейна -->
            <div class="premium-suite">
                <div class="suite-info">
                    <h3 class="suite-title">Трехкомнатные<br>апартаменты с бассейном<br>на террасе и видом на<br>море</h3>

                    <div class="suite-specs">
                        <div class="spec-item">
                            <svg class="lodging-icon" viewBox="0 0 24 24">
                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                            </svg>
                            <span>Вид на море</span>
                        </div>
                        <div class="spec-item">
                            <svg class="lodging-icon" viewBox="0 0 24 24">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14h-2v-4h2v4zm0-6h-2V5h2v6z"/>
                            </svg>
                            <span>270 м²</span>
                        </div>
                        <div class="spec-item">
                            <svg class="lodging-icon" viewBox="0 0 24 24">
                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                            </svg>
                            <span>до 6 человек</span>
                        </div>
                    </div>

                    <p class="suite-description">
                        Трехкомнатные апартаменты с бассейном на террасе и видом на море — это идеальное сочетание комфорта и роскоши. Просторный номер площадью 270 м² создан для вашего спокойного и приятного отдыха.
                    </p>

                    <div class="suite-cta">
                        <button class="cta-btn cta-outline">Подробнее</button>
                        <button class="cta-btn cta-filled">Узнать цены</button>
                    </div>
                </div>
                <div class="suite-visual">
                    <img src="{{ asset('images/nomer_5.png') }}" alt="Трехкомнатные апартаменты с бассейном">
                </div>
            </div>

            <!-- Сетка из трёх карточек -->
            <div class="suites-catalog">
                <!-- Карточка 1 -->
                <div class="suite-card">
                    <div class="suite-media">
                        <img src="{{ asset('images/nomer_1.png') }}" alt="Номер 1">
                        <button class="suite-carousel-btn prev">‹</button>
                        <button class="suite-carousel-btn next">›</button>
                    </div>
                    <div class="suite-details">
                        <h4 class="suite-label">Трехкомнатные апартаменты с бассейном на террасе и видом на море</h4>

                        <div class="suite-specs">
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                                <span>Вид на море</span>
                            </div>
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14h-2v-4h2v4zm0-6h-2V5h2v6z"/>
                                </svg>
                                <span>250 м²</span>
                            </div>
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                </svg>
                                <span>до 6 человек</span>
                            </div>
                        </div>

                        <p class="suite-narrative">
                            Просторный номер площадью 250 м² с собственным бассейном на террасе. Идеально подходит для семейного отдыха или отдыха с друзьями.
                        </p>

                        <div class="suite-cta">
                            <button class="cta-btn cta-outline">Подробнее</button>
                            <button class="cta-btn cta-filled">Узнать цены</button>
                        </div>
                    </div>
                </div>

                <!-- Карточка 2 -->
                <div class="suite-card">
                    <div class="suite-media">
                        <img src="{{ asset('images/nomer_2.png') }}" alt="Номер 2">
                        <button class="suite-carousel-btn prev">‹</button>
                        <button class="suite-carousel-btn next">›</button>
                    </div>
                    <div class="suite-details">
                        <h4 class="suite-label">Трехкомнатные апартаменты с бассейном на террасе и видом на море</h4>

                        <div class="suite-specs">
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                                <span>Вид на море</span>
                            </div>
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14h-2v-4h2v4zm0-6h-2V5h2v6z"/>
                                </svg>
                                <span>270 м²</span>
                            </div>
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                </svg>
                                <span>до 6 человек</span>
                            </div>
                        </div>

                        <p class="suite-narrative">
                            Роскошные апартаменты площадью 270 м² с панорамным видом на море. Собственный бассейн и терраса сделают ваш отдых незабываемым.
                        </p>

                        <div class="suite-cta">
                            <button class="cta-btn cta-outline">Подробнее</button>
                            <button class="cta-btn cta-filled">Узнать цены</button>
                        </div>
                    </div>
                </div>

                <!-- Карточка 3 -->
                <div class="suite-card">
                    <div class="suite-media">
                        <img src="{{ asset('images/nomer_3.png') }}" alt="Номер 3">
                        <button class="suite-carousel-btn prev">‹</button>
                        <button class="suite-carousel-btn next">›</button>
                    </div>
                    <div class="suite-details">
                        <h4 class="suite-label">Трехкомнатные апартаменты с бассейном на террасе и видом на море</h4>

                        <div class="suite-specs">
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                </svg>
                                <span>Вид на море</span>
                            </div>
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14h-2v-4h2v4zm0-6h-2V5h2v6z"/>
                                </svg>
                                <span>270 м²</span>
                            </div>
                            <div class="spec-item">
                                <svg class="lodging-icon" viewBox="0 0 24 24">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                </svg>
                                <span>до 6 человек</span>
                            </div>
                        </div>

                        <p class="suite-narrative">
                            Уютные апартаменты площадью 270 м² с современным дизайном. Все удобства для комфортного проживания большой семьи или компании.
                        </p>

                        <div class="suite-cta">
                            <button class="cta-btn cta-outline">Подробнее</button>
                            <button class="cta-btn cta-filled">Узнать цены</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // Карусель для карточек
        document.querySelectorAll('.suite-card').forEach(card => {
            const prevBtn = card.querySelector('.suite-carousel-btn.prev');
            const nextBtn = card.querySelector('.suite-carousel-btn.next');
            const img = card.querySelector('.suite-media img');
            const images = [
                img.src,
                "{{ asset('images/nomer_12.png') }}",
                img.src
            ];
            let currentIndex = 0;

            function updateImage(index) {
                currentIndex = (index + images.length) % images.length;
                img.src = images[currentIndex];
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    updateImage(currentIndex - 1);
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    updateImage(currentIndex + 1);
                });
            }
        });

        // Клик по карточке (если нужно добавить переход)
        // document.querySelectorAll('.suite-card').forEach(card => {
        //     card.addEventListener('click', function(e) {
        //         if (!e.target.closest('.suite-carousel-btn')) {
        //             // window.location.href = '/rooms/detail';
        //         }
        //     });
        // });
    </script>
@endpush
