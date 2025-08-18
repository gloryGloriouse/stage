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
    <label>Title</label>
    <input type="text" name="title"><br/><br/>

    <label for="">Body</label>
    <input type="text" name="body"><br/><br/>

    <label>Choose a profile Picture</label>
    <input type="file" id="avatar" name="avatar" 
     accept="image/png, image/jpeg"><br/><br/>

    <button type="submit">Submit</button>

</form>