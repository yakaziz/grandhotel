@extends('layouts.app')

@section('title', 'Личный кабинет - Grand Hotel')

@section('content')

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <section class="login_hotel">
        <div class="breadcrumb">
            <a href="{{ url('/') }}" class="breadcrumb-link">Главная</a>
            <span class="breadcrumb-separator">/</span>
            <span class="breadcrumb-current">Личный кабинет</span>
        </div>

        <h1 class="page-title">Личный кабинет</h1>

        <div class="login-container">
            <h2 class="login-title" id="formTitle">Вход</h2>

            <!-- Tabs -->
            <div class="login-tabs" id="loginTabs">
                <button class="tab-btn active" data-tab="email">Почта</button>
                <button class="tab-btn" data-tab="phone">Телефон</button>
            </div>

            <!-- Email Form -->
            <form class="login-form" id="email-form">
                <div class="form-group">
                    <input type="email" class="form-input" placeholder="Электронная почта" required>
                </div>

                <div class="form-group">
                    <input type="password" class="form-input" placeholder="Пароль" required>
                </div>

                <div class="form-links">
                    <a href="#" class="form-link" id="showRegisterForm">Зарегистрироваться</a>
                    <a href="#" class="form-link">Забыли пароль?</a>
                </div>

                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" class="checkbox" required>
                        <span class="checkbox-text">
                        Я даю <a href="#" class="link-inline">согласие на обработку персональных данных</a> и подтверждаю ознакомление с <a href="#" class="link-inline">правилами онлайн-бронирования</a> и <a href="#" class="link-inline">политики конфиденциальности</a>
                    </span>
                    </label>
                </div>

                <button type="submit" class="btn-submit-login">Войти</button>

                <div class="form-footer">
                    <a href="#" class="footer-link" id="showBookingForm">Войти по номеру бронирования</a>
                </div>
            </form>

            <!-- Phone Form (hidden by default) -->
            <form class="login-form hidden" id="phone-form">
                <div class="form-group">
                    <input type="tel" class="form-input" placeholder="Номер телефона" required>
                </div>

                <div class="form-group">
                    <input type="password" class="form-input" placeholder="Пароль" required>
                </div>

                <div class="form-links">
                    <a href="#" class="form-link" id="showRegisterFormPhone">Зарегистрироваться</a>
                    <a href="#" class="form-link">Забыли пароль?</a>
                </div>

                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" class="checkbox" required>
                        <span class="checkbox-text">
                        Я даю <a href="#" class="link-inline">согласие на обработку персональных данных</a> и подтверждаю ознакомление с <a href="#" class="link-inline">правилами онлайн-бронирования</a> и <a href="#" class="link-inline">политики конфиденциальности</a>
                    </span>
                    </label>
                </div>

                <button type="submit" class="btn-submit-login">Войти</button>

                <div class="form-footer">
                    <a href="#" class="footer-link" id="showBookingFormPhone">Войти по номеру бронирования</a>
                </div>
            </form>

            <!-- Booking Number Form (hidden by default) -->
            <form class="login-form hidden" id="booking-form">
                <div class="form-group">
                    <input type="text" class="form-input" placeholder="Номер бронирования" required>
                </div>

                <div class="form-group">
                    <input type="text" class="form-input" placeholder="Код доступа" required>
                </div>

                <p class="booking-info">
                    Код доступа указан в письме с подтверждением бронирования в разделе "Управление бронированием".
                </p>

                <button type="submit" class="btn-submit-booking">ВОЙТИ</button>

                <div class="form-footer-links">
                    <a href="#" class="footer-link" id="showLoginForm">Войти по логину и паролю</a>
                    <a href="#" class="footer-link" id="showRegisterFromBooking">Зарегистрироваться</a>
                </div>
            </form>

            <!-- Registration Form (hidden by default) -->
            <form class="login-form hidden" id="register-form">
                <div class="form-row">
                    <div class="form-group half">
                        <input type="text" class="form-input" placeholder="Имя" required>
                    </div>
                    <div class="form-group half">
                        <input type="text" class="form-input" placeholder="Фамилия" required>
                    </div>
                </div>

                <div class="form-group">
                    <input type="tel" class="form-input" placeholder="+7" required>
                </div>

                <div class="form-group">
                    <input type="email" class="form-input" placeholder="Электронная почта" required>
                </div>

                <div class="form-group">
                    <input type="password" class="form-input" placeholder="Пароль" required>
                </div>

                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" class="checkbox" required>
                        <span class="checkbox-text">
                        Я даю <a href="#" class="link-inline">согласие на обработку персональных данных</a> и подтверждаю ознакомление с <a href="#" class="link-inline">правилами онлайн-бронирования</a> и <a href="#" class="link-inline">политики конфиденциальности</a>
                    </span>
                    </label>
                </div>

                <button type="submit" class="btn-submit-login">Зарегистрироваться</button>

                <div class="form-footer-links">
                    <a href="#" class="footer-link" id="showBookingFromRegister">Войти по номеру бронирования</a>
                </div>

                <div class="divider">
                    <span>или продолжить через</span>
                </div>

                <div class="form-footer">
                    <a href="#" class="footer-link" id="showLoginFromRegister">Есть аккаунт? Войти</a>
                </div>
            </form>
        </div>
    </section>

    <script>
        // Tab switching
        const tabBtns = document.querySelectorAll('.tab-btn');
        const emailForm = document.getElementById('email-form');
        const phoneForm = document.getElementById('phone-form');
        const bookingForm = document.getElementById('booking-form');
        const registerForm = document.getElementById('register-form');
        const loginTabs = document.getElementById('loginTabs');
        const formTitle = document.getElementById('formTitle');

        // Кнопки для показа формы бронирования
        const showBookingFormEmail = document.getElementById('showBookingForm');
        const showBookingFormPhone = document.getElementById('showBookingFormPhone');
        const showBookingFromRegister = document.getElementById('showBookingFromRegister');

        // Кнопки для показа формы регистрации
        const showRegisterFormEmail = document.getElementById('showRegisterForm');
        const showRegisterFormPhone = document.getElementById('showRegisterFormPhone');
        const showRegisterFromBooking = document.getElementById('showRegisterFromBooking');

        // Кнопки для показа формы входа
        const showLoginForm = document.getElementById('showLoginForm');
        const showLoginFromRegister = document.getElementById('showLoginFromRegister');

        // Switch between email and phone tabs
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                if (btn.dataset.tab === 'email') {
                    emailForm.classList.remove('hidden');
                    phoneForm.classList.add('hidden');
                } else {
                    emailForm.classList.add('hidden');
                    phoneForm.classList.remove('hidden');
                }
            });
        });

        // Show booking form
        function showBookingNumberForm() {
            emailForm.classList.add('hidden');
            phoneForm.classList.add('hidden');
            bookingForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
            loginTabs.classList.add('hidden');
            formTitle.textContent = 'Вход';
        }

        // Show registration form
        function showRegistrationForm() {
            emailForm.classList.add('hidden');
            phoneForm.classList.add('hidden');
            bookingForm.classList.add('hidden');
            registerForm.classList.remove('hidden');
            loginTabs.classList.add('hidden');
            formTitle.textContent = 'Создание аккаунта';
        }

        // Show login form
        function showLoginForms() {
            bookingForm.classList.add('hidden');
            registerForm.classList.add('hidden');
            loginTabs.classList.remove('hidden');
            formTitle.textContent = 'Вход';

            const activeTab = document.querySelector('.tab-btn.active');
            if (activeTab && activeTab.dataset.tab === 'email') {
                emailForm.classList.remove('hidden');
                phoneForm.classList.add('hidden');
            } else {
                emailForm.classList.add('hidden');
                phoneForm.classList.remove('hidden');
            }
        }

        // Event listeners for booking form
        if (showBookingFormEmail) {
            showBookingFormEmail.addEventListener('click', (e) => {
                e.preventDefault();
                showBookingNumberForm();
            });
        }

        if (showBookingFormPhone) {
            showBookingFormPhone.addEventListener('click', (e) => {
                e.preventDefault();
                showBookingNumberForm();
            });
        }

        if (showBookingFromRegister) {
            showBookingFromRegister.addEventListener('click', (e) => {
                e.preventDefault();
                showBookingNumberForm();
            });
        }

        // Event listeners for registration form
        if (showRegisterFormEmail) {
            showRegisterFormEmail.addEventListener('click', (e) => {
                e.preventDefault();
                showRegistrationForm();
            });
        }

        if (showRegisterFormPhone) {
            showRegisterFormPhone.addEventListener('click', (e) => {
                e.preventDefault();
                showRegistrationForm();
            });
        }

        if (showRegisterFromBooking) {
            showRegisterFromBooking.addEventListener('click', (e) => {
                e.preventDefault();
                showRegistrationForm();
            });
        }

        // Event listeners for login form
        if (showLoginForm) {
            showLoginForm.addEventListener('click', (e) => {
                e.preventDefault();
                showLoginForms();
            });
        }

        if (showLoginFromRegister) {
            showLoginFromRegister.addEventListener('click', (e) => {
                e.preventDefault();
                showLoginForms();
            });
        }
    </script>

@endsection
