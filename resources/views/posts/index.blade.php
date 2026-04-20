<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Feed</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #f0f2f5; } 
        .post-card { border-radius: 15px; border: none; margin-bottom: 20px; }
        .action-btn { border-radius: 20px; padding: 5px 15px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">My Feed</h2>
                <a href="{{ route('posts.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">+ New Post</a>
            </div>

            @forelse ($posts as $post)
                <div class="card shadow-sm post-card">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0">{{ $post->title }}</h5>
                            <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                        </div>
                        
                        <p class="card-text text-dark" style="font-size: 1.1rem;">{{ $post->content }}</p>
                        
                        <hr class="text-muted">
                        
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-light btn-sm text-secondary action-btn">Edit</a>
                            
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-light btn-sm text-danger action-btn">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted mt-5">
                    <h4 class="fw-bold">No posts yet.</h4>
                    <p>Be the first to share something on the feed!</p>
                </div>
            @endforelse

        </div>
    </div>
</div>

<script>
    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    @endif

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            Swal.fire({
                title: 'Delete Post?',
                text: "This will disappear from your feed forever.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d', 
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Nevermind'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); 
                }
            });
        });
    });
</script>

</body>
</html>