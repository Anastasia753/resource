@extends('layout.layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between">
            <h3 class="pb-5">Заказы</h3>
            <a href="{{ route('order.create') }}" class="btn btn-primary h-25">новый заказ</a>
        </div>

        <form method="GET" class="mb-4 d-flex justify-content-between gap-3 align-items-end">
            <div class="">
                <label class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="Новый" {{ request('status') == 'Новый' ? 'selected' : '' }}>Новый</option>
                    <option value="Отгрузка" {{ request('status') == 'Отгрузка' ? 'selected' : '' }}>Отгрузка</option>
                    <option value="Доставка" {{ request('status') == 'Доставка' ? 'selected' : '' }}>Доставка</option>
                    <option value="Выдан" {{ request('status') == 'Выдан' ? 'selected' : '' }}>Выдан</option>
                    <option value="Отменен" {{ request('status') == 'Отменен' ? 'selected' : '' }}>Отменен</option>
                </select>
            </div>

            <div class="">
                <select name="user_id" class="form-select">
                    <option value="">-- User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ request('user_id') == $user->id ? 'selected' : ''}}>
                            {{ $user->first_name }} {{ $user->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="">
                <label class="form-label">-- Client --</label>
                <select name="client_id" class="form-select">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ request('client_id') == $client->id ? 'selected' : ''}}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="date" name="created_from" class="form-control" placeholder="Created from" value="{{ request('created_from') }}">
            </div>

            <div class="col-md-2">
                <input type="date" name="created_to" class="form-control" placeholder="Created to" value="{{ request('created_to') }}">
            </div>

            <button type="submit" class="btn btn-primary">filter</button>
            <a href="{{ route('order.index') }}" class="btn btn-dark">reset</a>
        </form>

        <table class="table table-hover table-striped">
            <thead>
            <tr>
                <td>Номер заказа</td>
                <td>Клиент</td>
                <td>Пользователь</td>
                <td>Общая сумма</td>
                <td>Статус</td>
                <td>Дата создания</td>
                <td>Дата отгрузки</td>
                <td>Actions</td>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_id }}</td>
                    <td>{{ $order->client->name }}</td>
                    <td>{{ $order->user->first_name }} {{ $order->user->last_name }}</td>
                    <td>{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->created_at }}</td>
                    <td>{{ $order->shipped_at ?? '-' }}</td>
                    <td>
                        <div class="d-flex gap-3">
                            <a href="{{ route('order.edit', $order) }}" class="btn btn-success">edit</a>
                            <a href="{{ route('order.destroy', $order) }}" class="btn btn-danger">delete</a>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <script>
        // анимация для секции фильтров и таблицы
        window.addEventListener('DOMContentLoaded', function () {
            const stats = document.querySelector('.mb-4')
            const tableRows = document.querySelectorAll('tbody tr')

            if (stats) {
                stats.style.opacity = '0'
                stats.style.transform = 'translateY(20px)'

                setTimeout(() => {
                    stats.style.transition = 'opacity 0.6s ease, transform 0.6s ease'
                    stats.style.opacity = '1'
                    stats.style.transform = 'translateY(0)'
                }, 200)
            }

            tableRows.forEach((row, index) => {
                row.style.opacity = '0'
                row.style.transform = 'translateX(-20px)'

                setTimeout(() => {
                    row.style.transition = `opacity 0.4s ease ${index * 0.1}s, transform 0.4s ease ${index * 0.1}s`
                    row.style.opacity = '1'
                    row.style.transform = 'translateX(0)'
                }, 300 + index * 50)
            })
        })
    </script>
@endsection
