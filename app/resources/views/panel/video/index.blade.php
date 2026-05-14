@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.videos')</h1>
    </div>
</div>

@if(session()->has('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>@lang('panel.videopreview')</th>
                <th>@lang('panel.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($videos as $video)
            <tr>
                <td>
                    <iframe width="250" height="140" src="{{ $video->url }}" frameborder="0" allowfullscreen></iframe>
                </td>
                <td>
                    <form action="{{ route('video.destroy', $video->id) }}" method="POST" onsubmit="return confirm('{{ __('panel.deleteconfirm') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">@lang('panel.delete')</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2">@lang('panel.norecords')</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@extends('layout.panel-footer')
@endsection