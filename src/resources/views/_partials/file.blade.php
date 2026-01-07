<div class="lite-lfm-item mr-2 selectable" data-path="/{{$file['path']}}" data-name="{{$file['name']}}" data-downloadUrl="{{\Illuminate\Support\Facades\Storage::temporaryUrl($file['path'], now()->addMinutes(30))}}" data-size="{{$file['capacity']}}" data-type="{{$file['extension']}}">
    <div class="lite-lfm-icon">
        @include('lfm::_partials.file-icon')
    </div>
    <div class="lite-lfm-item-title" title="{{$file['name']}}">{{Str::limit($file['name'], 12)}}</div>
</div>
