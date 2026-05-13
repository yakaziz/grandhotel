<header class="header">
    <div class="header-left">
        <button class="btn-book-top">ЗАБРОНИРОВАТЬ</button>
        <button class="btn-login">
            <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
            <a class="login_1" href="{{ url('/login') }}">Войти</a>
        </button>
    </div>

    <div class="header-center">
        <div class="logo">GRAND HOTEL</div>
        <ul class="nav-links">
            <li><a href="{{ url('/comfort') }}">Номера</a></li>
            <li><a href="{{ url('/contacts') }}">Контакты</a></li>
        </ul>
    </div>

    <div class="header-right">
        <div class="header-phone">
            <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.58.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.58 1 1 0 01-.24 1.01l-2.2 2.2z"/></svg>
            +7 913 818 21-00
        </div>
        <button class="header-year">2026</button>
    </div>
</header>

