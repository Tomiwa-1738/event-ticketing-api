<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isOrganizer();
    }

    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
        ];
    }
}