<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Percakapan;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.chat-layout')]
class DaftarChat extends Component
{
    public $search = ''; // Variabel untuk pencarian

    public function render()
    {
        $user = Auth::user();
        $role = $user->role;

        $chats = Percakapan::query()
            // Logika Search: Filter berdasarkan nama lawan bicara
            ->when($this->search, function($query) use ($role) {
                $query->whereHas($role === 'dokter' ? 'pasien' : 'dokter', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%');
                });
            })
            // Logika Data Chat
            ->when($role === 'dokter', function ($query) use ($user) {
                $query->where('dokter_id', $user->id)->with('pasien'); 
            })
            ->when($role === 'pasien', function ($query) use ($user) {
                $query->where('pasien_id', $user->id)->with('dokter');
            })
            // Sorting: Tanggal terbaru selalu paling atas
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('livewire.daftar-chat', [
            'chats' => $chats,
            'role'  => $role
        ]);
    }
}