<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateChartOfAccountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('chart_of_accounts', 'code')->ignore($this->route('chartOfAccount')),
            ],
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'category_coa_id' => 'required|exists:category_coa,id',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Account code is required.',
            'code.unique' => 'Account code already exists.',
            'name.required' => 'Account name is required.',
            'type.required' => 'Account type is required.',
            'category_coa_id.required' => 'Category is required.',
            'category_coa_id.exists' => 'Selected category does not exist.',
        ];
    }
}
