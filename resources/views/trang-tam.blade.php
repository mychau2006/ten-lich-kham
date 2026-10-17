@extends('layouts.app')

@section('tieu-de', $tieuDe)
@section('active', $active)

@section('noi-dung')
<div class="khung">
    <h2>{{ $tieuDe }}</h2>
    <p class="text-secondary mb-0">Chức năng này đang được hoàn thiện.</p>
</div>
@endsection