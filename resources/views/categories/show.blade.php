@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-tag"></i>
        <h1 class="mb-0">{{ $category->name }}</h1>
    </div>
    <div class="btn-group" role="group">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i> Edit
        </a>
        <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-2"></i> Delete
            </button>
        </form>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                @if($category->description)
                    <p class="lead">{{ $category->description }}</p>
                @else
                    <p class="text-muted">No description</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="text-muted small mb-2">Total Books</div>
                <p class="fs-3 fw-bold">{{ $category->books_count }}</p>
            </div>
        </div>
    </div>
</div>

@if($category->books->count() > 0)
    <div class="card">
        <div class="card-header border-bottom">
            <h5 class="card-title mb-0">Books in This Category</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($category->books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->isbn }}</td>
                                <td>
                                    <span class="badge {{ $book->quantity > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $book->quantity }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-info">View</a>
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
