<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteWeeklyRequest extends FormRequest
{
    /**
    * Admin, Officer, and PTL can create note_weekly entries.
     */
    public function authorize(): bool
    {
       $user = $this->user();
        return $user->isAdmin() || $user->isOfficer() || $user->isPTL();
    }

    /**
     * Validation rules for note_weekly creation.
     */
    public function rules(): array
    {
        return [
            'kendala' => 'nullable|string|max:2000',
            'progress' => 'nullable|string|max:2000',
        ];
    }

    /**
     * Workflow Lock: block progress if project's pa_constraint is null.
     * Only enforced for PTL — Admin/Officer can write notes anytime.
     * This is the server-side enforcement — client-side lock in Alpine.js is UX guidance only.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Workflow Lock only applies to PTL
            if (!$this->user()->isPTL()) {
                return;
            }

            $project = $this->route('project'); // Route Model Binding

            // Check both null AND empty string — Excel imports may write '' instead of NULL
            $paConstraint = $project->pa_constraint;
            $paIsEmpty = is_null($paConstraint) || trim($paConstraint) === '' || trim($paConstraint) === '-' || trim($paConstraint) === '----';

            if ($paIsEmpty) {
                $validator->errors()->add(
                    'kendala',
                    'Workflow Lock: Kendala PA wajib diisi dan disimpan terlebih dahulu sebelum dapat mengisi Note Weekly.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'kendala.max' => 'Note Weekly Kendala maksimal 2000 karakter.',
            'progress.max' => 'Note Weekly Progress maksimal 2000 karakter.',
        ];
    }
}
