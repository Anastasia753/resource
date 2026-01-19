@extends('layout.layout')

@section('content')
    <div class="container">
        <h1 class="pb-5">Импорт клиентов</h1>

        @if($errors->any())
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('client.import.form') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="csv_file" class="form-label">File</label>
                <input type="file" name="csv_file" id="csv_file" class="form-control @error('csv_file') is-invalid @enderror">
                @error('csv_file')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">импортировать</button>
        </form>
    </div>
@endsection
