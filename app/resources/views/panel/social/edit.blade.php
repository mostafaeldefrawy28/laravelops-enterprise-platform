@extends('layout.panel-header')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.latestnews_settings')</h1>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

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
            <div class="panel-heading">@lang('panel.latestnews_settings')</div>
            <div class="panel-body">
                <form action="{{ route('social.update') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>@lang('panel.twitter_timeline_url')</label>
                        <input type="url" class="form-control" name="twitter_timeline_url" value="{{ old('twitter_timeline_url', $settings->twitter_timeline_url) }}" placeholder="https://twitter.com/YourAccount">
                        <p class="help-block">@lang('panel.twitter_timeline_help')</p>
                    </div>

                    <button type="submit" class="btn btn-success">@lang('panel.save')</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layout.panel-footer')
