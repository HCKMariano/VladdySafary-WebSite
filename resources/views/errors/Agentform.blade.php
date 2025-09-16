@if ($errors->any())
    <div class="px-2 py-1 text-xs rounded-full text-red-800">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
