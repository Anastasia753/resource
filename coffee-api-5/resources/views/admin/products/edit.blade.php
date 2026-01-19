@extends('layout.layout')

@section('content')
    <div class="container">
        <h1 class="pb-5">Редактировать товар {{ $product->name }}</h1>


        <form action="{{ route('product.update', $product) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="d-flex justify-content-between gap-3">
                <div class="mb-3 w-100">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" disabled class="form-control @error('name') is-invalid @enderror" placeholder="Enter name..." value="{{ $product->name }}">
                    @error('name')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 w-100">
                    <label for="manufacture" class="form-label">Manufacture</label>
                    <input type="text" name="manufacture" id="manufacture" class="form-control @error('manufacture') is-invalid @enderror" placeholder="Enter manufacture..." value="{{ $product->manufacture }}">
                    @error('manufacture')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="text" name="price" id="price" class="form-control @error('price') is-invalid @enderror" placeholder="Enter price..." value="{{ number_format($product->price, 2) }}">
                @error('price')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">
                    {{ $product->description }}
                </textarea>
                @error('description')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description_all" class="form-label">Description All</label>
                <textarea name="description_all" id="description_all" class="form-control @error('description_all') is-invalid @enderror">
                    {{ $product->description_all }}
                </textarea>
                @error('description_all')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="units" class="form-label">Units</label>
                <select name="units" id="units" class="@error('units') is-invalid @enderror form-select" disabled>
                    @foreach(['кг','гр','л','мл','шт'] as $unit)
                        <option value="{{ $unit }}" {{ $product->units == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                    @endforeach
                </select>
                @error('units')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                @error('image')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">сохранить</button>
        </form>
    </div>
@endsection
