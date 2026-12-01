@extends("layouts.layout")

@section('main')
    <h1><strong>Dibella</strong></h1>
    <h2>Upload a file to get started</h2>

    @if($errors->any())
        @foreach($errors as $error)
            {{ $error }}
        @endforeach
    @endif

    <form method="post" action="{{route('file.store')}}" enctype="multipart/form-data" class="file-form">
        @csrf
        <div class="form-group">
            <label>Upload File</label>
            <input class="input" type="file" accept="image/*,.pdf" name="upload"/>
        </div>

        <div class="form-group">
            <button type="submit">Upload</button>
        </div>
    </form>
@endsection
