@extends('lfm::layout')
@section('content')
    <div class="container-fluid pb-3">
        <div class="bg-body-tertiary border rounded-3 d-flex align-content-start flex-wrap" id="lite-lfm-items">
            @foreach($items as $item)
                @include('lfm::_partials.dir')
            @endforeach
            @foreach($files as $file)
                @include('lfm::_partials.file')
            @endforeach
        </div>
    </div>
    @include('lfm::_partials.ctx-menu')
    @include('lfm::_partials.add-new-item')
@endsection
