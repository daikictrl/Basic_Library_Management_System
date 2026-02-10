@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-book"></i>
        <h1 class="mb-0">{{ $book->title }}</h1>
    </div>
    <div class="btn-group" role="group">
        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i> Edit
        </a>
        <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i> Delete
            </button>
        </form>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">Book Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Author</label>
                        <p class="fs-5">{{ $book->author }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">ISBN</label>
                        <p class="fs-5">{{ $book->isbn }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Category</label>
                        <p><span class="badge bg-info">{{ $book->category->name }}</span></p>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small d-block">Published Date</label>
                        <p class="fs-5">{{ $book->published_date->format('F d, Y') }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block">Available Copies</label>
                    <p class="fs-5">
                        <span class="badge {{ $book->quantity > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                            {{ $book->quantity }} copies
                        </span>
                    </p>
                </div>
                @if($book->description)
                    <div class="mb-3">
                        <label class="text-muted small d-block">Description</label>
                        <p>{{ $book->description }}</p>
                    </div>
                @endif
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
                    <div class="text-muted small">Total Borrow Records</div>
                    <p class="fs-5"><strong>{{ $book->borrowRecords->count() }}</strong></p>
                </div>
                <div class="mb-3">
                    <div class="text-muted small">Currently Borrowed</div>
                    <p class="fs-5"><strong>{{ $book->borrowRecords->whereNull('return_date')->count() }}</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

@if($book->borrowRecords->count() > 0)
    <div class="card mt-4">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Recent Borrow Records</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Borrow Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($book->borrowRecords->sortByDesc('borrow_date') as $borrow)
                            <tr>
                                <td>{{ $borrow->member->name }}</td>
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
