@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">إضافة صورة</h1>
    </div>
</div>

@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('photo.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>إختر الألبوم</label>
        <select name="album_id" class="form-control">
            <option value="">-- اختر ألبوم --</option>
            @foreach($albums as $album)
            <option value="{{ $album->id }}">{{ $album->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label>أو أنشئ ألبوم جديد</label>
        <input type="text" name="new_album" class="form-control" placeholder="اسم الألبوم الجديد">
    </div>
    <div class="form-group">
        <label>عنوان الصورة</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
    </div>
    <div class="form-group">
        <label>اختر صورة</label>
        <input type="file" name="image" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">رفع</button>
</form>

@extends('layout.panel-footer')
@endsection