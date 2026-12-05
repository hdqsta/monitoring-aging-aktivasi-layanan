<?php

namespace App\Observers;

use App\Models\User;
use App\Services\Activity;

class UserObserver
{
    /**
     * Field yang tidak boleh ditulis nilainya ke log (cukup dicatat bahwa berubah).
     */
    protected array $hidden = ['password', 'remember_token'];

    protected array $ignored = ['updated_at', 'created_at', 'remember_token'];

    public function created(User $user): void
    {
        Activity::inLog('users')
            ->performedOn($user)
            ->record("Menambah pengguna: {$user->name} ({$user->email}) sebagai {$user->role}");
    }

    public function updated(User $user): void
    {
        $changes = array_diff_key($user->getChanges(), array_flip($this->ignored));

        if (empty($changes)) {
            return;
        }

        $details = [];
        $properties = [];
        foreach ($changes as $field => $value) {
            if (in_array($field, $this->hidden, true)) {
                $details[] = "{$field} diubah";
                $properties[$field] = 'changed';
                continue;
            }
            $old = $user->getOriginal($field);
            $details[] = "{$field}: " . ($old ?? '(kosong)') . ' → ' . ($value ?? '(kosong)');
            $properties[$field] = ['old' => $old, 'new' => $value];
        }

        Activity::inLog('users')
            ->performedOn($user)
            ->record("Update pengguna: {$user->name} [" . implode(', ', $details) . ']', $properties);
    }

    public function deleted(User $user): void
    {
        Activity::inLog('users')
            ->performedOn($user)
            ->record("Hapus pengguna: {$user->name} ({$user->email}, {$user->role})");
    }
}
