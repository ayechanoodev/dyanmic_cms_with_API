@if(!is_null($getItems()))
    <div class="grid grid-cols-3">


    @foreach($getItems() as $item)

            <div
                class="flex justify-center items-center w-1/2 rounded-lg text-surface shadow-secondary-1 text-white">
                <div class="relative overflow-hidden bg-cover bg-no-repeat">
                    <img
                        class="rounded-t-lg" style="object-fit: cover; object-position: center;"
                        src="{{asset('storage/'.$item['image'])}}"
                        alt="" />
                </div>
                <div class="p-6">
                    <p class="">
                       {{$item['title']}}
                    </p>
                </div>
            </div>
        @endforeach

    </div>

@endif
