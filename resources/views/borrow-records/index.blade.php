@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-arrow-left-right"></i>
        <h1 class="mb-0">Borrow Records</h1>
    </div>
    <a href="{{ route('borrow-records.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i> New Borrow Record
    </a>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('borrow-records.index') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="member" class="form-control" placeholder="Search by member name/email" value="{{ request('member') }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="book" class="form-control" placeholder="Search by book title/author" value="{{ request('book') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="borrow_date_from" class="form-control" value="{{ request('borrow_date_from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="borrow_date_to" class="form-control" value="{{ request('borrow_date_to') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($borrowRecords->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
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
                                <td>{{ $record->return_date ? $record->return_date->format('M d, Y') : '-' }}</td>
                                <td>
                                    @if($record->return_date)
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($record->due_date < now())
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-warning">Active</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('borrow-records.show', $record) }}" class="btn btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(!$record->return_date)
                                            <a href="{{ route('borrow-records.return', $record) }}" class="btn btn-outline-success" title="Return Book">
                                                <i class="bi bi-check-lg"></i>
                                            </a>
                                        @else
                                            <form action="{{ route('borrow-records.destroy', $record) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this borrow record? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Delete Record">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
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
            <p class="text-muted text-center py-5">No borrow records yet. <a href="{{ route('borrow-records.create') }}">Create one!</a></p>
        @endif
    </div>
</div>
@endsection
