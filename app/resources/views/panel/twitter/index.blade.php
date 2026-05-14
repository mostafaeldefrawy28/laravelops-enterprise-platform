@extends('layout.panel-header')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.twitter')</h1>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading" style="display:flex;justify-content:space-between;align-items:center;">
                <span>@lang('panel.twitter_latest5')</span>
                <a href="{{ route('twitter.create') }}" class="btn btn-primary btn-sm">@lang('panel.new')</a>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('panel.twitter_url')</th>
                                <th>@lang('panel.actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td style="word-break:break-all;">
                                    <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer">{{ $post->url }}</a>
                                </td>
                                <td>
                                    <form action="{{ route('twitter.destroy', $post->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-xs" onclick="return confirm('@lang('panel.deleteconfirm')')">
                                            @lang('panel.delete')
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3">@lang('panel.norecords')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="help-block">
                    <small>@lang('panel.twitter_hint')</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layout.panel-footer')
