@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">الألبومات</h1>
        <a href="{{ route('album.create') }}" class="btn btn-primary">إضافة ألبوم جديد</a>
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
                <th>الاسم</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($albums as $album)
            <tr>
                <td>{{ $album->name }}</td>
                <td>
                    <form action="{{ route('album.destroy', $album->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="2">لا توجد ألبومات</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@extends('layout.panel-footer')
@endsection