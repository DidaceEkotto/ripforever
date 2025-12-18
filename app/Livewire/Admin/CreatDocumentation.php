<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Str;
use App\Models\Documentation;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class CreatDocumentation extends Component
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

    public function mount($page)
    {
        $this->page = $page;
    }

    public function store()
    {
        $this->validate([
            "title" => "required|min:3",
            "auteur" => "required|min:3",
            "maison_edition" => "nullable|min:3",
            "nombre_de_pages" => "required|min:3",
            "nombre_de_chapitre" => "required|min:2",
            "anne_de_parution" => "required|min:3",
            "image" => "required|mimes:jpg,jpeg,png|max:50048",
            "gratuit_ou_payant" => "required|",
            "prix" => "nullable|numeric|min:3",
            "lien" => "nullable|url",
            "libreries" => "nullable|string|min:3",
            "documents" => "required|mimes:pdf,doc,docx|max:50048",
            "content" => "required|min:10",
        ]);

        $documents = $this->documents;

        $document_name = Str::slug($this->title)
            . '_docs_' . time()
            . '.' . $documents->getClientOriginalExtension();

        $documents->storeAs(
            'front/build/docs',
            $document_name,
            'public'
        );

        $image = $this->image;

        $image_name = Str::slug($this->title)
            . '_docs_' . time()
            . '.' . $image->getClientOriginalExtension();

        $image->storeAs(
            'front/build/docs',
            $image_name,
            'public'
        );




        Documentation::create([
            "admin_id"=>Auth::guard('admin')->user()->id,
            "title" => $this->title,
            "slug" => Str::slug($this->title),
            "auteur" => $this->auteur,
            "maison_edition" => $this->maison_edition,
            "nombre_de_pages" => $this->nombre_de_pages,
            "nombre_de_chapitre" => $this->nombre_de_chapitre,
            "anne_de_parution" => $this->anne_de_parution,
            "image" => "storage/front/build/docs/{$image_name}",
            "gratuit_ou_payant" => $this->gratuit_ou_payant,
            "prix" => $this->prix,
            "lien" => $this->lien,
            "libreries" => $this->libreries,
            "documents" => "storage/front/build/docs/{$document_name}",
            "content" => $this->content,
        ]);

        return redirect()->route('admin.documents.index')->with('success', 'Documentation créée avec succès');
    }
    public function render()
    {
        return view('livewire.admin.creat-documentation');
    }
}
