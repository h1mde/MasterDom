<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{route('main')}}">МастерДом</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{Route::currentRouteName() == 'main' ? 'active' : ''}}"
                       href="{{route('main')}}">Главная</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{Route::currentRouteName() == 'contacts' ? 'active' : ''}}"
                       href="{{route('contacts')}}">Контакты</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{Route::currentRouteName() == 'contractors' ? 'active' : ''}}"
                       href="{{route('contractors')}}">Исполнители</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{Route::currentRouteName() == 'services' ? 'active' : ''}}"
                       href="{{route('services')}}">Услуги</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{Route::currentRouteName() == 'howItWorks' ? 'active' : ''}}"
                       href="{{route('howItWorks')}}">Как это работает</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
