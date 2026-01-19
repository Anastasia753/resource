@extends('layout.layout')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between">
            <h3 class="pb-5">Товары</h3>
            <a href="{{ route('product.create') }}" class="btn btn-primary h-25">добавить товар</a>
        </div>

        @error('message')
        <div class="alert alert-danger">Невозможно удалить товар, который находится в заказах</div>
        @enderror

        <a href="{{ route('product.import') }}" class="btn btn-outline-primary">загрузить товары из CSV</a>

        <table class="table table-hover table-striped">
            <thead>
            <tr>
                <td>Наименование</td>
                <td>Производитель</td>
                <td>Стоимость</td>
                <td>Единица измерения</td>
                <td>Actions</td>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->manufacture }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->units }}</td>
                    <td>
                    <div class="d-flex gap-3">
                        <a href="{{ route('product.attribute.create', $product) }}" class="btn btn-outline-primary">добавить доп. характеристику</a>
                        <a href="{{ route('product.edit', $product) }}" class="btn btn-success">edit</a>
                        <a href="{{ route('product.destroy', $product) }}" class="btn btn-danger">delete</a>
                    </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
