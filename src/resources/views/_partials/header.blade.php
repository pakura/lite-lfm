<header class="py-3 mb-3 border-bottom">
    <div class="container-fluid d-grid gap-3 align-items-cente d-flex" >
        @if(count(config('lite-lfm.disks')) > 1)
            <div class="dropdown">
                <a href="#" class=" align-items-center col-lg-4 mb-2 mb-lg-0 link-body-emphasis text-decoration-none dropdown-toggle"
                   id="dropdownDiskButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#2C3A47" class="bi bi-floppy2" viewBox="0 0 16 16">
                        <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v3.5A1.5 1.5 0 0 1 11.5 6h-7A1.5 1.5 0 0 1 3 4.5V1H1.5a.5.5 0 0 0-.5.5m9.5-.5a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5z"/>
                    </svg>
                </a>
                <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownDiskButton">
                    @foreach(config('lite-lfm.disks') as $index => $disk)
                        <li>
                            <a class="dropdown-item @if(!request()->has('disk') && $index == 0) active @endif @if(request()->get('disk') == $disk) active @endif "
                               href="{{route('lite-lfm.index', ['disk' => $disk])}}" aria-current="page">{{ucfirst($disk)}}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('lfm::_partials.breadcrumbs')
    </div>
</header>
