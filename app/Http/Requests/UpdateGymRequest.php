<?php

namespace App\Http\Requests;

class UpdateGymRequest extends StoreGymRequest
{
    public function authorize(): bool
    {
        $gym = $this->route('gym');

        return $gym && ($this->user()?->can('update', $gym) ?? false);
    }

    public function rules(): array
    {
        $rules = parent::rules();

        $rules['profession_license'] = [
            'sometimes',
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ];

        $rules['establishment_certificate'] = [
            'sometimes',
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ];

        $rules['commercial_registration'] = [
            'sometimes',
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ];

        return $rules;
    }
}
