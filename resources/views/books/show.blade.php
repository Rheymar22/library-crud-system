@extends('layouts.app')

@section('title', 'Book Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-book-fill"></i> Book Details</h4>
                <div>
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this book?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Title:</div>
                    <div class="col-md-8">{{ $book->title }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Author:</div>
                    <div class="col-md-8">{{ $book->author }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">ISBN:</div>
                    <div class="col-md-8"><code>{{ $book->isbn }}</code></div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Category:</div>
                    <div class="col-md-8">
                        <span class="badge bg-info">{{ $book->category }}</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Publication Year:</div>
                    <div class="col-md-8">{{ $book->publication_year }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Quantity:</div>
                    <div class="col-md-8">
                        @if($book->quantity > 0)
                            <span class="badge bg-success">{{ $book->quantity }} available</span>
                        @else
                            <span class="badge bg-danger">Out of stock</span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Price:</div>
                    <div class="col-md-8 text-success fw-bold">₱{{ number_format($book->price, 2) }}</div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4 fw-bold text-muted">Created:</div>
                    <div class="col-md-8 text-muted">{{ $book->created_at->format('M d, Y h:i A') }}</div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4 fw-bold text-muted">Last Updated:</div>
                    <div class="col-md-8 text-muted">{{ $book->updated_at->format('M d, Y h:i A') }}</div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection