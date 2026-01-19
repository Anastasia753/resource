@extends('layout.layout')

@section('content')
    <div class="container">
        <h3 class="pb-5">Редактировать пользователя</h3>

        <form action="{{ route('user.update', $user) }}" method="post">
            @csrf
            @method('put')

            <div class="d-flex justify-content-between gap-3">
                <div class="mb-3 w-100">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="Enter first name..." value="{{ $user->first_name }}">
                    @error('first_name')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 w-100">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Enter last name..." value="{{ $user->last_name }}">
                    @error('last_name')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="patronymic" class="form-label">Patronymic</label>
                <input type="text" name="patronymic" id="patronymic" class="form-control @error('patronymic') is-invalid @enderror" placeholder="Enter patronymic..." value="{{ $user->patronymic }}">
                @error('patronymic')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between gap-3">
                <div class="mb-3 w-100">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email..." value="{{ $user->email }}">
                    @error('email')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 w-100">
                    <label for="login" class="form-label">Login</label>
                    <input type="text" name="login" id="login" class="form-control @error('login') is-invalid @enderror" placeholder="Enter login..." value="{{ $user->login }}">
                    @error('login')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password...">
                @error('password')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label">Role</label>
                <select name="role_id" id="role_id" class="@error('role_id') is-invalid @enderror form-select">
                    <option value="1" {{ $user->role_id == 1 ? 'selected' : '' }}>Администратор</option>
                    <option value="2" {{ $user->role_id == 2 ? 'selected' : '' }}>Менеджер</option>
                </select>
                @error('role_id')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">сохранить</button>
        </form>
    </div>
@endsection
