@extends('layout.layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between">
            <h3 class="pb-5">Клиенты</h3>
            <a href="{{ route('client.create') }}" class="btn btn-primary h-25">добавить клиента</a>
        </div>

        @error('message')
        <div class="alert alert-danger">Невозможно удалить клиента, который находится в заказах</div>
        @enderror

        <a href="{{ route('client.import') }}" class="btn btn-outline-primary">загрузить из CSV</a>

        <table class="table table-hover table-striped">
            <thead>
            <tr>
                <td>ФИО</td>
                <td>Email</td>
                <td>Адрес доставки</td>
                <td>Контактный номер</td>
                <td>Пометка</td>
                <td>Actions</td>
            </tr>
            </thead>
            <tbody>
            @foreach($clients as $client)
                <tr>
                    <td>{{ $client->name }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->address }}</td>
                    <td>{{ $client->phone }}</td>
                    <td>{{ $client->remark }}</td>
                    <td>
                        <div class="d-flex gap-3">
                            <a href="{{ route('client.edit', $client) }}" class="btn btn-success">edit</a>
                            <a href="{{ route('client.destroy', $client) }}" class="btn btn-danger">delete</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
