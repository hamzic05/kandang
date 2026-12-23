@extends('admin.index')

@section('content')
    <x-partials.admin.header>
        <x-slot:page_header>Informasi Kelompok Ayam</x-slot:page_header>
        <x-slot:page_title>Ubah Kelompok</x-slot:page_title>
    </x-partials.admin.header>
    <x-partials.admin.breadcrumb />

    <section data-inventory aria-label="Kelompok" class="rounded-2xl border border-garis bg-white p-[18px]">
        <form action="{{ route('admin.flocks.update', $flock) }}" method="post" class="space-y-4 rounded-[10px] border border-garis bg-krem/60 p-4">
            @csrf
            @method('PUT')
            @include('admin.flocks._form')
        </form>
    </section>
@endsection
