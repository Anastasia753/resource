@extends('layout.layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between">
            <h3 class="pb-5">Пользователи</h3>
            <a href="{{ route('user.create') }}" class="btn btn-primary h-25">добавить пользователя</a>
        </div>

        <table class="table table-hover table-striped">
            <thead>
            <tr>
                <td>ФИО</td>
                <td>Email</td>
                <td>Login</td>
                <td>Actions</td>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->first_name }} {{ $user->last_name }} {{ $user->patronymic }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->login }}</td>
                    <td>
                        <div class="d-flex gap-3">
                            <a href="{{ route('user.edit', $user) }}" class="btn btn-success">edit</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
