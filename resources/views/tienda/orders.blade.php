@extends('layouts.app')

@section('title', 'Mis compras')

@section('content')
<div class="container my-5">
    <h2 class="section-title mb-4">Mis compras</h2>

    <div id="orders-guest" class="empty-state d-none">
        <i class="bi bi-lock fs-1 d-block mb-2"></i>
        Debe iniciar sesión para ver su historial de compras.
        <div class="mt-3">
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#modalLogin">Iniciar sesión</button>
        </div>
    </div>

    <div id="orders-list" class="d-flex flex-column gap-3"></div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/orders.js') }}"></script>
@endpush
