<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <style>
            body 
            { 
                background: #f5f6f7; 
                font-family: Arial, sans-serif; 
            }
            nav 
            { 
                background: #1877f2; 
                color: white; 
                padding: 10px; 
            }
            nav a 
            { 
                color: white; 
                margin-right: 15px; 
                text-decoration: none; 
                font-weight: 600; 
            }
            .container
            {
                padding:10px 0;
            }      
            .page nav
            {
                background-color:transparent;
            }     
        </style>
        @yield('head')
    </head>
    <body class="font-sans antialiased">
       <nav>
        <div class="container d-flex justify-content-between align-items-center">
            <div class='d-flex align-items-center'>
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            <div class='d-flex align-items-center'>
                @auth
                    <span class='d-inline-block p-1' >{{ Auth::user()->name }}</span> |
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm" style="color:white; text-decoration:none;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
    </body>
</html>
