@extends('layout.panel-header')
@section('content')

<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">الصور</h1>
        <a href="{{ route('photo.create') }}" class="btn btn-primary">إضافة صورة</a>
    </div>
</div>

@if(session()->has('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الألبوم</th>
                <th>العنوان</th>
                <th>الصورة</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @forelse($photos as $photo)
            <tr>
                <td>{{ $photo->album->name }}</td>
                <td>{{ $photo->title }}</td>
                <td>
                    @if($photo->image)
                    <img src="{{ asset('storage/'.$photo->image) }}" style="max-width: 120px;" alt="">
                    @endif
                </td>
                <td>
                    <form action="{{ route('photo.destroy',$photo->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">لا توجد صور</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@extends('layout.panel-footer')
@endsection