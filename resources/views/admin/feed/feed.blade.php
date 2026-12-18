@extends('admin.index')

@section('content')
    <x-partials.admin.header header="Manajemen Pakan" title="Detail Pakan"/>
    <x-partials.admin.breadcrumb />

    <!-- @include('admin.feed.sumcard') -->
    @include('admin.feed.inventory')

    <script data-dash="data" type="applicaton/json">{"tanggal": "{{ now('Asia/Jakarta')->format('Y-m-d') }}"}</script>
@endsection