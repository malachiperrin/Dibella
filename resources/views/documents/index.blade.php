@extends('layouts.layout')

@section('main')
    <h1>Document</h1>

    <img src="{{ $file_url }}" alt="Uploaded document preview" />

    <ul>
        @foreach($properties as $label => $value)
            <li><strong>{{ $label }}:</strong> {{ $value }}</li>
        @endforeach
    </ul>
@endsection
