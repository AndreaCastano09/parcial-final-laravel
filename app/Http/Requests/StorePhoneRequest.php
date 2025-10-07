<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StorePhoneRequest extends FormRequest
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
            'phone_brand' => 'required|string|max:255',
            'phone_model' => 'required|string|max:255',
            'phone_price' => 'required|numeric|min:0',
            'phone_display_size' => 'required|integer|min:1',
            'phone_is_smartphone' => 'required|boolean',
            'barcode' => 'required|string|max:20|unique:phones,barcode',
            'category_id' => 'required|exists:categories,id_category',
        ];
    }
}
