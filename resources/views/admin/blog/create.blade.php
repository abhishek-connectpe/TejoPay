@extends('layouts.admin.app')
@section('title', 'Add Blog Post')
@section('content')
@section('style')
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
@endsection
<div class="content-w">
    <div class="content-box custom-content-box">
        <div class="element-wrapper">
            <div class="element-box">
                <h5 class="form-header">
                    Add Blog Post
                </h5>
                <div class="element-actions">
                    <a href="{{ route('admin.blog.index') }}" class="btn btn-primary"><i class="os-icon os-icon-list"></i> All Blog Posts</a>
                </div>
                <div class="form-desc">
                    Create and publish new blog content
                </div>
                <form id="blogPostForm" method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Title <span class="requiredstar">*</span></label>
                                <input type="text" name="title" class="form-control" placeholder="Enter blog post title" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Content <span class="requiredstar">*</span></label>
                                <textarea id="blogContent" name="content" class="form-control summernote"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label>Excerpt</label>
                                <textarea name="excerpt" class="form-control" rows="3" placeholder="Short description for this post"></textarea>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Publishing</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="published">Published</option>
                                            <option value="draft">Draft</option>
                                            <option value="scheduled">Scheduled</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Publish Date</label>
                                        <input type="datetime-local" name="published_at" class="form-control">
                                    </div>
                                    
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="os-icon os-icon-save"></i> Save Post
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Featured Image</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <input type="file" name="featured_image" class="form-control-file">
                                        <small class="form-text text-muted">Recommended size: 1200x630px</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Categories</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <select name="categories[]" class="form-control js-example-basic-multiple" multiple="multiple">
                                            <option value="1">Technology</option>
                                            <option value="2">Business</option>
                                            <option value="3">Marketing</option>
                                            <option value="4">Design</option>
                                            <!-- You can populate these from your database -->
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Tags</label>
                                        <input type="text" name="tags" class="form-control" placeholder="Enter tags separated by commas">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@section('scripts')
    <!-- Summernote WYSIWYG editor -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize Summernote editor
            $('.summernote').summernote({
                height: 400,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ],
                callbacks: {
                    onImageUpload: function(files) {
                        // You can implement image upload functionality here
                        for(let i = 0; i < files.length; i++) {
                            uploadImage(files[i]);
                        }
                    }
                }
            });
            
            // Initialize Select2 for categories
            $('.js-example-basic-multiple').select2({
                placeholder: "Select categories"
            });
            
            // Image upload function (example)
            function uploadImage(file) {
                let formData = new FormData();
                formData.append('file', file);
                formData.append('_token', '{{ csrf_token() }}');
                
                $.ajax({
                    url: '{{ route("admin.blog.upload.image") }}',
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        // Insert image URL to the editor
                        $('.summernote').summernote('insertImage', data.url);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Error uploading image');
                    }
                });
            }
            
            // Form validation
            $('#blogPostForm').submit(function(e) {
                let content = $('.summernote').summernote('code');
                if (content == '<p><br></p>' || content == '') {
                    e.preventDefault();
                    alert('Please write some content for your blog post');
                    return false;
                }
            });
        });
    </script>
@endsection
@endsection