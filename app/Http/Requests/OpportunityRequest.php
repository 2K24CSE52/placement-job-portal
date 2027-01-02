<?php

namespace App\Http\Requests;

use App\Models\Opportunity;
use Illuminate\Foundation\Http\FormRequest;

class OpportunityRequest extends FormRequest
{
    public function authorize(): bool
    {
        $opportunity = $this->route('opportunity');

        return $opportunity
            ? $this->user()->can('update', $opportunity)
            : $this->user()->can('create', Opportunity::class);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $need = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'title' => [$need, 'string', 'max:255'],
            'description' => [$need, 'string', 'max:10000'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:draft,active,closed'],
            'skills' => ['sometimes', 'array', 'max:30'],
            'skills.*' => ['string', 'max:50'],
        ];
    }
}
