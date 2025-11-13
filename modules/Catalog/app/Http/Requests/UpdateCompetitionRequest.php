<?php

namespace BetManager\Catalog\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCompetitionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $competitionId = $this->route("competition_id");

        return [
            "name" => [
                "required",
                "max:50",
                Rule::unique("competitions", "name")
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
