<?php

namespace BetManager\Catalog\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCompetitionScopeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $competitionId = $this->route("competition_scope_id");

        return [
            "name" => [
                "required",
                "max:100",
                Rule::unique("competition_scopes", "name")
                    ->ignore($competitionId)
            ]
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
