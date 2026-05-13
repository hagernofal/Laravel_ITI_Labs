<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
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

            'message' => 'required|string|min:3',
            'user_id' => 'required|exists:users,id',
        ];
    }
    public function messages(): array
    {

        return [
            'message.required' => 'لا يمكنك ترك التعليق فارغاً.',
            'user_id.exists' => 'المستخدم المختار غير موجود.',
        ];
    }
}
