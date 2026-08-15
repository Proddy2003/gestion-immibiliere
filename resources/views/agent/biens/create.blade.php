@extends('layouts.dashboard')
@section('title', 'Ajouter un bien')

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('agent.biens.index') }}"
           class="btn rounded-3 p-0 d-flex align-items-center justify-content-center flex-shrink-0"
           style="background:#f3f4f6;border:none;color:#374151;width:36px;height:36px">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.4rem;letter-spacing:-.02em;color:#1f2937">Ajouter un bien</h1>
            <p class="text-muted mb-0" style="font-size:.875rem">Remplissez les informations du nouveau bien</p>
        </div>
    </div>

    <form action="{{ route('agent.biens.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('agent.biens._form', ['isAgent' => true])
    </form>
@endsection
