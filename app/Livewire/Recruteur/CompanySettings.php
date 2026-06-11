<?php

namespace App\Livewire\Recruteur;

use App\Models\Entreprise;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class CompanySettings extends Component
{
    use WithFileUploads;

    public ?int $entrepriseId = null;
    public string $nom = '';
    public string $adresse = '';
    public string $description = '';
    public string $ambitions = '';
    public string $site_web = '';
    public $logo; // temporary uploaded file
    public ?string $existingLogo = null;

    public function mount()
    {
        $user = Auth::user();
        $entreprise = $user->entreprise;

        if ($entreprise) {
            $this->entrepriseId = $entreprise->id;
            $this->nom = $entreprise->nom;
            $this->adresse = $entreprise->adresse ?? '';
            $this->description = $entreprise->description ?? '';
            $this->ambitions = $entreprise->ambitions ?? '';
            $this->site_web = $entreprise->site_web ?? '';
            $this->existingLogo = $entreprise->logo;
        }
    }

    public function save()
    {
        $user = Auth::user();

        $rules = [
            'nom'        => 'required|string|max:255',
            'adresse'    => 'nullable|string|max:500',
            'description'=> 'nullable|string|max:5000',
            'ambitions'  => 'nullable|string|max:5000',
            'site_web'   => 'nullable|url|max:255',
        ];

        if ($this->logo) {
            $rules['logo'] = 'image|max:2048'; // 2MB max
        }

        $validated = $this->validate($rules);

        $data = [
            'user_id'     => $user->id,
            'nom'         => $validated['nom'],
            'adresse'     => $validated['adresse'] ?? null,
            'description' => $validated['description'] ?? null,
            'ambitions'   => $validated['ambitions'] ?? null,
            'site_web'    => $validated['site_web'] ?? null,
        ];

        if ($this->logo) {
            // Delete old logo if exists
            if ($this->existingLogo && Storage::disk('public')->exists($this->existingLogo)) {
                Storage::disk('public')->delete($this->existingLogo);
            }

            $path = $this->logo->store('logos', 'public');
            $data['logo'] = $path;
            $this->existingLogo = $path;
            $this->logo = null;
        }

        Entreprise::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        session()->flash('success', 'Profil entreprise mis a jour avec succes.');
    }

    public function render()
    {
        return view('livewire.recruteur.company-settings');
    }
}
