@extends('layouts.app')

@section('title', 'Grand Hotel - Главная')

@section('content')

    <section class="hero">
        <h1 class="hero-title">GRAND HOTEL</h1>

        <div class="booking-form">
            <div class="booking-label">
                <span class="main-label">Бронирование номеров</span>
                <span class="sub-label">Гарантированное заселение</span>
            </div>

            <div class="form-field">
                <label>Заезд</label>
                <div class="form-input" id="checkin-trigger" onclick="openCalendar('checkin')">
                    <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm0 16H5V8h14v11zM7 10h2v2H7v-2zm0 4h2v2H7v-2zm4-4h2v2h-2v-2zm0 4h2v2h-2v-2zm4-4h2v2h-2v-2zm0 4h2v2h-2v-2z"/></svg>
                    <span id="checkin-display">27.04.2026</span>
                </div>
            </div>

            <div class="form-field">
                <label>Выезд</label>
                <div class="form-input" id="checkout-trigger" onclick="openCalendar('checkout')">
                    <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2zm0 16H5V8h14v11zM7 10h2v2H7v-2zm0 4h2v2H7v-2zm4-4h2v2h-2v-2zm0 4h2v2h-2v-2zm4-4h2v2h-2v-2zm0 4h2v2h-2v-2z"/></svg>
                    <span id="checkout-display">28.04.2026</span>
                </div>
            </div>

            <div class="form-field">
                <label>Гости</label>
                <div class="form-input" id="guests-trigger" onclick="openGuests()">
                    <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    <span id="guests-display">2 взрослых, 0 детей</span>
                </div>
            </div>

            <button class="btn-search">НАЙТИ НОМЕР</button>
        </div>
    </section>

    <!-- CALENDAR MODAL -->
    <div class="modal-overlay" id="calendar-modal">
        <div class="calendar-modal">
            <button class="modal-close" onclick="closeCalendar()">&times;</button>
            <div class="calendar-modal-header">
                <button class="calendar-nav-arrow" id="cal-prev" onclick="navigateMonth(-1)">&#10094;</button>
                <span class="calendar-month-label" id="cal-month-label">Апрель 2026</span>
                <button class="calendar-nav-arrow" id="cal-next" onclick="navigateMonth(1)">&#10095;</button>
            </div>
            <div class="calendar-grid-wrapper">
                <div class="calendar-grid" id="calendar-grid-1"></div>
                <div class="calendar-grid" id="calendar-grid-2"></div>
            </div>
        </div>
    </div>

    <!-- GUESTS MODAL -->
    <div class="modal-overlay" id="guests-modal">
        <div class="guests-modal">
            <button class="modal-close" onclick="closeGuests()">&times;</button>
            <h2 class="guests-modal-title">Количество гостей</h2>
            <div class="guests-grid">
                <div class="guests-section">
                    <div class="guests-section-title">Взрослые</div>
                    <div class="guests-counter">
                        <button class="counter-btn" onclick="changeCount('adults', -1)">−</button>
                        <span class="counter-value" id="adults-count">2</span>
                        <button class="counter-btn" onclick="changeCount('adults', 1)">+</button>
                    </div>
                </div>
                <div class="guests-section">
                    <div class="guests-section-title">Дети младше 18 лет</div>
                    <div class="guests-counter">
                        <button class="counter-btn" onclick="changeCount('children', -1)">−</button>
                        <span class="counter-value" id="children-count">0</span>
                        <button class="counter-btn" onclick="changeCount('children', 1)">+</button>
                    </div>
                    <div class="age-select-row" id="age-row" style="display: none;">
                        <label>Возраст ребёнка</label>
                        <select class="age-select" id="age-select">
                            <option value="">Выбрать возраст</option>
                            <option value="0">до 1 года</option>
                            <option value="1">1 год</option>
                            <option value="2">2 года</option>
                            <option value="3">3 года</option>
                            <option value="4">4 года</option>
                            <option value="5">5 лет</option>
                            <option value="6">6 лет</option>
                            <option value="7">7 лет</option>
                            <option value="8">8 лет</option>
                            <option value="9">9 лет</option>
                            <option value="10">10 лет</option>
                            <option value="11">11 лет</option>
                            <option value="12">12 лет</option>
                            <option value="13">13 лет</option>
                            <option value="14">14 лет</option>
                            <option value="15">15 лет</option>
                            <option value="16">16 лет</option>
                            <option value="17">17 лет</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="guests-actions">
                <button class="btn-add-room">+ Добавить ещё номер</button>
                <button class="btn-done" onclick="closeGuests()">ГОТОВО</button>
            </div>
        </div>
    </div>

    <!-- ===== LOCATIONS SECTION ===== -->
    <section class="locations">
        <div class="container">
            <h2 class="locations-title">Места расположения отелей</h2>
            <div class="locations-grid">
                <div class="location-card">
                    <div class="location-image">
                        <img src="{{ asset('images/fon_2.png') }}" alt="Москва">
                    </div>
                    <div class="location-info">
                        <h3 class="location-city">Москва</h3>
                        <p class="location-desc">Столица России, сердце деловой и культурной жизни</p>
                    </div>
                </div>
                <div class="location-card">
                    <div class="location-image">
                        <img src="{{ asset('images/fon_3.png') }}" alt="Сочи">
                    </div>
                    <div class="location-info">
                        <h3 class="location-city">Сочи</h3>
                        <p class="location-desc">Курортный город на берегу Чёрного моря</p>
                    </div>
                </div>
                <div class="location-card">
                    <div class="location-image">
                        <img src="{{ asset('images/fon_4.png') }}" alt="Крым">
                    </div>
                    <div class="location-info">
                        <h3 class="location-city">Крым</h3>
                        <p class="location-desc">Полуостров с уникальной природой и историей</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES SECTION ===== -->
    <section class="services-section">
        <div class="services-grid">
            <div class="service-card">
                <div class="service-bg">
                    <img src="{{ asset('images/fon_5.png') }}" alt="Рестораны и бары">
                </div>
                <div class="service-overlay">
                    <div class="service-text">
                        <div class="service-title">РЕСТОРАНЫИ БАРЫ</div>
                    </div>
                </div>
            </div>
            <div class="service-card">
                <div class="service-bg">
                    <img src="{{ asset('images/fon_6.png') }}" alt="СПА-комплекс">
                </div>
                <div class="service-overlay">
                    <div class="service-text">
                        <div class="service-title">СПА-КОМПЛЕКС</div>
                    </div>
                </div>
            </div>
            <div class="service-card">
                <div class="service-bg">
                    <img src="{{ asset('images/fon_7.png') }}" alt="Услуги">
                </div>
                <div class="service-overlay">
                    <div class="service-text">
                        <div class="service-title">УСЛУГИ</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ROOMS SECTION ===== -->
    <section class="rooms-section">
        <div class="rooms-header-wrapper">
            <div class="rooms-header">
                <h2>Номера</h2>
                <div class="all-rooms">
                    <a  class="all-rooms" href="{{ url('/comfort') }}"> Все номера →</a>
                </div>
            </div>
            <div class="rooms-nav-arrows">
                <button class="rooms-nav-arrow" id="roomsPrev">
                    <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                </button>
                <button class="rooms-nav-arrow" id="roomsNext">
                    <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                </button>
            </div>
        </div>

        <div class="rooms-grid" id="roomsGrid">
            <!-- Карточка 1 -->
            <div class="room-card" data-room-url="{{ url('/comfort') }}">
                <div class="room-image-container">
                    <img src="{{ asset('images/nomer_1.png') }}" alt="Номер" class="room-img" id="room-img-0">
                    <div class="room-corner-arrows">
                        <button class="room-corner-arrow prev-card" data-card="0">
                            <svg viewBox="0 0 24  24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                        </button>
                        <button class="room-corner-arrow next-card" data-card="0">
                            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                        </button>
                    </div>
                    <div class="room-dots" data-dots="0">
                        <div class="room-dot active"></div>
                        <div class="room-dot"></div>
                        <div class="room-dot"></div>
                    </div>
                </div>
                <div class="room-info">
                    <div class="room-name">Трёхкомнатные апартаменты с бассейном на террасе и видом на море</div>
                    <div class="room-features">
                        <div class="feature">
                            <img src="{{ asset('images/eyes.png') }}" alt="вид на море">
                            <span>Вид на море</span>
                        </div>
                        <div class="feature">
                            <img src="{{ asset('images/cub.png') }}" alt="площадь">
                            <span>270 м²</span>
                        </div>
                        <div class="feature">
                            <img src="{{ asset('images/humans.png') }}" alt="гости">
                            <span>До 6 человек</span>
                        </div>
                    </div>
                    <div class="room-options">
                        <div class="option-item">
                            <img src="{{ asset('images/loshka.png') }}" alt="услуги">
                            <span>Услуги без включения</span>
                        </div>
                    </div>
                    <div class="room-price">
                        <span class="room-price-value">от 25 000 ₽</span>
                        <span class="room-price-period">/ сутки</span>
                    </div>
                </div>
            </div>

            <!-- Карточка 2 -->
            <div class="room-card" data-room-url="{{ url('/rooms/2') }}">
                <div class="room-image-container">
                    <img src="{{ asset('images/nomer_2.png') }}" alt="Номер" class="room-img" id="room-img-1">
                    <div class="room-corner-arrows">
                        <button class="room-corner-arrow prev-card" data-card="1">
                            <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                        </button>
                        <button class="room-corner-arrow next-card" data-card="1">
                            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                        </button>
                    </div>
                    <div class="room-dots" data-dots="1">
                        <div class="room-dot active"></div>
                        <div class="room-dot"></div>
                        <div class="room-dot"></div>
                    </div>
                </div>
                <div class="room-info">
                    <div class="room-name">Трёхкомнатные апартаменты с джакузи на террасе и видом на море</div>
                    <div class="room-features">
                        <div class="feature">
                            <img src="{{ asset('images/eyes.png') }}" alt="вид на море">
                            <span>Вид на море</span>
                        </div>
                        <div class="feature">
                            <img src="{{ asset('images/cub.png') }}" alt="площадь">
                            <span>250 м²</span>
                        </div>
                        <div class="feature">
                            <img src="{{ asset('images/humans.png') }}" alt="гости">
                            <span>До 6 человек</span>
                        </div>
                    </div>
                    <div class="room-options">
                        <div class="option-item">
                            <img src="{{ asset('images/loshka.png') }}" alt="услуги">
                            <span>Услуги без включения</span>
                        </div>
                    </div>
                    <div class="room-price">
                        <span class="room-price-value">от 28 000 ₽</span>
                        <span class="room-price-period">/ сутки</span>
                    </div>
                </div>
            </div>

            <!-- Карточка 3 -->
            <div class="room-card" data-room-url="{{ url('/rooms/3') }}">
                <div class="room-image-container">
                    <img src="{{ asset('images/nomer_3.png') }}" alt="Номер" class="room-img" id="room-img-2">
                    <div class="room-corner-arrows">
                        <button class="room-corner-arrow prev-card" data-card="2">
                            <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
                        </button>
                        <button class="room-corner-arrow next-card" data-card="2">
                            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
                        </button>
                    </div>
                    <div class="room-dots" data-dots="2">
                        <div class="room-dot active"></div>
                        <div class="room-dot"></div>
                        <div class="room-dot"></div>
                    </div>
                </div>
                <div class="room-info">
                    <div class="room-name">Однокомнатный делюкс с видом на море и двуспальной кроватью</div>
                    <div class="room-features">
                        <div class="feature">
                            <img src="{{ asset('images/eyes.png') }}" alt="вид на море">
                            <span>Вид на море</span>
                        </div>
                        <div class="feature">
                            <img src="{{ asset('images/cub.png') }}" alt="площадь">
                            <span>40 м²</span>
                        </div>
                        <div class="feature">
                            <img src="{{ asset('images/humans.png') }}" alt="гости">
                            <span>До 3 человек</span>
                        </div>
                    </div>
                    <div class="room-options">
                        <div class="option-item">
                            <img src="{{ asset('images/loshka.png') }}" alt="услуги">
                            <span>Услуги без включения</span>
                        </div>
                    </div>
                    <div class="room-price">
                        <span class="room-price-value">от 15 000 ₽</span>
                        <span class="room-price-period">/ сутки</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        // ===== STATE =====
        let currentView = null;
        let checkinDate = new Date(2026, 3, 27);
        let checkoutDate = new Date(2026, 3, 28);
        let currentMonth = new Date(2026, 3, 1);

        let adults = 2;
        let children = 0;

        const monthNames = ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'];
        const dayNames = ['Пн','Вт','Ср','Чт','Пт','Сб','Вс'];

        const prices = {};
        function setPrices(month, year) {
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            for (let d = 1; d <= daysInMonth; d++) {
                prices[`${year}-${month}-${d}`] = (22000 + Math.floor(Math.random()*11000));
            }
        }
        for (let m = 3; m <= 5; m++) setPrices(m, 2026);

        function openCalendar(view) {
            currentView = view;
            document.getElementById('calendar-modal').classList.add('active');
            renderCalendars();
        }

        function closeCalendar() {
            document.getElementById('calendar-modal').classList.remove('active');
        }

        function navigateMonth(dir) {
            currentMonth.setMonth(currentMonth.getMonth() + dir);
            renderCalendars();
        }

        function renderCalendars() {
            const grid1 = document.getElementById('calendar-grid-1');
            const grid2 = document.getElementById('calendar-grid-2');

            let month1 = new Date(currentMonth);
            let month2 = new Date(currentMonth);
            month2.setMonth(month2.getMonth() + 1);

            document.getElementById('cal-month-label').textContent = monthNames[month1.getMonth()] + ' ' + month1.getFullYear();

            renderMonthGrid(grid1, month1.getFullYear(), month1.getMonth());
            renderMonthGrid(grid2, month2.getFullYear(), month2.getMonth());
        }

        function renderMonthGrid(grid, year, month) {
            grid.innerHTML = '';

            dayNames.forEach((name, i) => {
                const el = document.createElement('div');
                el.className = 'day-header' + (i >= 5 ? ' weekend' : '');
                el.textContent = name;
                grid.appendChild(el);
            });

            const firstDay = new Date(year, month, 1);
            let startDay = firstDay.getDay();
            startDay = startDay === 0 ? 6 : startDay - 1;

            const daysInMonth = new Date(year, month + 1, 0).getDate();

            for (let i = 0; i < startDay; i++) {
                const el = document.createElement('div');
                el.className = 'day-cell empty';
                grid.appendChild(el);
            }

            for (let d = 1; d <= daysInMonth; d++) {
                const el = document.createElement('div');
                const cellDate = new Date(year, month, d);
                const dayOfWeek = cellDate.getDay();
                const isWeekend = dayOfWeek === 0 || dayOfWeek === 6;
                let cls = 'day-cell' + (isWeekend ? ' weekend-cell' : '');

                const key = `${year}-${month}-${d}`;

                const timeCell = cellDate.getTime();
                const timeCheckin = new Date(checkinDate.getFullYear(), checkinDate.getMonth(), checkinDate.getDate()).getTime();
                const timeCheckout = new Date(checkoutDate.getFullYear(), checkoutDate.getMonth(), checkoutDate.getDate()).getTime();

                if (timeCell === timeCheckin && currentView === 'checkin') {
                    cls += ' selected';
                } else if (timeCell === timeCheckout && currentView === 'checkout') {
                    cls += ' selected';
                } else if (timeCell > timeCheckin && timeCell < timeCheckout) {
                    cls += ' in-range';
                }

                el.className = cls;

                const price = prices[key] || (22000 + Math.floor(Math.random()*11000));

                el.innerHTML = `<span class="day-num">${d}</span><span class="price">${price.toLocaleString()} ₽</span>`;

                el.onclick = () => selectDate(new Date(year, month, d));
                grid.appendChild(el);
            }
        }

        function selectDate(date) {
            if (currentView === 'checkin') {
                checkinDate = date;
                if (checkoutDate <= checkinDate) {
                    checkoutDate = new Date(checkinDate);
                    checkoutDate.setDate(checkoutDate.getDate() + 1);
                }
            } else {
                if (date <= checkinDate) {
                    checkoutDate = new Date(checkinDate);
                    checkoutDate.setDate(checkoutDate.getDate() + 1);
                } else {
                    checkoutDate = date;
                }
            }
            updateDisplay();
            renderCalendars();
        }

        function updateDisplay() {
            document.getElementById('checkin-display').textContent = formatDate(checkinDate);
            document.getElementById('checkout-display').textContent = formatDate(checkoutDate);
        }

        function formatDate(date) {
            const dd = String(date.getDate()).padStart(2, '0');
            const mm = String(date.getMonth() + 1).padStart(2, '0');
            const yyyy = date.getFullYear();
            return `${dd}.${mm}.${yyyy}`;
        }

        function openGuests() {
            document.getElementById('guests-modal').classList.add('active');
            document.getElementById('adults-count').textContent = adults;
            document.getElementById('children-count').textContent = children;
            document.getElementById('age-row').style.display = children > 0 ? 'flex' : 'none';
        }

        function closeGuests() {
            updateGuestsDisplay();
            document.getElementById('guests-modal').classList.remove('active');
        }

        function changeCount(type, delta) {
            if (type === 'adults') {
                adults = Math.max(1, Math.min(10, adults + delta));
                document.getElementById('adults-count').textContent = adults;
            } else {
                children = Math.max(0, Math.min(6, children + delta));
                document.getElementById('children-count').textContent = children;
                document.getElementById('age-row').style.display = children > 0 ? 'flex' : 'none';
            }
        }

        function updateGuestsDisplay() {
            let text = adults + ' ' + pluralize(adults, 'взрослый', 'взрослых', 'взрослых');
            if (children > 0) {
                text += ', ' + children + ' ' + pluralize(children, 'ребёнок', 'ребёнка', 'детей');
            } else {
                text += ', 0 детей';
            }
            document.getElementById('guests-display').textContent = text;
        }

        function pluralize(n, one, few, many) {
            if (n % 10 === 1 && n % 100 !== 11) return one;
            if (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 10 || n % 100 >= 20)) return few;
            return many;
        }

        document.getElementById('calendar-modal').addEventListener('click', function(e) {
            if (e.target === this) closeCalendar();
        });
        document.getElementById('guests-modal').addEventListener('click', function(e) {
            if (e.target === this) closeGuests();
        });

        updateGuestsDisplay();

        document.querySelectorAll('.sub-nav-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.sub-nav-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Карусель номеров со стрелками по середине
        const cardImages = {
            0: [
                "{{ asset('images/nomer_1.png') }}",
                "{{ asset('images/nomer_12.png') }}",
                "{{ asset('images/nomer_1.png') }}"
            ],
            1: [
                "{{ asset('images/nomer_2.png') }}",
                "{{ asset('images/nomer_12.png') }}",
                "{{ asset('images/nomer_2.png') }}"
            ],
            2: [
                "{{ asset('images/nomer_3.png') }}",
                "{{ asset('images/nomer_12.png') }}",
                "{{ asset('images/nomer_3.png') }}"
            ]
        };

        let currentImageIndex = {0: 0, 1: 0, 2: 0};

        function updateCardImage(cardIndex, newIndex) {
            const images = cardImages[cardIndex];
            if (!images) return;

            currentImageIndex[cardIndex] = (newIndex + images.length) % images.length;
            const card = document.querySelectorAll('.room-card')[cardIndex];
            const img = card.querySelector('.room-img');
            const dots = card.querySelectorAll('.room-dot');

            img.src = images[currentImageIndex[cardIndex]];

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentImageIndex[cardIndex]);
            });
        }

        document.querySelectorAll('.prev-card').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const cardIndex = parseInt(btn.dataset.card);
                updateCardImage(cardIndex, currentImageIndex[cardIndex] - 1);
            });
        });

        document.querySelectorAll('.next-card').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const cardIndex = parseInt(btn.dataset.card);
                updateCardImage(cardIndex, currentImageIndex[cardIndex] + 1);
            });
        });

        document.querySelectorAll('.room-dot').forEach((dot) => {
            dot.addEventListener('click', (e) => {
                const dotsContainer = dot.parentElement;
                const card = dotsContainer.closest('.room-card');
                const cardIndex = Array.from(document.querySelectorAll('.room-card')).indexOf(card);
                const dotIndex = Array.from(dotsContainer.children).indexOf(dot);
                updateCardImage(cardIndex, dotIndex);
            });
        });

        const roomsPrev = document.getElementById('roomsPrev');
        const roomsNext = document.getElementById('roomsNext');
        const cards = document.querySelectorAll('.room-card');
        let currentCard = 0;

        function scrollToCard(index) {
            if (index >= 0 && index < cards.length) {
                cards[index].scrollIntoView({ behavior: 'smooth', block: 'center' });
                currentCard = index;
            }
        }

        if (roomsPrev) {
            roomsPrev.addEventListener('click', () => scrollToCard(currentCard - 1));
        }
        if (roomsNext) {
            roomsNext.addEventListener('click', () => scrollToCard(currentCard + 1));
        }
    </script>
@endpush
