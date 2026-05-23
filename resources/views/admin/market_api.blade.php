@extends('layouts.admin.app')
@section('title', 'Markets + APIs')
@section('style')
<link href="{{ url('public/css/buttons.dataTables.min.css') }}" rel="stylesheet" type="text/css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
@endsection
@section('content')
<style>
    .api-card {
        transition: transform 0.3s;
    }
    .api-card:hover {
        transform: translateY(-5px);
    }
</style>
<div class="content-w">
    <div class="content-box custom-content-box">
        <div class="element-wrapper">
            <div class="element-box">
                <h5 class="form-header">Markets + APIs</h5>
                <p>Request access to our API integrations and start using them in your portal.</p>
                
                <div class="row">
                    @foreach($integrations as $integration)
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="card api-card p-3 shadow-sm">
                            <h6>{{ $integration->name }}</h6>
                            <p>{{ $integration->description }}</p>
                            @if(!$integration->has_access)
                                <form action="{{ url('admin/api/request-access') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="api_id" value="{{ $integration->id }}">
                                    <button type="submit" class="btn btn-primary">Request Access</button>
                                </form>
                            @else
                                <a href="{{ url('admin/api/details', $integration->id) }}" class="btn btn-success">View API</a>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init();
</script>
@endsection
@endsection
