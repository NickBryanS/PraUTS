@extends('layout')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p>Belum punya akun? <a href="/register">Register di sini</a></p>
@endsection
