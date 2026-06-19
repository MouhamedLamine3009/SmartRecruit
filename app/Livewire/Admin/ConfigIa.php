<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ConfigIa extends Component
{
    public string $promptSysteme = '';
    public string $apiKey = '';
    public string $model = '';

    public function mount()
    {
        $this->promptSysteme = config('services.groq.prompt_systeme', "Vous êtes un assistant de recrutement intelligent. Générez des messages professionnels, empathiques et personnalisés pour les candidats.");
        $this->apiKey = config('services.groq.api_key', '');
        $this->model = config('services.groq.model', 'llama-3.3-70b-versatile');
    }

    public function sauvegarder()
    {
        $this->validate([
            'promptSysteme' => 'required|string|min:20',
            'apiKey' => 'nullable|string',
            'model' => 'required|string',
        ]);

        // Mettre à jour le .env
        $envPath = base_path('.env');
        $envContent = file_get_contents($envPath);

        $envContent = preg_replace('/GROQ_PROMPT_SYSTEME=.*/', 'GROQ_PROMPT_SYSTEME=' . str_replace("\n", "\\n", $this->promptSysteme), $envContent);
        $envContent = preg_replace('/GROQ_API_KEY=.*/', 'GROQ_API_KEY=' . $this->apiKey, $envContent);
        $envContent = preg_replace('/GROQ_MODEL=.*/', 'GROQ_MODEL=' . $this->model, $envContent);

        file_put_contents($envPath, $envContent);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'config_update',
            'description' => 'Configuration IA mise à jour via dashboard',
            'ip_address' => request()->ip(),
        ]);

        session()->flash('config_saved', 'Configuration sauvegardée avec succès.');
    }

    public function render()
    {
        return view('livewire.admin.config-ia');
    }
}

