<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use App\Models\Documentation;

class EditeDocumentation extends Component
{
    use WithFileUploads;

    public $title;
    public $slug;
    public $auteur;
    public $maison_edition;
    public $nombre_de_pages;
    public $nombre_de_chapitre;
    public $anne_de_parution;
    public $image;
    public $gratuit_ou_payant;
    public $prix;
    public $libreries;
    public $documents;
    public $content;
    public $lien;
    public $page;
    public $documentation;

    public function mount($page, $documentation)
    {
        $this->page = $page;
        $this->documentation = $documentation;
    }

    public function store()
    {
        $this->validate([
            "title" => "required|min:3",
            "auteur" => "required|min:3",
            "maison_edition" => "required|min:3",
            "nombre_de_pages" => "required|min:3",
            "nombre_de_chapitre" => "required|min:3",
            "anne_de_parution" => "required|min:3",
            "image" => "nullable|mimes:jpg,jpeg,png|max:50048",
            "gratuit_ou_payant" => "required",
            "prix" => "required|min:3",
            "lien" => "nullable|url",
            "libreries" => "required",
            "documents" => "nullable|mimes:pdf,doc,docx|max:50048",
            "content" => "required|min:10",
        ]);

        if ($this->documents) {
            $documents = $this->documents;
            $document_name = Str::slug($this->title).'_docs_'.time().'.' . $documents->getClientOriginalExtension();
            $documents->storeAs('storage/front/build/docs', $document_name);
        }

        if ($this->image) {
            $image = $this->image;
            $image_name = time().'.' . $image->getClientOriginalExtension();
            $image->storeAs('storage/front/build/images', $image_name);
        }

        $this->documentation->update([
            "title" => $this->title,
            "slug" => Str::slug($this->title),
            "auteur" => $this->auteur,
            "maison_edition" => $this->maison_edition,
            "nombre_de_pages" => $this->nombre_de_pages,
            "nombre_de_chapitre" => $this->nombre_de_chapitre,
            "anne_de_parution" => $this->anne_de_parution,
            "image" => $this->image ? "storage/front/build/docs/{$image_name}" : $this->documentation->image,
            "gratuit_ou_payant" => $this->gratuit_ou_payant,
            "prix" => $this->prix,
            "lien" => $this->lien,
            "libreries" => $this->libreries,
            "documents" => $this->documents ? "storage/front/build/docs/{$document_name}" : $this->documentation->documents,
            "content" => $this->content,
        ]);

        return redirect($this->page)->with('success', 'Documentation modifiée avec succès');
    }

    public function render()
    {
        return view('livewire.admin.edite-documentation');
    }
}
