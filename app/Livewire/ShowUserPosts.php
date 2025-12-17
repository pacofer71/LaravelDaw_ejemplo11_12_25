<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ShowUserPosts extends Component
{
    use WithPagination; //Trait para poder hacer la paginacion

    public string $campo="id";
    public string $orden="desc";

    public function render()
    {
        $posts=Post::with('category')
        ->where('user_id', Auth::user()->id)
        ->orderBy($this->campo, $this->orden)
        ->paginate(5);
        return view('livewire.show-user-posts', compact('posts'));
    }
    public function ordenar(string $campo){
        $this->campo=$campo;
        $this->orden=($this->orden=='asc') ? 'desc' : 'asc';                
    }
}
