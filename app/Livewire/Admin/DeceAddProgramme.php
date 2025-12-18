<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class DeceAddProgramme extends Component
{
    use WithFileUploads;

    public $page, $programme_obseque_pdf, $dece,$title;

    public function mount($page, $dece,$title)
    {
        $this->page = $page;
        $this->dece = $dece;
        $this->title = $title;
    }

    public function storePdf()
    {
        $this->validate([
            "programme_obseque_pdf" => "required|mimes:pdf,docx|max:7000"
        ]);

        // Génération nom
        $pdf_name = time() . '-' . Auth::guard('admin')->id() . '.' . $this->programme_obseque_pdf->extension();

        // Enregistrement du fichier
        $path = $this->programme_obseque_pdf->storeAs(
            'front/build/pdf',
            $pdf_name,
            'public'
        );

        // Mise à jour DB
        $this->dece->update([
            "programme_obseque_pdf" => 'storage/' . $path
        ]);

        return redirect($this->page)->with("success", "Informations ajoutées avec succès.");
    }

    public function render()
    {
        return view('livewire.admin.dece-add-programme');
    }
}
