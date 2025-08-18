<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        //select * from posts
        $postsFromdb = Post::all(); // collection object
        
        return view('posts.index')->with('posts', $postsFromdb);
    }

    public function show(Post $post){ //type hinting -- route model binding

        //select * from posts where id = $postid

            //$singlePostFromdb = Post::find($postid); // 1 --> model object
            //$singlePostFromdb = Post::findorfail($post); // 1 --> model object
            //$singlePostFromdb = Post::where("id" , $postid)->first();  // 2 --> model object
            //$singlePostFromdb = Post::where("id" , $postid)->get(); // 3 --> collection object

            // if (is_null($singlePostFromdb)){
            //     return to_route('posts.index');
            // }

            // findorfail --> 404 Not found

            //retrieve name from user where id
            $user = User::find($post->user_id);

        return view('posts.show')->with('post' , $post)->with('user' , $user);
    }

    public function create(){
        $users = User::all();
        return view('posts.create')->with('users' , $users);
    }

    public function store(){
        //get user's data
        $title = request()->title;
        $desc = request()->desc;
        $post_creator = request()->creator;

        //store in the database

        // $post = new Post();
        // $post->title = $title;
        // $post->description = $desc;
        // $post->save(); //insert into posts ('title' , 'description')

        Post::create(
            [
                'title' => $title ,
                'description' => $desc ,
                'user_id'=>$post_creator
            ]
        );

        //redirect to posts.index
        return to_route('posts.index');
    }

    public function edit(Post $post){
        $users = User::all();
        return view('posts.edit')->with('users' , $users)->with('post' , $post);
    }

    public function update($postid){
        //get updated data
        $new_title = request()->title;
        $new_description = request()->desc;
        $new_creator = request()->creator;

        //update data in database
            //select or find the post
            //modify the post
        
        $singlePostFromdb = Post::findorfail($postid);
        $singlePostFromdb->update([
            'title' => $new_title,
            'description' => $new_description,
            'user_id' =>$new_creator
        ]);


        //redirect to posts.show
        return to_route('posts.show' , $postid);
    }

    public function destroy($postid){
        //delete from database
            //find post
            //delete post

        $post = Post::find($postid);
        $post->delete();

        //redirect to posts.index
        return to_route('posts.index');
    }
}
