
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-exclamation-triangle"></i>
        <h1 class="mb-0">Overdue Loans</h1>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($borrowRecords->count() > 0)
            <div class="alert alert-danger" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                <strong>{{ $borrowRecords->total() }}</strong> overdue loan(s) need attention!
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Member Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowRecords as $record)
                            <tr class="table-danger">
                                <td><strong>{{ $record->member->name }}</strong></td>
                                <td>{{ $record->book->title }}</td>
                                <td>{{ $record->due_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        {{ now()->diffInDays($record->due_date) }} days
                                    </span>
                                </td>
                                <td>
                                    <small>
                                        {{ $record->member->email }}<br>
                                        {{ $record->member->phone }}
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('borrow-records.show', $record) }}" class="btn btn-outline-danger">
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
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                Great! No overdue loans.
            </div>
        @endif
    </div>
</div>
@endsection
