<?php

namespace App\Http\Requests;

use App\Models\ApplicationDocument;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('application'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'type' => [
                'required',
                Rule::in(array_keys(ApplicationDocument::TYPES)),
            ],
            'document' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],
        ];
        // The ID picture must be an image, not a PDF.
        if ($this->input('type') === 'id_photo') {
            $rules['document'] = [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'document.max' => 'The file must not be larger than 2 MB.',
            'document.mimes' => 'Only PDF, JPG and PNG files are allowed.',
        ];
    }
}
