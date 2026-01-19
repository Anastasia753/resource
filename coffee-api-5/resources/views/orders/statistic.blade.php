@extends('layout.layout')

@section('content')
    <div class="container">
        <h2 class="pb-5">Статистика за последние 3 дня</h2>

        <h4>Общее количество созданных заказов: {{ $totalOrders }}</h4>
        <h4>Общая сумма по всем заказам: {{ number_format($totalAmount, 2) }}</h4>

        <table class="table table-hover table-striped">
            <thead>
            <tr>
                <td>Пользователь</td>
                <td>Общее количество</td>
                <td>Общая сумма</td>
            </tr>
            </thead>
            <tbody>
            @foreach($ordersByUser as $order)
                <tr>
                    <td>{{ $order['user']->first_name }} {{ $order['user']->last_name }}</td>
                    <td>{{ $order['count'] }}</td>
                    <td>{{ number_format($order['sum'], 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
