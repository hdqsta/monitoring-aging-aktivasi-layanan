<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class UpdateProgressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Authorization delegated to ProjectPolicy::update().
     */
    public function authorize(): bool
    {
        $project = $this->route('project');
        return Gate::allows('update', $project);
    }

    /**
     * Get the validation rules that apply to the request.
     * These are the manual fields PTL is allowed to update.
     */
    public function rules(): array
    {
        return [
            'pa_constraint' => 'required|string|max:500',
            'target_rfs' => 'nullable|date',
            'ptl_confirmation' => 'nullable|string|max:100',
            'ptl_disposition' => 'nullable|string|max:255',
            'status' => 'nullable|in:On Progress,Terkendala,Selesai',
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'pa_constraint.required' => 'Kendala PA wajib diisi. Jika tidak ada kendala, pilih "Tidak Ada Kendala".',
        ];
    }
}
