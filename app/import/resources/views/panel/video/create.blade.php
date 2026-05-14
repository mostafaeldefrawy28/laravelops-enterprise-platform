@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.createcontent')</h1>
    </div>
</div>
@include('errors.errors')

<form action="{{route('video.store')}}" method="POST" enctype="multipart/form-data">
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

    <div class="form-group">
        <label for="">@lang('panel.youtubelink')</label>
        <p class="text-danger">@lang('panel.youtubelinkwarning')</p>
        <p>https://www.youtube.com/watch?v=<mark class="text-warning">tAGnKpE4ddNCI</mark></p>
        <input type="text" name="url" class="form-control" value="{{old('url')}}" placeholder="RrEG2JrmvBc" required>
    </div>

    <div class="form-group">
        <input type="submit" value="@lang('form.submit')" class="btn btn-primary btn-block">
    </div>
</form>



@extends('layout.panel-footer')
@endsection