@extends('layouts.admin.app')
@section('title', 'Blog Posts')
@section('style')
    <style>
        /* Base styling improvements */
        .blog-table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .blog-table th {
            background-color: #f8fafd;
            font-weight: 600;
            color: #495057;
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .blog-table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f2f5;
        }
        
        /* Featured image styling */
        .blog-table .featured-image {
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            transition: all 0.2s ease;
            object-fit: cover;
            width: 80px;
            height: 60px;
        }
        
        .blog-table .featured-image:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0,0,0,0.12);
        }
        
        /* Post information styling */
        .blog-table .post-title {
            font-weight: 600;
            color: #334152;
            margin-bottom: 6px;
            font-size: 1rem;
        }
        
        .blog-table .post-excerpt {
            color: #6c757d;
            font-size: 0.85rem;
            line-height: 1.4;
        }
        
        /* Controls and filters section */
        .controls-above-table {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #edf2f9;
        }
        
        /* Status badges */
        .badge-custom {
            padding: 6px 10px;
            font-weight: 500;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
            border-radius: 20px;
        }
        
        .badge-custom-published {
            background-color: #28a745;
            color: white;
        }
        
        .badge-custom-draft {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-custom-scheduled {
            background-color: #17a2b8;
            color: white;
        }
        
        .badge-custom-category {
            background-color: #4b6cb7;
            color: white;
            margin-right: 3px;
            padding: 5px 10px;
            font-size: 0.7rem;
        }
        
        /* Action buttons */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
        }
        
        .action-buttons .btn {
            margin-left: 5px;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s;
        }
        
        .action-buttons .btn i {
            margin-right: 4px;
            font-size: 0.9rem;
        }
        
        .action-buttons .btn-primary {
            background-color: #4b6cb7;
            border-color: #4b6cb7;
        }
        
        .action-buttons .btn-primary:hover {
            background-color: #3f5ca9;
            border-color: #3f5ca9;
        }
        
        .action-buttons .btn-info {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        
        .action-buttons .btn-info:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }
        
        .action-buttons .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        
        .action-buttons .btn-danger:hover {
            background-color: #c82333;
            border-color: #c82333;
        }
        
        /* Table hover effects */
        .table-hover tbody tr {
            transition: background-color 0.15s ease-in-out;
        }
        
        .table-hover tbody tr:hover {
            background-color: #f8f9fe;
        }
        
        /* Modal styling */
        .modal-content {
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
        }
        
        .modal-header {
            border-bottom: 1px solid #edf2f9;
            background-color: #f8fafd;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            padding: 18px 24px;
        }
        
        .modal-header .modal-title {
            font-weight: 600;
            color: #334152;
        }
        
        .modal-body {
            padding: 24px;
        }
        
        .modal-footer {
            border-top: 1px solid #edf2f9;
            background-color: #f8fafd;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
            padding: 16px 24px;
        }
        
        /* Form controls */
        .form-control {
            border-radius: 6px;
            border: 1px solid #dce4ec;
            padding: 8px 12px;
            height: auto;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .form-control:focus {
            border-color: #4b6cb7;
            box-shadow: 0 0 0 0.2rem rgba(75, 108, 183, 0.25);
        }
        
        select.form-control {
            padding-right: 30px;
            background-position: right 10px center;
        }
        
        .form-group label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 6px;
        }
        
        /* Success alert */
        .alert-float {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            border-radius: 10px;
            padding: 15px 20px;
            border-left: 5px solid #28a745;
            background-color: white;
            opacity: 0;
            transform: translateY(-20px);
            transition: all 0.3s ease;
        }
        
        .alert-float.show {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Empty state styling */
        .empty-state {
            padding: 40px 20px;
            text-align: center;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #d8e1ee;
            margin-bottom: 15px;
        }
        
        .empty-state h5 {
            color: #334152;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #6c757d;
            margin-bottom: 20px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        /* Pagination styling */
        .pagination {
            justify-content: flex-end;
        }
        
        .page-item .page-link {
            color: #4b6cb7;
            border-radius: 4px;
            margin: 0 2px;
        }
        
        .page-item.active .page-link {
            background-color: #4b6cb7;
            border-color: #4b6cb7;
        }
        
        /* Card styling */
        .element-box {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            padding: 24px;
            border: 1px solid #edf2f9;
        }
        
        .form-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #334152;
        }
        
        .form-header i {
            margin-right: 10px;
            font-size: 1.2rem;
            color: #4b6cb7;
        }
        
        .form-desc {
            color: #6c757d;
            margin-bottom: 24px;
        }
        
        .element-actions {
            margin-bottom: 20px;
        }
        
        /* Add New Post button */
        .btn-primary.btn-lg {
            padding: 10px 20px;
            font-weight: 500;
            border-radius: 8px;
            background-color: #4b6cb7;
            border-color: #4b6cb7;
            display: inline-flex;
            align-items: center;
        }
        
        .btn-primary.btn-lg i {
            margin-right: 8px;
        }
        
        .btn-primary.btn-lg:hover {
            background-color: #3f5ca9;
            border-color: #3f5ca9;
        }
        
        /* Filter form styling */
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-form .form-group {
            margin-right: 12px;
            margin-bottom: 12px;
        }
        
        .filter-form .input-group {
            width: auto;
        }
        
        .filter-form .btn {
            margin-right: 8px;
            margin-bottom: 12px;
        }
        
        /* Select2 customization */
        .select2-container--default .select2-selection--multiple {
            border-color: #dce4ec;
            border-radius: 6px;
        }
        
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #4b6cb7;
        }
        
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #e9ecef;
            border-color: #dce4ec;
        }
        
        /* Responsive improvements */
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
                align-items: stretch;
            }
            
            .action-buttons .btn {
                margin-left: 0;
                margin-bottom: 5px;
            }
            
            .controls-above-table {
                padding: 15px;
            }
            
            .blog-table td, .blog-table th {
                padding: 10px;
            }
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="content-w">
    <div class="content-box">
        <div class="element-wrapper">
            <!-- Success Alert (hidden by default) -->
            <div id="successAlert" class="alert alert-float" style="display: none;">
                <div class="d-flex align-items-center">
                    <i class="os-icon os-icon-check-circle mr-3" style="font-size: 1.5rem; color: #28a745;"></i> 
                    <span id="successMessage" class="font-weight-500">Operation completed successfully!</span>
                </div>
            </div>
            
            <div class="element-box">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="form-header">
                        <i class="os-icon os-icon-book-open"></i> Blog Posts
                    </h5>
                    <div class="element-actions">
                        <a href="{{ route('admin.blog.create') }}" class="btn btn-primary btn-lg">
                            <i class="os-icon os-icon-plus-circle"></i> Add New Post
                        </a>
                    </div>
                </div>
                <div class="form-desc mb-4">
                    Manage all blog posts in your system
                </div>
                
                <!-- Enhanced Filter/Search Controls -->
                <div class="controls-above-table mb-4">
                    <div class="row">
                        <div class="col-lg-8 col-md-12">
                            <form action="{{ route('admin.blog.index') }}" method="GET" class="filter-form" id="filterForm">
                                <div class="input-group mb-0 mr-2">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text"><i class="os-icon os-icon-search"></i></div>
                                    </div>
                                    <input class="form-control" type="text" name="search" placeholder="Search by title or content..." value="{{ request('search') }}">
                                </div>
                                
                                <div class="form-group mb-0">
                                    <select class="form-control" name="status">
                                        <option value="">All Statuses</option>
                                        <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    </select>
                                </div>
                                
                                <div class="form-group mb-0">
                                    <select class="form-control" name="category">
                                        <option value="">All Categories</option>
                                        <option value="1" {{ request('category') == '1' ? 'selected' : '' }}>Finance</option>
                                        <option value="2" {{ request('category') == '2' ? 'selected' : '' }}>Technology</option>
                                        <option value="3" {{ request('category') == '3' ? 'selected' : '' }}>Business</option>
                                    </select>
                                </div>
                                
                                <button class="btn btn-primary" type="submit">
                                    <i class="os-icon os-icon-filter mr-1"></i> Filter
                                </button>
                                
                                <a href="{{ route('admin.blog.index') }}" class="btn btn-light">
                                    <i class="os-icon os-icon-refresh-ccw mr-1"></i> Reset
                                </a>
                            </form>
                        </div>
                        
                        <div class="col-lg-4 col-md-12 mt-md-3 mt-lg-0">
                            <div class="d-flex justify-content-lg-end align-items-center">
                                <div class="mr-3">
                                    <label class="mb-0 d-inline-flex align-items-center">
                                        <span class="mr-2 text-muted">Show</span>
                                        <select name="perPage" class="form-control form-control-sm d-inline-block mx-1" style="width: auto;">
                                            <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                                        </select>
                                        <span class="ml-2 text-muted">entries</span>
                                    </label>
                                </div>
                                
                                <button class="btn btn-outline-primary btn-sm" id="refreshTable">
                                    <i class="os-icon os-icon-refresh-ccw mr-1"></i> Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Improved Blog Posts Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover blog-table">
                        <thead>
                            <tr>
                                <th class="text-center" width="60">ID</th>
                                <th width="100">Image</th>
                                <th>Post Details</th>
                                <th width="100">Status</th>
                                <th width="120">Categories</th>
                                <th width="150">Published Date</th>
                                <th class="text-right" width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                                <tr data-post-id="{{ $post->id }}">
                                    <td class="text-center align-middle">{{ $post->id }}</td>
                                    <td class="align-middle text-center">
                                        @if($post->featured_image)
                                            <img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" class="featured-image">
                                        @else
                                            <div class="text-center p-2 bg-light rounded">
                                                <i class="os-icon os-icon-image" style="font-size: 1.5rem; color: #ddd;"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <h6 class="post-title mb-1">{{ $post->title }}</h6>
                                        <div class="post-excerpt text-muted">{{ Str::limit($post->excerpt, 80) }}</div>
                                    </td>
                                    <td class="align-middle text-center">
                                        @if($post->status == 'published')
                                            <span class="badge badge-custom badge-custom-published"><i class="os-icon os-icon-check-circle mr-1"></i> Published</span>
                                        @elseif($post->status == 'draft')
                                            <span class="badge badge-custom badge-custom-draft"><i class="os-icon os-icon-edit-2 mr-1"></i> Draft</span>
                                        @elseif($post->status == 'scheduled')
                                            <span class="badge badge-custom badge-custom-scheduled"><i class="os-icon os-icon-clock mr-1"></i> Scheduled</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-custom-category">Finance</span>
                                    </td>
                                    <td class="align-middle">
                                        {{ $post->published_at }}
                                    </td>
                                    <td class="text-right align-middle">
                                        <div class="action-buttons">
                                            <button class="btn btn-primary btn-sm edit-post-btn" data-post-id="{{ $post->id }}">
                                                <i class="os-icon os-icon-pencil-2"></i> Edit
                                            </button>
                                         
                                            <button class="btn btn-danger btn-sm delete-post-btn" data-post-id="{{ $post->id }}">
                                                <i class="os-icon os-icon-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="os-icon os-icon-file-empty"></i>
                                            <h5>No blog posts found</h5>
                                            <p>Try adjusting your search or filter to find what you're looking for.</p>
                                            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
                                                <i class="os-icon os-icon-plus-circle mr-2"></i> Create New Post
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Enhanced Pagination -->
                <div class="row align-items-center mt-4">
                    <div class="col-sm-12 col-md-5">
                        <div class="text-muted">
                            Showing {{ $posts->firstItem() ?? 0 }} to {{ $posts->lastItem() ?? 0 }} of {{ $posts->total() }} entries
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-7">
                        <div class="pagination-container">
                            {{ $posts->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Post Modal -->
<div class="modal fade" id="editPostModal" tabindex="-1" role="dialog" aria-labelledby="editPostModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPostModalLabel">
                    <i class="os-icon os-icon-pencil-2 mr-2" style="color: #4b6cb7;"></i>
                    Edit Blog Post
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPostForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="post_id" id="post_id">
                    
                    <div class="form-group">
                        <label>Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Content</label>
                        <textarea name="content" id="edit_content" class="form-control" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Excerpt</label>
                        <textarea name="excerpt" id="edit_excerpt" class="form-control" rows="2"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Status</label>
                            <select name="status" id="edit_status" class="form-control">
                                <option value="published">Published</option>
                                <option value="draft">Draft</option>
                                <option value="scheduled">Scheduled</option>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label>Publish Date</label>
                            <input type="datetime-local" name="published_at" id="edit_published_at" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Featured Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="edit_featured_image" name="featured_image">
                            <label class="custom-file-label" for="edit_featured_image">Choose file</label>
                        </div>
                        <div id="currentImagePreview" class="mt-2" style="max-width: 200px; border-radius: 6px; overflow: hidden;"></div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="savePostChanges" class="btn btn-primary">
                    <i class="os-icon os-icon-save mr-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deletePostModal" tabindex="-1" role="dialog" aria-labelledby="deletePostModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deletePostModalLabel">
                    <i class="os-icon os-icon-alert-triangle mr-2"></i>
                    Confirm Delete
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body py-4">
                <div class="text-center mb-3">
                    <i class="os-icon os-icon-trash" style="font-size: 3rem; color: #dc3545;"></i>
                </div>
                <p class="text-center">Are you sure you want to delete this blog post?<br>This action cannot be undone.</p>
                <p class="font-weight-bold text-center mt-3" id="postToDeleteTitle"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDeletePost" class="btn btn-danger">
                    <i class="os-icon os-icon-trash mr-1"></i> Delete Post
                </button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            placeholder: "Select categories",
            width: '100%'
        });
        
        // Custom file input label
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
            
            // Preview image
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#currentImagePreview').html('<img src="' + e.target.result + '" class="img-fluid mt-2 border rounded">');
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Handle per page dropdown change
        $('select[name="perPage"]').change(function() {
            let currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('perPage', $(this).val());
            window.location.href = currentUrl.toString();
        });
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Refresh table
        $('#refreshTable').click(function(e) {
            e.preventDefault();
            location.reload();
        });
        
        // Edit post button click
        $('.edit-post-btn').click(function() {
            const postId = $(this).data('post-id');
            loadPostData(postId);
        });
        
        // Delete post button click
        $('.delete-post-btn').click(function() {
            const postId = $(this).data('post-id');
            const postTitle = $(this).closest('tr').find('.post-title').text();
            $('#postToDeleteTitle').text(postTitle);
            $('#confirmDeletePost').data('post-id', postId);
            $('#deletePostModal').modal('show');
        });
        
        // Confirm delete post
        $('#confirmDeletePost').click(function() {
            const postId = $(this).data('post-id');
            deletePost(postId);
        });
        
        // Save post changes
        $('#savePostChanges').click(function() {
            updatePost();
        });
        
        // Function to load post data into the modal
        function loadPostData(postId) {
            $.ajax({
                url: `/admin/blog/${postId}/edit`,
                type: 'GET',
                dataType: 'json',
                beforeSend: function() {
                    // Show loading indicator
                },
                success: function(response) {
                    // console.log(response.response.title);
                     var response = response.response;
                     console.log(response);
                    // Fill the form with post data
                    $('#post_id').val(response.id);
                    $('#edit_title').val(response.title);
                    $('#edit_excerpt').val(response.excerpt);
                   $('#edit_content').html(response.content);

                    $('#edit_status').val(response.status);
                    $('#edit_published_at').val(response.published_at);
                    
                    // Reset and set selected categories
                    $('#edit_categories').val(null).trigger('change');
                    if (response.categories && response.categories.length) {
                        const categoryIds = response.categories.map(cat => cat.id);
                        $('#edit_categories').val(categoryIds).trigger('change');
                    }
                    
                    // Show current featured image
                    if (response.featured_image) {
                        $('#currentImagePreview').html(`<img src="{{asset('${response.featured_image}')}}" class="img-fluid border rounded" />`);
                    } else {
                        $('#currentImagePreview').empty();
                    }
                    
                    // Show the modal
                    $('#editPostModal').modal('show');
                },
                error: function(xhr) {
                    showAlert('error', 'Failed to load post data. Please try again.');
                    console.error(xhr.responseText);
                }
            });
        }
        
        // Function to update post via AJAX
        function updatePost() {
            const postId = $('#post_id').val();
            const formData = new FormData($('#editPostForm')[0]);
            
            $.ajax({
                url: `/admin/blog/${postId}`,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#savePostChanges').html('<i class="os-icon os-icon-loader"></i> Saving...').prop('disabled', true);
                },
                success: function(response) {
                    $('#editPostModal').modal('hide');
                    
                    // Update the table row with new data
                    updateTableRow(postId, response);
                    
                    // Show success message
                    showSuccessAlert('Blog post updated successfully!');
                    
                    $('#savePostChanges').html('Save Changes').prop('disabled', false);
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to update post. Please try again.';
                    
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    
                    alert(errorMessage);
                    $('#savePostChanges').html('Save Changes').prop('disabled', false);
                }
            });
        }
        
        // Function to delete post
        function deletePost(postId) {
            $.ajax({
                url: `/admin/blog/${postId}`,
                type: 'DELETE',
                data: {
                    '_token': '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    $('#confirmDeletePost').html('<i class="os-icon os-icon-loader"></i> Deleting...').prop('disabled', true);
                },
                success: function() {
                    $('#deletePostModal').modal('hide');
                    
                    // Remove row from table
                    $(`tr[data-post-id="${postId}"]`).fadeOut(400, function() {
                        $(this).remove();
                        
                        // Show empty message if no more posts
                        if ($('.blog-table tbody tr').length === 0) {
                            $('.blog-table tbody').html(`
                                <tr>
                                    <td colspan="7" class="text-center p-5">
                                        <div class="py-4">
                                            <i class="os-icon os-icon-file-empty" style="font-size: 3rem; color: #ddd;"></i>
                                            <h5 class="mt-2">No blog posts found</h5>
                                            <p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
                                            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary mt-2">
                                                <i class="os-icon os-icon-plus-circle"></i> Create New Post
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            `);
                        }
                    });
                    
                    // Show success message
                    showSuccessAlert('Blog post deleted successfully!');
                    
                    $('#confirmDeletePost').html('Delete Post').prop('disabled', false);
                },
                error: function(xhr) {
                    alert('Failed to delete post. Please try again.');
                    $('#confirmDeletePost').html('Delete Post').prop('disabled', false);
                    $('#deletePostModal').modal('hide');
                }
            });
        }
        
        // Function to update table row with new data
        function updateTableRow(postId, data) {
            const row = $(`tr[data-post-id="${postId}"]`);
            
            // Update title and excerpt
            row.find('.post-title').text(data.title);
            row.find('.post-excerpt').text(data.excerpt ? data.excerpt.substring(0, 80) + (data.excerpt.length > 80 ? '...' : '') : '');
            
            // Update status badge
            let statusBadge = '';
            if (data.status === 'published') {
                statusBadge = '<span class="badge badge-custom-published badge-pill p-2"><i class="os-icon os-icon-check-circle mr-1"></i> Published</span>';
            } else if (data.status === 'draft') {
                statusBadge = '<span class="badge badge-custom-draft badge-pill p-2"><i class="os-icon os-icon-edit-2 mr-1"></i> Draft</span>';
            } else if (data.status === 'scheduled') {
                statusBadge = '<span class="badge badge-custom-scheduled badge-pill p-2"><i class="os-icon os-icon-clock mr-1"></i> Scheduled</span>';
            }
            row.find('td:nth-child(4)').html(statusBadge);
            
            // Update published date
            row.find('td:nth-child(6)').text(data.published_at);
            
            // Update featured image if provided
            if (data.featured_image) {
                row.find('td:nth-child(2)').html(`<img src="${data.featured_image}" alt="${data.title}" class="featured-image img-fluid" style="max-width: 80px; max-height: 60px;">`);
            }
            
            // Highlight the updated row briefly
            row.addClass('bg-light-success');
            setTimeout(function() {
                row.removeClass('bg-light-success');
            }, 3000);
        }
        
        // Function to show success alert
        function showSuccessAlert(message) {
            $('#successMessage').text(message);
            $('#successAlert').fadeIn().addClass('show');
            
            setTimeout(function() {
                $('#successAlert').fadeOut().removeClass('show');
            }, 3000);
        }
    });
</script>
@endsection
@endsection