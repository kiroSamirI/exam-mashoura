    <!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>معهد المشوره كنايس وسط البلد</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'CSAvvaShenouda';
            src: url({{ asset('CSAVVAS0.ttf') }}) format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        
        html {
    font-family: 'CSAvvaShenouda';
}

    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">

                    <img src="http://cd-mashoura.org/images/logo10.png" width="100px" height="50px"/>

                </a>
                @auth('admin')
                <form method="POST" action="{{ route('admin.logout') }}" class="d-flex align-items-center my-2" style="gap: .75rem;">
                    @csrf
                    <span>{{ auth('admin')->user()->username }}</span>
                    <button type="submit" class="btn btn-sm btn-outline-secondary">تسجيل الخروج</button>
                </form>
                @endauth
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="فتح أو إغلاق قائمة التنقل">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->


                      
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4" style="text-align:right">
            @yield('content')
        </main>
    </div>

</body>
</html>
