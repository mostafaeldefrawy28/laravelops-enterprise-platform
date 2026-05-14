@if(session()->has('success'))
<div class='alert alert-success'>
    <strong> {{ session()->get('success') }}</strong>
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