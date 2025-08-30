@extends('layouts.app')

@push('css')
    <style>
        .principal{
            margin-top: 20px;
        }
    </style>
@endpush

@section('content')
    <div class="container-sm" >
        <h1>Bienvenidos</h1>
        <x-alert2 type="dark">
            <x-slot name="nom">
                <strong>David Bolaños</strong>
            </x-slot>
        </x-alert2>
        <p>
            Ver información
        </p>
    </div>
@endsection
