@extends('layouts.app')

@section('content')
<h2>Detail Ticket</h2>

<div class="card">
    <div class="card-body">
        <h4>{{ $ticket->title }}</h4>
        <p>{{ $ticket->description }}</p>
        <span class="badge bg-primary">{{ $ticket->status }}</span>
    </div>
</div>

<a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-3">
    Kembali
</a>
@endsection