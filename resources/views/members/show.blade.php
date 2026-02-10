@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-person"></i>
        <h1 class="mb-0">{{ $member->name }}</h1>
    </div>
    <div class="btn-group" role="group">
        <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i> Edit
        </a>
        <form action="{{ route('members.destroy', $member) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i> Delete
            </button>
        </form>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Member Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Email</label>
                        <p class="fs-5">{{ $member->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Phone</label>
                        <p class="fs-5">{{ $member->phone }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Address</label>
                    <p>{{ $member->address }}</p>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Membership Date</label>
                        <p class="fs-5">{{ $member->membership_date->format('F d, Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Status</label>
                        <p>
                            <span class="badge {{ $member->status === 'active' ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ ucfirst($member->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="text-muted small">Total Borrows</div>
                    <p class="fs-5"><strong>{{ $member->borrowRecords->count() }}</strong></p>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">Active Loans</div>
                    <p class="fs-5"><strong>{{ $member->borrowRecords->whereNull('return_date')->count() }}</strong></p>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">Overdue Books</div>
                    <p class="fs-5">
                        <strong class="text-danger">
                            {{ $member->borrowRecords->filter(fn($b) => !$b->return_date && $b->due_date < now())->count() }}
                        </strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($member->borrowRecords->count() > 0)
    <div class="card mt-4">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Borrow History</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($member->borrowRecords->sortByDesc('borrow_date') as $borrow)
                            <tr>
                                <td>{{ $borrow->book->title }}</td>
                                <td>{{ $borrow->borrow_date->format('M d, Y') }}</td>
                                <td>{{ $borrow->due_date->format('M d, Y') }}</td>
                                <td>{{ $borrow->return_date ? $borrow->return_date->format('M d, Y') : '-' }}</td>
                                <td>
                                    @if($borrow->return_date)
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($borrow->due_date < now())
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-warning">Active</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
