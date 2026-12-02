@props(['data' => null])

@php 
    $nextId = $data->firstWhere('done', false)?->id;
@endphp

<div class="flex overflow-x-auto">
    @foreach ($data as $d)
        <div class="relative flex min-w-32 flex-1 flex-col items-center px-2 text-center text-sm">
            @unless ($loop->last)
                <span class="absolute left-1/2 top-3.5 h-0.5 w-full 
                {{ $d->done ?  'bg-green-800' : 'border-b-2 border-dashed border-garis'}}"></span>
            @endunless

            <span class="relative h-7 w-7 flex justify-center items-center rounded-full 
            {{ $d->done ?  'bg-hijau text-white text-md' : ($d->id === $nextId ? 'border-2 border-hijau bg-white' : 'border border-garis bg-white')}}"> @if ($d->done) ✓ @endif</span>
            <div class="flex flex-col justify-center items-center mt-2 font-medium
            {{ $d->done || $d->id === $nextId ? '' : 'text-teks-redup'}}">
                <span>{{ str_replace(':', '.', substr($d->time, 0, 5)) }}</span>
                <span>{{ $d->label }}</span>
                <span class=" text-teks-redup">{{ $d->name }}</span>
                <span>{{ $d->portion }} {{ $d->unit }}</span>
            </div>
        </div>
    @endforeach
</div>