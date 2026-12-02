@extends('layouts.layout')

@section('main')
    <section class='viewer-grid'>


        <div class="viewer">
            <h1 class="viewer-title">{{ $document->original_name }}</h1>

            <div class="preview-frame" id="preview-frame">
                <img src="{{ $file_url }}" alt="Preview of {{ $document->original_name }}">
                <div class="lamination-overlay"></div>
            </div>

            <ul class="property-list">
                @foreach($properties as $label => $value)
                    <li>
                        <span class="property-label">{{ $label }}</span>
                        <span class="property-value">{{ $value }}</span>
                    </li>
                @endforeach
            </ul>

            <a class="back-link" href="{{ route('documents.create') }}">Upload another file</a>
        </div>


        <aside class="options-panel">
            <span class="options-title">File Options</span>

            <form method="post" action="{{ route('documents.options', $document) }}">
                @csrf

                <div class="form-group">
                    <label>Color mode</label>
                    <label class="radio-option">
                        <input type="radio" name="color_mode" value="color" checked>
                        Color
                    </label>
                    <label class="radio-option">
                        <input type="radio" name="color_mode" value="bw">
                        Black & White
                    </label>
                </div>




                <div class="form-group">
                    <label for="lamination">Finishing</label>
                    <select id="lamination" name="lamination">
                        <option value="none">None</option>
                        <option value="glossy">Glossy</option>
                        <option value="matte">Matte</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input class="input" id="quantity" type="number"
                        name="quantity" min="1" value="1">
                </div>

                <button type="submit">Apply options</button>
            </form>
        </aside>

    </section>
@endsection
