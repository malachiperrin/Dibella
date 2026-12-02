@extends('layouts.layout')

@section('main')
    <h1>Dibella</h1>
    <h2>Upload a file to get started</h2>

    @if ($errors->any())
        <ul class="form-errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form
        method="post"
        action="{{ route('documents.store') }}"
        enctype="multipart/form-data"
        class="file-form"
    >
        @csrf

        <div class="form-group">
            <label for="upload">Upload File</label>
            <input
                class="input"
                type="file"
                id="upload"
                name="upload"
                accept="image/jpeg,image/png,application/pdf"
            >
        </div>

        <div class="form-group">
            <button type="submit">Upload</button>
        </div>
    </form>
@endsection
