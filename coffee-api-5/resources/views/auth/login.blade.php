@extends('layout.layout')

@section('content')
    <div class="container" style="width: 500px">
        <h1 class="text-center pb-5">Authentication</h1>

        @error('status')
        <div class="alert alert-danger">Wrong Login or Password</div>
        @enderror

        <form action="{{ route('login.send') }}" method="post">
            @csrf

            <div class="mb-3">
                <label for="login" class="form-label">Login</label>
                <input type="text" name="login" id="login" class="form-control @error('login') is-invalid @enderror" placeholder="Enter login..." value="{{ old('login') }}">
                @error('login')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password...">
                @error('password')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">войти</button>
        </form>
    </div>
@endsection
