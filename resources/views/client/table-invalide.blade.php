@extends('layouts.client')

@section('title', $titre ?? 'Table invalide')

@section('content')
    <div class="container py-5">
        <div class="p-4 rounded-3 border">
            <h1 class="h4 fw-bold mb-2">{{ $titre ?? 'Table invalide' }}</h1>
            <p class="mb-0">{{ $message ?? 'Veuillez scanner le QR code posé sur votre table.' }}</p>
        </div>
    </div>
@endsection