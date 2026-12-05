
@extends('admin.layouts.app')

@section('title', 'Tambah Kalender Akademik')

@section('content')
<form action="{{ route('admin.academic-calendar.store') }}" method="POST">
    @csrf
    @include('admin.academic-calendar._form')
</form>
@endsection
