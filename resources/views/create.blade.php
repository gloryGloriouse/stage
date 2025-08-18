@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach 
        </ul>
    </div>   
@endif
<form method="POST" action="{{url('posts')}}" enctype="multipart/form-data">
    @csrf

    <h2>Create a Post</h2>
    <label>Title</label>
    <input type="text" name="title"><br/><br/>

    <label>Body</label>
    <input type="text" name="body"><br/><br/>

    <button type="submit">Submit</button>
</form>