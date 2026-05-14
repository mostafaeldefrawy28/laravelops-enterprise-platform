@extends('layout.panel-header')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.twitter_add')</h1>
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
            <div class="panel-heading">@lang('panel.twitter_add')</div>
            <div class="panel-body">
                <form action="{{ route('twitter.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>@lang('panel.twitter_url')</label>
                        <textarea class="form-control" name="url" rows="3" placeholder="https://x.com/.../status/..." required>{{ old('url') }}</textarea>
                        <p class="help-block">@lang('panel.twitter_url_help')</p>
                    </div>

                    <button type="submit" class="btn btn-success">@lang('panel.save')</button>
                    <a href="{{ route('twitter.index') }}" class="btn btn-default">@lang('panel.view')</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layout.panel-footer')
