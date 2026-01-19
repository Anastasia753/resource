@extends('layout.layout')

@section('content')
    <div class="container" >
        <h1 class="pb-5">Добавить доп атрибут</h1>

        <form action="{{ route('product.attribute.store', $product) }}" method="post">
            @csrf

            <div id="attributesWrapper">
                @php
                $oldAttributes = old('attributes', $productAttributes->map(function ($a) {
                    return ['attribute_id' => $a->attribute_id, 'value' => $a->value];
                })->toArray());
                @endphp

                @forelse($oldAttributes as $i => $item)
                    <div class="attribute-row">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Атрибут</label>
                                <select name="attributes[{{$i}}][id]" class="form-select attribute-select @error('attributes.' . $i . '.id') is-invalid @enderror">
                                    @foreach($attributes as $attribute)
                                        <option value="{{ $attribute->id }}" @selected($attribute->id == $item['attribute_id'])>
                                            {{ $attribute->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('attributes.' . $i . '.id')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Значение</label>
                                <input type="text" name="attributes[{{$i}}][value]" class="form-control @error('attributes.' . $i . '.value') is-invalid @enderror" value="{{ $item['value'] }}">
                                @error('attributes.' . $i . '.value')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="attribute-row">
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Атрибут</label>
                                <select name="attributes[0][id]" class="form-select attribute-select">
                                    @foreach($attributes as $attribute)
                                        <option value="{{ $attribute->id }}">
                                            {{ $attribute->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Значение</label>
                                <input type="text" name="attributes[0][value]" class="form-control">
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <button type="button" id="addAttribute" class="btn btn-dark">добавить атрибут</button>

            <button type="submit" class="btn btn-primary">сохранить</button>
        </form>
    </div>

    <script>
        window.availableAttributesOptions = `@foreach($attributes as $attribute)
        <option value="{{ $attribute->id }}">{{ $attribute->name }}</option>
        @endforeach`
    </script>

    <script src="{{ asset('assets/js/product-attributes.js') }}"></script>
@endsection
