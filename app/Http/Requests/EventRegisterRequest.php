<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|max:128',
            'email' => 'required|email',
            'phone_number' => 'required|max:32',
            'gender' => 'required|max:8',
            'country' => 'required|max:32',
            'designation' => 'required|max:32',
            'institute' => 'required|max:128',
            'field_of_expertise' => 'required|max:32',
            'photo' => 'required|mimes:jpg,png',
        ];
    }
}
