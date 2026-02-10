@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-arrow-left-right"></i>
        <h1 class="mb-0">Borrow Record Detail</h1>
    </div>
    <a href="{{ route('borrow-records.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-2"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Borrow Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Member</label>
                        <p class="fs-5">{{ $borrowRecord->member->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Book</label>
                        <p class="fs-5">{{ $borrowRecord->book->title }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="text-muted small d-block">Borrow Date</label>
                        <p class="fs-5">{{ $borrowRecord->borrow_date->format('F d, Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block">Due Date</label>
                        <p class="fs-5">{{ $borrowRecord->due_date->format('F d, Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block">Return Date</label>
                        <p class="fs-5">{{ $borrowRecord->return_date ? $borrowRecord->return_date->format('F d, Y') : '-' }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Status</label>
                    <p>
                        @if($borrowRecord->return_date)
                            <span class="badge bg-success fs-6">Returned</span>
                        @elseif($borrowRecord->due_date < now())
                            <span class="badge bg-danger fs-6">Overdue</span>
                        @else
                            <span class="badge bg-warning fs-6">Active</span>
                        @endif
                    </p>
                </div>
                @if($borrowRecord->notes)
                    <div class="mb-3">
                        <label class="text-muted small d-block">Notes</label>
                        <p>{{ $borrowRecord->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        @if(!$borrowRecord->return_date)
            <div class="card mt-4">
                <div class="card-header border-bottom">
                    <h5 class="card-title mb-0">Return Book</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('borrow-records.return', $borrowRecord) }}" class="btn btn-success">
                        <i class="bi bi-check-lg me-2"></i> Process Return
                    </a>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Member Details</h5>
            </div>
            <div class="card-body">
                <p>
                    <strong>{{ $borrowRecord->member->name }}</strong><br>
                    <small class="text-muted">
                        {{ $borrowRecord->member->email }}<br>
                        {{ $borrowRecord->member->phone }}
                    </small>
                </p>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Book Details</h5>
            </div>
            <div class="card-body">
                <p>
                    <strong>{{ $borrowRecord->book->title }}</strong><br>
                    <small class="text-muted">
                        by {{ $borrowRecord->book->author }}<br>
                        ISBN: {{ $borrowRecord->book->isbn }}
                    </small>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
