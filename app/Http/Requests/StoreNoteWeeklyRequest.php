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
     * WORKFLOW LOCK (LAPIS 2 - WORKFLOW LOCK):
     * Memblokir pengisian progres mingguan (Note Weekly Progress) jika data kendala (pa_constraint) bernilai NULL.
     * Hanya diberlakukan untuk level PTL. Admin/Officer dapat menulis kapan saja tanpa terkunci.
     * Penjelasan Lengkap: cheatsheet_sidang.md -> Section 5 (Workflow Lock)
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // CTRL + / : Workflow Lock hanya berlaku ketat untuk PTL
            if (!$this->user()->isPTL()) {
                return;
            }

            // CTRL + / : Mengambil data proyek yang sedang diakses via Route Model Binding
            $project = $this->route('project'); 

            // CTRL + / : Memvalidasi apakah input 'kendala_pa' kosong, null, atau hanya berisi strip '-'
            $paConstraint = $project->pa_constraint;
            $paIsEmpty = is_null($paConstraint) || trim($paConstraint) === '' || trim($paConstraint) === '-' || trim($paConstraint) === '----';

            // CTRL + / : Jika kosong, kembalikan error validasi HTTP 422 untuk menggagalkan transaksi (Locking Act)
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
