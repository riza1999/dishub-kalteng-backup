<?php

namespace App\Livewire\Dashboard\SuperAdmin\RateLimit;
use Livewire\Component;
use App\Models\RateLimitLog;

class Index extends Component
{
     public $ip, $note, $duration = 15;

    public function render()
    {
        $logs = RateLimitLog::orderBy('created_at', 'desc')->take(50)->get();
        return view('livewire.dashboard.super-admin.rate-limit.index', compact('logs'));
    }

    public function manualBlock()
    {
        $this->validate([
            'ip' => 'required|ip',
            'duration' => 'required|integer|min:1',
        ]);

        RateLimitLog::create([
            'ip' => $this->ip,
            'type' => 'manual',
            'user_agent' => 'Manual block by superadmin',
            'blocked_until' => now()->addMinutes($this->duration),
            'is_manual' => true,
            'note' => $this->note,
        ]);

        $this->reset(['ip', 'note', 'duration']);
        session()->flash('success', 'IP berhasil diblokir manual.');
    }

    public function unblock($id)
    {
        if ($log = RateLimitLog::find($id)) {
            $log->update(['blocked_until' => null, 'note' => 'dibuka oleh superadmin']);
            session()->flash('success', 'IP berhasil dibuka.');
        }
    }

    public function delete($id)
    {
        if ($log = RateLimitLog::find($id)) {
            $log->delete();
            session()->flash('success', 'Log dihapus.');
        }
    }
}
