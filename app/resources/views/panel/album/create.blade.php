@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">إضافة ألبوم</h1>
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

<form action="{{ route('album.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>اسم الألبوم:</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <button type="submit" class="btn btn-primary">حفظ</button>
</form>

@extends('layout.panel-footer')
@endsection