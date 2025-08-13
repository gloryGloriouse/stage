
 @foreach ($posts as $post)
     <h2>{{$post->title}}</h2>
     <a href= "{{url('edit_posts' . '/' . $post->id)}}">Edit</a>
     <a href= "{{url('delete_post' . '/' . $post->id)}}">Delete</a>
 @endforeach