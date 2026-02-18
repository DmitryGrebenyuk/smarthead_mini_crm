@extends('layouts.admin')

@section('content')
    <h1>Ticket #{{ $ticket->id }}</h1>

    <p><strong>Customer:</strong> {{ $ticket->customer->name }} ({{ $ticket->customer->email }})</p>
    <p><strong>Phone:</strong> {{ $ticket->customer->phone }}</p>
    <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
    <p><strong>Message:</strong> {{ $ticket->message }}</p>
    <p><strong>Status:</strong> {{ $ticket->status }}</p>
    <p><strong>Created At:</strong> {{ $ticket->created_at }}</p>
    <p><strong>Manager replied at:</strong> {{ $ticket->manager_replied_at }}</p>

    <h4>Attachments</h4>
    <ul>
        @foreach($ticket->getMedia('attachments') as $file)
            <li><a href="{{ $file->getUrl() }}" target="_blank">{{ $file->file_name }}</a></li>
        @endforeach
    </ul>

    <form action="{{ route('admin.tickets.updateStatus', $ticket) }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label for="status" class="form-label">Change Status</label>
            <select name="status" id="status" class="form-select">
                <option value="new" {{ $ticket->status=='new' ? 'selected':'' }}>New</option>
                <option value="in_progress" {{ $ticket->status=='in_progress' ? 'selected':'' }}>In Progress</option>
                <option value="done" {{ $ticket->status=='done' ? 'selected':'' }}>Done</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update Status</button>
    </form>

    <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary mt-3">Back to list</a>
@endsection
