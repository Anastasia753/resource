@extends('layout.layout')

@section('content')
    <div class="container">
        <h1 class="text-center pb-5">Profile</h1>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h5>ФИО</h5>
                <p>{{ $user->first_name }} {{ $user->last_name }} {{ $user->patronymic }}</p>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <h5>Email</h5>
                <p>{{ $user->email }}</p>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <h5>Login</h5>
                <p>{{ $user->login }}</p>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <h5>Тип аккаунта</h5>
                <p class="bg-success p-1 text-white rounded-1 px-3">{{ $user->role->name }}</p>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <h5>Пароль</h5>
                <button type="button" id="toggleBtn" class="btn btn-primary">изменить</button>
            </div>
        </div>

        @if(session('password_error'))
            <div class="alert alert-danger mt-4">{{ session('password_error') }}</div>
        @endif

        @if(session('success'))
            <div class="alert alert-success mt-4">{{ session('success') }}</div>
        @endif

        <div class="@if($errors->any() && !session('password_error') && !request('success')) @else d-none @endif mt-5" id="cardForm">
            <form action="{{ route('reset.password') }}" method="post">
                @csrf

                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" placeholder="Enter current password...">
                    @error('current_password')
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

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Password Confirmation</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Enter password confirmation...">
                </div>

                <button type="submit" class="btn btn-primary w-100">изменить</button>
            </form>
        </div>

    </div>

    <script>
        // открытие|закрытие формы
        window.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('toggleBtn')
            const formCard = document.getElementById('cardForm')

            btn.addEventListener('click', function () {
                formCard.classList.toggle('d-none')
            })
        })
    </script>
@endsection
