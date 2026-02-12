@extends('layouts.app')

@section('content')
<h2>Daftar Tickets</h2>

<a href="{{ route('tickets.create') }}" class="btn btn-primary mb-3">
    Tambah Ticket
</a>

<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($tickets as $ticket)
    <tr>
        <td>{{ $ticket->title }}</td>
        <td>{{ $ticket->status }}</td>
        <td>
            <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-info btn-sm">Show</a>
            <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection