@extends('layout.layout')

@section('content')
    <div class="container">
        <h3 class="pb-5">Создание заказа</h3>

        <form action="{{ route('order.store') }}" method="post">
            @csrf

            <div class="mb-3">
                <label for="client_id" class="form-label">Client</label>
                <select name="client_id" class="form-select">
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <input type="hidden" name="status" value="Новый">

            <div id="items"></div>

            <button type="button" class="btn-outline-dark btn" id="addItem">добавить товар</button>

            <button type="submit" class="btn btn-primary">создать заказ</button>
        </form>
    </div>

    <template id="itemsTemplate">
        <div class="item">
            <select class="product-select form-select"></select>

            <div class="d-flex justify-content-between gap-3">
                <div class="">
                    <img src="" alt="" class="product-image">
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
        // передача данных о товаре
        window.products = {!! json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
        window.canEditItems = true
    </script>

    <script src="{{ asset('assets/js/order-items.js') }}"></script>
@endsection
