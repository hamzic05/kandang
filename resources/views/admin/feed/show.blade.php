@php
    use App\Models\Feed;

    $feed = Feed::make(['id' => 1, 'code' => 'FD-STR-01', 'name' => 'Starter Crumble A', 'brand' => 'AgroFeed', 'type' => 'starter', 'protein_percent' => 21.50, 'stock_unit' => '10 kg', 'img' => 'grower-b.jpg', 'description' => 'Pakan fase awal untuk anak unggas dengan kadar protein tinggi.', 'is_active' => true]);
    $data = $feed->only(['code', 'name', 'brand', 'type', 'protein_percent', 'stock_unit', 'description']);

    // dd($feed);
@endphp

@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi lengkap persediaan pakan" title="Detail pakan"/>
    <x-partials.admin.breadcrumb />

    <x-admin.cardv2 :title="$feed->name" icon="fa-wheat-awn">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-3">
            <div class="flex justify-center items-center border border-tinta overflow-hidden rounded-2xl">
                <x-ui.image :src="asset('images/brands/feed/' . $feed->img)" size="lg"></x-ui.image>
            </div>

            <div class="">
                <h3 class="text-lg font-bold text-tinta">Info pakan</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5">
                    @foreach ($data as $col => $value)
                        @if ($col === 'description')
                            <x-ui.info_row :label="$col" :text="$value" class="sm:col-span-2" style="font-weight: 400"/>
                        @else
                            <x-ui.info_row :label="$col" :text="$value"/>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-between gap-3 mt-7">
            <x-ui.a_button route="admin.feed.index" icon="fa-arrow-left" name="Kembali" class="gap-2"/>
            <x-ui.a_button route="admin.feed.edit" :params="$feed->id" icon="fa-pen-to-square" name="Edit pakan" class="gap-2 text-white bg-hijau border border-tinta hover:bg-tinta hover:border-stone-400"/>
        </div>
    </x-admin.cardv2>
@endsection