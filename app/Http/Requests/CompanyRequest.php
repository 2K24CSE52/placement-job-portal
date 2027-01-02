<?php

namespace App\Http\Requests;

use App\Models\Company;
use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        $company = $this->user()->company;

        return $this->isMethod('post')
            ? $this->user()->can('create', Company::class)
            : $company !== null && $this->user()->can('update', $company);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $need = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'name' => [$need, 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'website' => ['nullable', 'url', 'max:255'],
        ];
    }
}
