@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Informasi Kelompok Ayam" title="Tambah Kelompok Ayam"/>
    <x-partials.admin.breadcrumb />

    <section data-inventory aria-label="Kelompok" class="rounded-2xl border border-garis bg-white p-[18px]">
        <form action="{{ route('admin.flocks.store') }}" method="post" class="space-y-4 rounded-[10px] border border-garis bg-krem/60 p-4">
            @csrf
            @include('admin.flocks._form')
        </form>
    </section>
@endsection
