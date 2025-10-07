<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\UpdatePhoneRequest;

class UpdatePhoneRequest extends FormRequest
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
            'phone_brand' => 'nullable|string|max:255',
            'phone_model' => 'nullable|string|max:255',
            'phone_price' => 'nullable|numeric|min:0',
            'phone_display_size' => 'nullable|integer|min:1',
            'phone_is_smartphone' => 'nullable|boolean',
            'barcode' => 'sometimes|string|max:20|unique:phones,barcode,' . $this->phone->id_phone . ',id_phone',
            'category_id' => 'sometimes|exists:categories,id_category',
        ];
    }
}
