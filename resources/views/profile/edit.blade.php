@extends('layouts.panel')

@section('titulo', 'Mi Perfil')

@section('contenido')
<div class="row g-4">
    <div class="col-lg-6">
        @include('profile.partials.update-profile-information-form')
    </div>
    <div class="col-lg-6">
        @include('profile.partials.update-password-form')
    </div>
    <div class="col-lg-6">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection
