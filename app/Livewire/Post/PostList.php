<?php

namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\Post;

class PostList extends Component
{
    public $posts;
    public $editingPost = null;
    public $title, $content, $author;

    public function mount()
    {

        $this->posts = Post::all();
    }

    public function delete($id)
    {

        $post = Post::find($id);
        if ($post) {
            $post->delete();
            $this->posts = Post::all();
        }
    }

    public function edit($id)
    {

        $post = Post::findOrFail($id);
        $this->editingPost = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        $this->author = $post->author;
    }

    public function updatePost()
    {
        // Validate form inputs before updating the post
        $this->validate([
            'title' => 'required|min:3',
            'content' => 'required',
        ]);

        // Find the post and update its data
        $post = Post::find($this->editingPost);
        if ($post) {
            $post->update([
                'title' => $this->title,
                'content' => $this->content,
                'author' => $this->author,
            ]);
            session()->flash('message', 'Post updated successfully!');
        }

        // Refresh the posts list after update
        $this->posts = Post::all();
    }

    public function render()
    {
        return view('livewire.post.post-list')
            ->layout('layouts.app');
    }
}
