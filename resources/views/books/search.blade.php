@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title">
        <i class="bi bi-search"></i>
        <h1 class="mb-0">Search Books</h1>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i> Add New Book
    </a>
</div>

<!-- Search Form -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('books.search') }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="title" class="form-control" placeholder="Search by title" value="{{ request('title') }}">
            </div>
            <div class="col-md-3">
                <input type="text" name="author" class="form-control" placeholder="Search by author" value="{{ request('author') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach(\App\Models\Category::all() as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i> Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Search Results -->
<div class="card">
    <div class="card-body">
        @if($books->count() > 0)
            <p class="text-muted mb-3">Found <strong>{{ $books->total() }}</strong> book(s)</p>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Quantity</th>
                            <th>Published</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                            <tr>
                                <td><strong>{{ $book->title }}</strong></td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $book->category->name }}</span>
                                </td>
                                <td>{{ $book->isbn }}</td>
                                <td>
                                    <span class="badge {{ $book->quantity > 0 ? 'bg-success' : 'bg-danger' }}">
                                        {{ $book->quantity }} copies
                                    </span>
                                </td>
                                <td>{{ $book->published_date->format('M Y') }}</td>
                                <td>
                                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-outline-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $books->links('pagination::bootstrap-5') }}
            </div>
        @else
            <p class="text-muted text-center py-5">
                No books found matching your search criteria.
            </p>
        @endif
    </div>
</div>
@endsection
