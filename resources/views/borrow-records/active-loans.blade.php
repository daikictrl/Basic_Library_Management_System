@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-clock"></i>
        <h1 class="mb-0">Active Loans</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($borrowRecords->count() > 0)
            <p class="text-muted mb-3">Total active loans: <strong>{{ $borrowRecords->total() }}</strong></p>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Days Left</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowRecords as $record)
                            <tr>
                                <td><strong>{{ $record->member->name }}</strong></td>
                                <td>{{ $record->book->title }}</td>
                                <td>{{ $record->borrow_date->format('M d, Y') }}</td>
                                <td>{{ $record->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($record->due_date > now())
                                        <span class="badge bg-success">{{ $record->due_date->diffInDays(now()) }} days</span>
                                    @else
                                        <span class="badge bg-danger">{{ now()->diffInDays($record->due_date) }} days overdue</span>
                                    @endif
                                </td>
                                <td>
                                    @if($record->due_date < now())
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-warning">Active</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('borrow-records.show', $record) }}" class="btn btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('borrow-records.return', $record) }}" class="btn btn-outline-success">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $borrowRecords->links('pagination::bootstrap-5') }}
            </div>
        @else
            <p class="text-muted text-center py-5">No active loans</p>
        @endif
    </div>
</div>
@endsection
