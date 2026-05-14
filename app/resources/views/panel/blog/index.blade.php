@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.blog')</h1>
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
                <th>@lang('panel.blogtitle')</th>
                <th>@lang('panel.blogcontent')</th>
                <th>@lang('panel.chooseanimage')</th>
                <th>@lang('panel.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
            <tr>
                <td>{{ $blog->title }}</td>
                <td>{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 100) }}</td>
                <td>
                    @if($blog->image)
                    <img src="{{ asset('storage/'.$blog->image) }}" style="max-width: 120px;" alt="">
                    @endif
                </td>
                <td>
                    <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('{{ __('panel.deleteconfirm') }}');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">@lang('panel.delete')</button>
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

@extends('layout.panel-footer')
@endsection