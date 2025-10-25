<?php
namespace App\Livewire\Post;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $title, $content;

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required',
    ];

    public function submit()
    {

        $this->validate();


        $author = Auth::user()->name;
        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $author,
        ]);


        session()->flash('message', 'Post created successfully!');


        return redirect()->route('posts.index');
    }

    public function cancel()
    {

        return redirect()->route('posts.index');
    }

    public function render()
    {
        return view('livewire.post.create')
            ->layout('layouts.app');
    }
}
