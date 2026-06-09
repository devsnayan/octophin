<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventMailRequest extends FormRequest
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
            '_event' => 'required',
            'event_mail_subject' => 'required|max:128',
            'event_mail_body' => 'required',
        ];
    }
}
