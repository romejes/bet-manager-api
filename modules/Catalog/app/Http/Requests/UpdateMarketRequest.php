<?php

namespace BetManager\Catalog\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateMarketRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $marketId = $this->route("market_id");

        return [
            "name" => [
                "required",
                "max:100",
                Rule::unique("markets", "name")
                    ->ignore($marketId)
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
