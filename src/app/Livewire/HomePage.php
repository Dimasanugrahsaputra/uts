<?php

namespace App\Livewire;

use App\Models\Contact;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectProgress;
use App\Models\Skill;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class HomePage extends Component
{
    public string $name = '';
    public string $email = '';
    public string $message = '';

    public function sendMessage(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $contact = new Contact();
        $contact->name = $this->name;
        $contact->email = $this->email;
        $contact->message = $this->message;
        $contact->save();

        $this->reset(['name', 'email', 'message']);

        session()->flash('success', 'Pesan berhasil dikirim.');
    }

    public function render()
    {
        return view('livewire.home-page', [
            'profile' => Profile::query()->first(),
            'skills' => Skill::query()->latest()->get(),
            'projects' => Project::query()->latest()->get(),
            'progresses' => ProjectProgress::query()->latest()->get(),
        ]);
    }
}
