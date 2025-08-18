<form method="POST" action="{{url('update_post/'. $post->id)}}">
    @csrf<h1>Edit a Post</h1>
    <label>Title</label>
    <input type="text" name="title"><br/>

    <label for="">Body</label>
    <input type="text" name="body"><br/>

    <button type="submit">Submit</button>

</form>