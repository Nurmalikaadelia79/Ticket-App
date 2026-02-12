@extends('layouts.app')

@section('content')
<h2>Edit Ticket</h2>

<form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" 
               value="{{ $ticket->title }}" 
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $ticket->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="open" {{ $ticket->status == 'open' ? 'selected' : '' }}>Open</option>
            <option value="process" {{ $ticket->status == 'process' ? 'selected' : '' }}>Process</option>
            <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
        </select>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection