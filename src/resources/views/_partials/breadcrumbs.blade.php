<ul class="collapsed">
    @php $contactPath = ''; @endphp
    @foreach(explode('/', request()->has('path') ? request()->get('path') : config('lite-lfm.default_path')) as $index => $path)
        @php($contactPath .= '/' . $path)
        <li><a href="{{route('lite-lfm.index', [
                    'disk' => request()->has('disk') ? request()->get('disk') : config('lite-lfm.default_disk'),
                    'path' => $contactPath,
                ])}}">
                @if ($index === 0)
                <i class="bi bi-house-door-fill"></i>
                @else
                {{Str::limit($path, 100)}}
                @endif
            </a>
        </li>
    @endforeach
</ul>
