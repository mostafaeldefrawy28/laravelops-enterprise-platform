@extends('layout.panel-header')
@section('content')
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header">@lang('panel.createblog')</h1>
    </div>
    <!-- /.col-lg-12 -->
</div>
<!-- /.row -->


<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote-bs4.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.9/summernote-bs4.js"></script>

<!-- Page Heading -->
@if(session()->has('message'))
<div class='alert alert-success'>
    <strong> {{ session()->get('message') }}</strong>
</div>
@endif
@if($errors->any())
<div class='alert alert-danger'>
    @foreach($errors->all() as $error)
    <strong>
        <li>{{ $error }}</li>
    </strong>
    @endforeach
</div>
@endif

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <form action="{{route('blog.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <input type="text" name="title" class="form-control" placeholder="@lang('panel.blogtitle')"
                    value="{{old('title')}}">
            </div>
            <div class="form-group">
                <textarea class="form-control" id="summernote" name="content" value="">{{ old('content') }}</textarea>
            </div>

            <div class="form-group">
                <label for="img">@lang('panel.chooseanimage')</label>
                <input class="form-control" type="file" name="image">
            </div>
            <div class="form-group">
                <input type="submit" value="@lang('panel.save')" class="form-control btn btn-danger btn-block" value="">
            </div>
        </form>
    </div>
</div>
<script>
$('#summernote').summernote({
    placeholder: "@lang('panel.blogcontent')",
    tabsize: 5,
    height: 200
});

</script>

</div> <!-- /.container-fluid -->
</div><!-- End of Main Content -->
</div><!-- End of Content Wrapper -->
</div><!-- End of Page Wrapper -->

</body>

</html>

@extends('layout.panel-footer')
@endsection