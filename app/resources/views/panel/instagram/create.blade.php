@extends('layout.panel-header')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.instagram_add')</h1>
    </div>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin:0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading">@lang('panel.instagram_add')</div>
            <div class="panel-body">
                <form action="{{ route('instagram.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>@lang('panel.instagram_url')</label>
                        <textarea class="form-control" name="url" rows="3" placeholder="https://www.instagram.com/p/..." required>{{ old('url') }}</textarea>
                        <p class="help-block">@lang('panel.instagram_url_help')</p>
                    </div>

                    <div class="form-group">
                        <label>صورة (اختياري) لعرضها داخل الموقع</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        <p class="help-block">انستجرام بيمنع العرض داخل iframe، فالموقع بيعرض صورة + زر "فتح المنشور".</p>
                    </div>

                    <button type="submit" class="btn btn-success">@lang('panel.save')</button>
                    <a href="{{ route('instagram.index') }}" class="btn btn-default">@lang('panel.view')</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layout.panel-footer')
