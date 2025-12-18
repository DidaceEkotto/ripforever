<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\CommentPublier;

class CommentPublierAvis extends Component
{

    public $page,$content;
    public $commentPublier;

    public function mount($page)
    {
        $this->page = $page;

        if($this->commentPublier){
            $this->content = $this->commentPublier->content;
        }
    }

    public function storeCommentPublier()
    {
        CommentPublier::create([
            'content' => $this->content,
            'status'=>"0",
        ]);
    }

    public function updateCommentPublier()
    {
        $this->commentPublier->update([
            'content' => $this->content,
        ]);
    }
    public function render()
    {
        return view('livewire.admin.comment-publier-avis');
    }
}
