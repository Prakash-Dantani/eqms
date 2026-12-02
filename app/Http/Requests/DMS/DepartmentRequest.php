<?php

namespace App\Http\Requests\DMS;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DepartmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('department');

        return [

            'department_name' => [
                'required',
                'max:255'
            ],

            'department_code' => [

                'required',

                'max:50',

                Rule::unique('departments', 'department_code')
                    ->ignore($id)

            ],

            'description' => [
                'nullable'
            ],

            'status' => [
                'required',
                'boolean'
            ]

        ];
    }
}
