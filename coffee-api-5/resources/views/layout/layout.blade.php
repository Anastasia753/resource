<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kofeman</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.css') }}">
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.js') }}"></script>
</head>
<body>
    <div class="container" style="width: 1024px;">
        <nav class="bg-light pb-2 px-3 mb-5 pt-2">
            <ul class="list-unstyled d-flex gap-3 align-items-center">
                <img src="{{ asset('assets/images/logo.svg') }}" width="70" height="70" alt="logo">
                @auth()
                    <a href="{{ route('statistic') }}" class="text-decoration-none text-dark">Home<li></li></a>

                    <a href="{{ route('profile') }}" class="text-decoration-none text-dark">Profile<li></li></a>
                @if(auth()->user()->role->name == 'admin')
                    <a href="{{ route('product.index') }}" class="text-decoration-none text-dark">Products<li></li></a>
                    <a href="{{ route('user.index') }}" class="text-decoration-none text-dark">Users<li></li></a>
                    @endif
                    <a href="{{ route('client.index') }}" class="text-decoration-none text-dark">Clients<li></li></a>
                    <a href="{{ route('order.index') }}" class="text-decoration-none text-dark">Orders<li></li></a>
                    <a href="{{ route('logout') }}" class="text-decoration-none text-dark">Logout<li></li></a>
                @endauth

                @guest()
                <a href="{{ route('login') }}" class="text-decoration-none text-dark">Login<li></li></a>
                    @endguest
            </ul>
        </nav>

        <main>
            @yield('content')
            @stack('scripts')
        </main>
    </div>
</body>
</html>
