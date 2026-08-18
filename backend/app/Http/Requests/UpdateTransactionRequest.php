<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTransactionRequest extends FormRequest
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
            'date' => 'required|date',
            'chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'desc' => 'required|string|max:255',
            'debit' => 'required|numeric|min:0',
            'credit' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Transaction date is required.',
            'chart_of_account_id.required' => 'Account is required.',
            'chart_of_account_id.exists' => 'Selected account does not exist.',
            'desc.required' => 'Description is required.',
            'debit.required' => 'Debit amount is required.',
            'credit.required' => 'Credit amount is required.',
        ];
    }
}
