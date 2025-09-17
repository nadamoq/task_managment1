<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            
            'title'=>'required|string|between:3,30',
            'description'=>'nullable|string',
            'priority'=>'required|integer',
            'user_id'=>'integer|exists:users,id'
            
        ];
    }
    public function messages()
    {
        return [
            'required'=>'fill the field',
            'integer'=>'this field must be integer ,char not accepted '
        ];
    }
}
