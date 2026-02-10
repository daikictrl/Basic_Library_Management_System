@extends('layouts.app')

@section('content')
<div class="page-title">
    <i class="bi bi-house-door"></i>
    <h1 class="mb-0">My Dashboard😎</h1>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="text-muted mb-2">Total Books</div>
                <div class="stat-number">{{ $totalBooks }}</div>
                <small class="text-muted">In Library</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="text-muted mb-2">Total Members</div>
                <div class="stat-number">{{ $totalMembers }}</div>
                <small class="text-muted">Active Members</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="text-muted mb-2">Active Loans</div>
                <div class="stat-number">{{ $activeLoan }}</div>
                <small class="text-muted">Currently Borrowed</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card danger">
            <div class="card-body">
                <div class="text-muted mb-2">Overdue Books</div>
                <div class="stat-number">{{ $overdueLoans }}</div>
                <small class="text-muted">Past Due Date</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Borrowings -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history me-2"></i> Recent Borrowings
                </h5>
            </div>
            <div class="card-body">
                @if($recentBorrows->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Book</th>
                                    <th>Borrow Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBorrows as $borrow)
                                    <tr>
                                        <td>{{ $borrow->member->name }}</td>
                                        <td>{{ $borrow->book->title }}</td>
                                        <td>{{ $borrow->borrow_date->format('M, d, Y') }}</td>
                                        <td>{{ $borrow->due_date->format('M, d, Y') }}</td>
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
                @else
                    <p class="text-muted text-center py-3">No borrow records yet</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Top Categories -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-tag me-2"></i> Top Categories
                </h5>
            </div>
            <div class="card-body">
                @if($topCategories->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($topCategories as $category)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $category->name }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $category->books_count }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">No categories yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h5 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-2">
                        <a href="{{ route('books.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus me-1"></i> Add Book
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('members.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus me-1"></i> Add Member
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('borrow-records.create') }}" class="btn btn-primary w-100">
                            <i class="bi bi-plus me-1"></i> New Borrow
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('active-loans') }}" class="btn btn-outline-primary w-100">
                            <i class="bi bi-clock me-1"></i> Active Loans
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('overdue-loans') }}" class="btn btn-outline-danger w-100">
                            <i class="bi bi-exclamation-triangle me-1"></i> Overdue
                        </a>
                    </div>
                    <div class="col-md-2">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-search me-1"></i> Search
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
