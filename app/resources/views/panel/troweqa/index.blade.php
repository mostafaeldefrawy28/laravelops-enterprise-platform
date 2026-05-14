@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.troweqa_videos')</h1>
    </div>
</div>

@if(session()->has('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="row mb-3">
    <div class="col-lg-12">
        <a href="{{ route('troweqa.create') }}" class="btn btn-primary">@lang('panel.troweqa_new')</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="width:30%">@lang('panel.troweqa_title')</th>
                <th>@lang('panel.troweqa_preview')</th>
                <th style="width:15%">@lang('panel.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($troweqas as $episode)
            <tr>
                <td>{{ $episode->title }}</td>
                <td>
                    <video width="250" height="140" controls>
                        <source src="{{ asset('storage/' . $episode->video) }}" type="video/mp4">
                        <span>@lang('panel.troweqa_nopreview')</span>
                    </video>
                </td>
                <td>
                    <form action="{{ route('troweqa.destroy', $episode->id) }}" method="POST" onsubmit="return confirm('{{ __('panel.deleteconfirm') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">@lang('panel.delete')</button>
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

@extends('layout.panel-footer')
@endsection
