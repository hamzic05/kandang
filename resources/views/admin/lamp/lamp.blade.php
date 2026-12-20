@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Manajemen Lampu"  title="Kontrol Lampu"/>
    <x-partials.admin.breadcrumb />

    <div data-page="lamp" class="">
        @include('admin.lamp.sumcard')
    </div>
@endsection
