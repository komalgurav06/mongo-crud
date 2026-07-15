<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book CRUD</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success')}}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

        <div class="d-flex justify-content-between mb-3">

            <h2>Book CRUD</h2>
            <a href="{{ route('books.create') }}" class="btn btn-success"> + Add Book </a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Book Title</th>
                <th>Author</th>
                <th>Price</th>
                <th width="180">Action</th>
            </tr>
            </thead>
            <tbody>
                @forelse($books as $book)

                <tr>
                    <td>{{ $book->_id }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->price }}</td>
                    <td>
                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary btn-sm"> Edit </a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button  type="submit"  class="btn btn-danger btn-sm"> Delete </button>
                        </form>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="5" class="text-center"> No Books Found</td>
                </tr>

                @endforelse
                
            </tbody>
        </table>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>    
</body>
</html>