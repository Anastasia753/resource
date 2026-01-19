@extends('layout.layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between">
            <h3 class="pb-5">Редактирование заказа</h3>
            <a href="{{ route('order.index') }}" class="btn btn-dark h-25">назад</a>
        </div>

        <form action="{{ route('order.update', $order) }}" method="post">
            @csrf
            @method('put')

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" class="form-select">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected($order->status == $status)
                        @if(array_search($status, $statuses) < array_search($order->status, $statuses)) disabled @endif
                        >{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="client_id" class="form-label">Client</label>
                <select name="client_id" class="form-select" @if($order->status !== 'Новый') disabled @endif>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected($order->client_id == $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
                @if($order->status !== 'Новый')
                    <input type="hidden" name="client_id" value="{{ $order->client_id }}">
                @endif
            </div>

            <div id="items"></div>

            @if($order->status == 'Новый')
                <button type="button" class="btn-outline-dark btn" id="addItem">добавить товар</button>
            @endif

            <button type="submit" class="btn btn-primary">{{ $order->status == 'Новый' ? 'сохранить изменения' : 'изменить статус' }}</button>
        </form>
    </div>

    <template id="itemsTemplate">
        <div class="item">
            <select class="product-select form-select mb-3"></select>

            <div class="d-flex justify-content-between gap-3">
                <div class="">
                    <img src="" alt="" class="product-image w-50 h-50">
                </div>

                <div class="">
                    <h5 class="product-name"></h5>
                    <h5 class="units"></h5>
                </div>

                <div class="">
                    <h5>Price</h5>
                    <h5 class="price"></h5>
                </div>

                <div class="">
                    <h5>Count</h5>
                    <input type="number" value="1" min="1" class="count">
                </div>

                <div class="">
                    <h5>Count</h5>
                    <input type="number" value="0" min="0" max="100" class="discount">
                </div>

                <div class="">
                    <h5 class="sum"></h5>
                </div>

                <input type="hidden" class="product-id">
            </div>
        </div>
    </template>

    <script>
        // передача данных о товаров и заказе
        window.products = {!! json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
            window.canEditItems = {!! $order->status == 'Новый' ? 'true' : 'false' !!}
        window.orderItems = {!! json_encode($order->items ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>

    <script src="{{ asset('assets/js/order-items.js') }}"></script>
@endsection
