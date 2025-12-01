<!DOCTYPE html>
<html>
    <head>
        <title>@yield('pageTitle')</title>
    </head>
    <body>
        <h1>ONLINE STORY</h1>
        <hr />
        <a href="/home">Home</a> | 

        <!-- Ubah menu navigasi agar dinamis (berubah jika sudah login) -->
        @if(session()->has('author'))
            <a href="/articleForm">Article Form</a> | 
            <a href="/logout">Logout ({{ session('author')->name }})</a>
        @else
            <a href="/authorForm">Register</a> | 
            <a href="/login">Login</a>
        @endif

        <p>
            @yield('content')
        </p>

        <p>
            <hr />
            <small>Copyright &copy {{date('Y')}} Online Story</small>
        </p>
    </body>
</html>