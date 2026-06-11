<?php

namespace App\Livewire\Candidat;

use Livewire\Component;
use Livewire\WithFileUploads;

class UploadCv extends Component
{
    use WithFileUploads;

    public $cv;
    public $lettre_motivation;

    public bool $scanning = false;
    public bool $scanComplete = false;
    public string $scanResult = '';

    public function updatedCv()
    {
        $this->validate([
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $this->scanning = true;
        $this->scanComplete = false;

        // Simuler le scanning IA
        $this->dispatch('start-scan');
    }

    public function updatedLettreMotivation()
    {
        // Optionnel: validation si l'utilisateur fournit aussi la lettre.
        $this->validate([
            'lettre_motivation' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);
    }

    public function finishScan()
    {
        $this->scanning = false;
        $this->scanComplete = true;
        $this->scanResult = 'CV analysé avec succès. Score de pertinence estimé : ' . rand(65, 95) . '%';
    }

    public function render()
    {
        return view('livewire.candidat.upload-cv');
    }
}

