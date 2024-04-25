<div>

    @if(count($getItems()) > 0)
    <h4>{{$getLabel()}}</h4>

    <div class="p-6">
        <ul>
            @foreach($getItems() as $term => $description)
                <li class='list-disc'>{{ $description }}</li>
            @endforeach

        </ul>
    </div>

    @endif

        {{ $getChildComponentContainer() }}
</div>
