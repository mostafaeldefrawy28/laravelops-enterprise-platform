@extends('layout.panel-header')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.instagram')</h1>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-default">
            <div class="panel-heading" style="display:flex;justify-content:space-between;align-items:center;">
                <span>@lang('panel.instagram_latest5')</span>
                <a href="{{ route('instagram.create') }}" class="btn btn-primary btn-sm">@lang('panel.new')</a>
            </div>
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('panel.image')</th>
                                <th>@lang('panel.instagram_url')</th>
                                <th>@lang('panel.actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>
                                <td style="width:120px;">
                                    @if(!empty($post->image))
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="instagram" style="max-width:100px;max-height:80px;object-fit:cover;border-radius:6px;">
                                    @else
                                        <span style="color:#999;">-</span>
                                    @endif
                                </td>
                                <td style="word-break:break-all;">
                                    <a href="{{ $post->url }}" target="_blank" rel="noopener noreferrer">{{ $post->url }}</a>
                                </td>
                                <td>
                                    <form action="{{ route('instagram.destroy', $post->id) }}" method="POST" style="display:inline;">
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
                                <td colspan="4">@lang('panel.norecords')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="help-block">
                    <small>@lang('panel.instagram_hint')</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layout.panel-footer')
