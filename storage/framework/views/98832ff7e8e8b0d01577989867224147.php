<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Post</h4>
                </div>
                <div class="card-body">
                    
                    <form action="<?php echo e(route('posts.update', $post->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Post Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo e($post->title); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Post Content</label>
                            <textarea name="content" class="form-control" rows="5" required><?php echo e($post->content); ?></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="<?php echo e(route('posts.index')); ?>" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-warning">Update Post</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\Users\AI\Documents\Laravel\crud-app\resources\views/posts/edit.blade.php ENDPATH**/ ?>