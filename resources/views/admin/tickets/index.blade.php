@extends('layouts.admin')

@section('content')
    <h1>Tickets</h1>

    <div class="row mb-4">
        <div class="col-md-4 mb-1">
            <div class="card text-center">
                <div class="card-body py-1">
                    <h6 class="text-muted mb-1">Today</h6>
                    <h4 class="mb-0">{{ $stats['today'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-1">
            <div class="card text-center">
                <div class="card-body py-1">
                    <h6 class="text-muted mb-1">Week</h6>
                    <h4 class="mb-0">{{ $stats['week'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-1">
            <div class="card text-center">
                <div class="card-body py-1">
                    <h6 class="text-muted mb-1">Month</h6>
                    <h4 class="mb-0">{{ $stats['month'] }}</h4>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" class="row g-3 mb-4">
        <div class="col">
            <input type="text" name="email" value="{{ request('email') }}" class="form-control" placeholder="Customer email">
        </div>
        <div class="col">
            <input type="text" name="phone" value="{{ request('phone') }}" class="form-control" placeholder="Customer phone">
        </div>
        <div class="col">
            <select name="status" class="form-select">
                <option value="">Any status</option>
                <option value="new" {{ request('status')=='new' ? 'selected':'' }}>New</option>
                <option value="in_progress" {{ request('status')=='in_progress' ? 'selected':'' }}>In Progress</option>
                <option value="done" {{ request('status')=='done' ? 'selected':'' }}>Done</option>
            </select>
        </div>
        <div class="col">
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col">
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
        </div>
        <div class="col">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($tickets as $ticket)
            <tr>
                <td>{{ $ticket->id }}</td>
                <td>{{ $ticket->customer->name }}<br>{{ $ticket->customer->email }}</td>
                <td>{{ $ticket->subject }}</td>
                <td>{{ $ticket->status }}</td>
                <td>{{ $ticket->created_at }}</td>
                <td>
                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $tickets->links() }}
@endsection
