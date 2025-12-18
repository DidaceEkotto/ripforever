<?php

namespace App\Livewire\Front;

use Livewire\Component;
use App\Models\SaveEmail;
use Illuminate\Support\Facades\Mail;

class Newsletter extends Component
{

    public $email, $page;
    public function mount($page)
    {
        $this->page = $page;
    }
    public function sendNewsletter()
    {
        $this->validate([
            'email' => 'required|email',
        ],[
            'email.required' => 'Votre adresse email',
            'email.email' => 'Adresse email invalide',
        ]);
        $news = new SaveEmail();
        $news->email = $this->email;
        $news->status = "1";
        $news->save();

        $data["titre"] = "Inscription à la newsletter  ";
        $data['email'] = $this->email;
        $data['email_send'] = "contacts.jamafinance@gmail.com";
        $data['indicatif'] = "+237";

        Mail::send('emails.save_email', $data, function ($message) use ($data) {
            $message->to($data["email_send"], $data["email_send"])
                    ->subject($data["titre"]);
        });

        return redirect($this->page)->with('success', 'Merci pour votre inscription à notre newsletter.');
    }
    public function render()
    {
        return view('livewire.front.newsletter');
    }
}
