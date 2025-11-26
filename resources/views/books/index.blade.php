@extends('layouts.app')

@section('title', 'Books List - Library System')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="bi bi-list"></i> Books Collection</h4>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Book
        </a>
    </div>
    <div class="card-body">
        @if($books->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>ISBN</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                        <tr>
                            <td>{{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}</td>
                            <td><strong>{{ $book->title }}</strong></td>
                            <td>{{ $book->author }}</td>
                            <td><code>{{ $book->isbn }}</code></td>
                            <td><span class="badge bg-info">{{ $book->category }}</span></td>
                            <td>{{ $book->quantity }}</td>
                            <td>₱{{ number_format($book->price, 2) }}</td>
                            <td>{{ $book->publication_year }}</td>
                            <td class="table-actions">
                                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $books->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="mt-3 text-muted">No books found. Add your first book!</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Book
                </a>
            </div>
        @endif
    </div>
</div>
@endsection