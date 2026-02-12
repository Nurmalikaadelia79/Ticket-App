@extends('layouts.app')

@section('content')
<h2>Buat Ticket</h2>

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="open">Open</option>
            <option value="process">Process</option>
            <option value="closed">Closed</option>
        </select>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection