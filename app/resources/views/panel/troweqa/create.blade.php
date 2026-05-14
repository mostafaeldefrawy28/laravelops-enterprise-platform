@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.troweqa_new')</h1>
    </div>
</div>

@include('errors.errors')

<form id="troweqa-upload-form" action="{{ route('troweqa.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label for="title">@lang('panel.troweqa_title')</label>
        <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="form-group">
        <label for="video">@lang('panel.troweqa_video')</label>
        <input type="file" name="video" id="video" class="form-control" accept="video/*" required>
    </div>

    <div class="form-group">
        <div class="progress">
            <div id="upload-progress" class="progress-bar" role="progressbar" style="width: 0%;">0%</div>
        </div>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary btn-block">@lang('panel.save')</button>
    </div>
</form>

<script>
// Handle asynchronous upload with progress bar to provide user feedback
document.getElementById('troweqa-upload-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const url = form.action;
    const formData = new FormData(form);
    const xhr = new XMLHttpRequest();
    const progressBar = document.getElementById('upload-progress');
    xhr.open('POST', url, true);
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    // Update progress bar as the file uploads
    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            const percentComplete = (e.loaded / e.total) * 100;
            progressBar.style.width = percentComplete.toFixed(2) + '%';
            progressBar.textContent = Math.round(percentComplete) + '%';
        }
    });
    xhr.onload = function() {
        if (xhr.status === 200 || xhr.status === 201) {
            // Redirect to index page after successful upload
            window.location.href = '{{ route('troweqa.index') }}';
        } else {
            alert('حدث خطأ أثناء الرفع، الرجاء المحاولة مرة أخرى.');
            progressBar.style.width = '0%';
            progressBar.textContent = '0%';
        }
    };
    xhr.onerror = function() {
        alert('تعذر الاتصال بالخادم.');
        progressBar.style.width = '0%';
        progressBar.textContent = '0%';
    };
    xhr.send(formData);
});
</script>

@extends('layout.panel-footer')
@endsection
