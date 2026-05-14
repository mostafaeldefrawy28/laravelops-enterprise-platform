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

    <!--
        Additional fields to support purchasing and reading books.
        "purchase_link": URL for buying the book.
        "read_link": URL for reading the book online.
        "book_pdf": PDF file upload for offline reading.
    -->
    <div class="form-group">
        <label for="purchase_link">@lang('panel.buy_link')</label>
        <input type="url" name="purchase_link" id="purchase_link" class="form-control" placeholder="https://example.com/your-book">
    </div>
    <div class="form-group">
        <label for="read_link">@lang('panel.read_link')</label>
        <input type="url" name="read_link" id="read_link" class="form-control" placeholder="https://example.com/read-your-book">
    </div>
    <div class="form-group">
        <label for="book_pdf">@lang('panel.read_pdf')</label>
        <input type="file" name="book_pdf" id="book_pdf" class="form-control" accept="application/pdf">
    </div>

    <div class="form-group">
        <label for="">@lang('panel.extraphotos')</label>
        <input type="file" name="images[]" class="form-control" multiple>
    </div>

    <div class="form-group">
        <input type="submit" value="@lang('panel.save')" class="btn btn-primary btn-block">
    </div>
</form>



@extends('layout.panel-footer')
@endsection