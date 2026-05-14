@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.createcontent')</h1>
    </div>
</div>
@include('errors.errors')

<form action="{{route('content.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <select name="catagory" class="form-control">
            <option value="">@lang('panel.choosemaincatagory')</option>
            @foreach($catagories as $cat)
            <option value="{{$cat->id}}">{{$cat->name}}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <select name="catagory" class="form-control">
            <option value="">@lang('panel.choosesubcatagory')</option>
            @foreach($subcatagories as $cat)
            <option value="{{$cat->id}}">{{$cat->name}}</option>
            @endforeach
        </select>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="">@lang('panel.title')</label>
                <input type="text" name="name" class="form-control">
            </div>
            <div class="form-group">
                <label for="">@lang('panel.descreption')</label>
                <textarea name="descreption" class="form-control" rows="15"></textarea>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="">@lang('panel.arabictitle')</label>
                <input type="text" name="name_ar" class="form-control">
            </div>
            <div class="form-group">
                <label for="">@lang('panel.arabicdescreption')</label>
                <textarea name="descreption_ar" class="form-control" rows="15"></textarea>
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="">@lang('panel.mainphoto')</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="form-group">
        <label for="">@lang('panel.extraphotos')</label>
        <input type="file" name="images[]" class="form-control" multiple>
    </div>

    <div class="form-group">
        <input type="submit" value="@lang('form.submit')" class="btn btn-primary btn-block">
    </div>
</form>



@extends('layout.panel-footer')
@endsection