<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ShowUserPosts extends Component
{
    use WithPagination; //Trait para poder hacer la paginacion

    public string $campo="id";
    public string $orden="desc";

    public string $buscar="";
    #[On('evtPostCreado')]
    public function render()
    {
        $posts=Post::select('posts.*')
        ->join('categories', 'posts.category_id', 'categories.id')
        ->with('category')
        ->where('posts.user_id', Auth::id())
        ->where(function($q){
            $q->where('posts.titulo', 'like', "%{$this->buscar}%")
            ->orWhere('posts.contenido', 'like', "%{$this->buscar}%")
            ->orWhere('posts.estado', 'like', "%{$this->buscar}%")
            ->orWhere('categories.nombre', 'like', "%{$this->buscar}%");
        })
        ->where('user_id', Auth::user()->id)
        
        ->orderBy(
            $this->campo==='category' ? 'categories.nombre' : $this->campo,
            $this->orden
        )
        ->paginate(5);
        return view('livewire.show-user-posts', compact('posts'));
    }
    //Si queremos buscar por todo el documento independientemente de la pagina
    public function updatingBuscar(){
        $this->resetPage();
    }
    public function ordenar(string $campo){
        $this->campo=$campo;
        $this->orden=($this->orden=='asc') ? 'desc' : 'asc';                
    }
}
