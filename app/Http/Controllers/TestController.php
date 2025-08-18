<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostStoreRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\storage;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $user = User::find(1);

        $post = new Post();
        $post->title = $request->title;
        $post->body = $request->body;

        $user->posts()->save($post);
        /*$profile = Profile::find(2);
        $user = $profile->user;igle loading
        $user = User::with('profile')->find(1);
        return $user->profile;

        /*$user = User::find(2);
        $profile = $user->profile;
        return $profile;

        $posts = DB::table('posts')->get();
        return view('test',compact('posts'));

        $name ='code with glory';
        $isAdmin = false;
        return view('test',compact('name','isAdmin'));

        $posts = DB::table('posts')->where('title','=','glory')->get();
        return $posts;*/
    }

    public function show($id)
    {
        //$posts = DB::table('posts')->where('id',$id)->first();
        $post = Post::find($id);
        return $post;
    }

    public function store(PostStoreRequest $request)
    {
        /*DB::table('posts')->insert([
            'title' => $request->title,
            'body' => $request->body
        ]);*/

        storage::disk('local')->put('example.txt','Mon contents de text');
        
        $post = new Post();
        $post->title = $request->title;
        $post->body = $request->body;
        $post->save();

        $posts = DB::table('posts')->get();
        return $posts;
    }

    public function create(Request $request)
    {
        return view('create');
    }

    public function edit($id)
    {
        //$post = DB::table('posts')->where('id',$id)->first();

        $post = Post::find($id);
        return view('edit',compact('post'));
    }

    public function update($id, Request $request)
    {
        /*DB::table('posts')->where('id',$id)->update([
            'title' => $request->title,
            'body' => $request->body 
        ]);*/
        $post = Post::find($id);

        $post->title = $request->title;
        $post->body = $request->body;
        $post->save();

        return 'post has been Updated';
    }
    public function destroy($id, Request $request)
    {
        $post = Post::find($id);

        $this->authorize('delete',$post);
        $post->delete();

        return 'Post Deleted';
       // DB::table('posts')->where('id',$id)->delete();
        
       /* if(Gate::allows('delete-post',$post)){
            $post->delete();
            return 'Post deleted';
        }*/
       
    }

}
