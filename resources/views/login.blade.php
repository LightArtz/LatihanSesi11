@extends('master')
@section('pageTitle', 'Login')
@section('content')
    <h2>Login Author</h2>

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif
    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <form action="/loginProcess" method="POST"> 
        @csrf
        Email: <input type="email" name="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
@endsection