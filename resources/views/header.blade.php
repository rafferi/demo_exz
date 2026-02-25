<header class="header">
    <div class="container header-container">
        <a href="{{ route('home') }}" class="logo">Учебный портал</a>
        <nav class="nav">
            <ul class="nav-list">
                @auth
                    <li><a href="{{ route('applications.index') }}" class="nav-link">Мои заявки</a></li>
                    <li><a href="{{ route('applications.create') }}" class="nav-link">Новая заявка</a></li>
                    @if(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.applications') }}" class="nav-link">Админ панель</a></li>
                    @endif
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="nav-link logout-btn">Выход</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="nav-link">Вход</a></li>
                    <li><a href="{{ route('register') }}" class="nav-link">Регистрация</a></li>
                @endauth
            </ul>
        </nav>
    </div>
</header>
