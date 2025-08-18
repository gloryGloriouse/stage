@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach 
        </ul>
    </div>   
@endif
<form method="POST" action="{{url('posts')}}">
    @csrf
    <h1>Create a Post</h1>
    <label>Title</label>
    <input type="text" name="title">

    <label for="">Body</label>
    <input type="text" name="body">

    <button type="submit">Submit</button>

</form>