@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.contents')</h1>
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
                <th>@lang('panel.title')</th>
                <th>@lang('panel.mainphoto')</th>
                <th>@lang('panel.descreption')</th>
                <th>@lang('panel.actions')</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contents as $content)
            <tr>
                <td>{{ $content->name_ar ?? $content->name }}</td>
                <td>
                    @if($content->image)
                    <img src="{{ asset('storage/'.$content->image) }}" style="max-width: 120px;" alt="">
                    @endif
                </td>
                <td>{{ \Illuminate\Support\Str::limit(strip_tags($content->descreption_ar ?? $content->descreption), 100) }}</td>
                <td>
                    <form action="{{ route('content.destroy', $content->id) }}" method="POST" onsubmit="return confirm('{{ __('panel.deleteconfirm') }}');">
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