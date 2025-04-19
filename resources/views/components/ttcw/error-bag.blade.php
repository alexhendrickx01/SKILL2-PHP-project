@if ($errors->any())
    <x-ttcw.alert type="danger">
        <x-ttcw.list>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </x-ttcw.list>
    </x-ttcw.alert>
@endif
