@extends('layouts.app')

@section('content')
<div class="page-title">
    <i class="bi bi-arrow-counterclockwise"></i>
    <h1 class="mb-0">Return Book</h1>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Borrow Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Member</label>
                        <p class="fs-5"><strong>{{ $borrowRecord->member->name }}</strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Book</label>
                        <p class="fs-5"><strong>{{ $borrowRecord->book->title }}</strong></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <label class="text-muted small d-block">Borrow Date</label>
                        <p>{{ $borrowRecord->borrow_date->format('M d, Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block">Due Date</label>
                        <p>{{ $borrowRecord->due_date->format('M d, Y') }}</p>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small d-block">Days Borrowed</label>
                        <p>{{ now()->diffInDays($borrowRecord->borrow_date) }} days</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Return Information</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('borrow-records.process-return', $borrowRecord) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Return Date *</label>
                        <input type="date" name="return_date" class="form-control @error('return_date') is-invalid @enderror" value="{{ old('return_date', now()->format('Y-m-d')) }}" required>
                        @error('return_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3" placeholder="Any notes about the returned book...">{{ old('notes') }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-lg me-2"></i> Confirm Return
                        </button>
                        <a href="{{ route('borrow-records.show', $borrowRecord) }}" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-2"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
