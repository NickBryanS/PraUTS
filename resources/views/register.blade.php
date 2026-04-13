@extends('layout')

@section('title', 'Register')

@section('content')
    <h2>Register</h2>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf
        <label>Nama:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Konfirmasi Password:</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit" class="btn btn-primary">Register</button>
    </form>

    <p>Sudah punya akun? <a href="/login">Login di sini</a></p>
@endsection
