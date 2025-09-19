<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            //
            'user_id'         => ['required','exists:users,id'],
            'vehicle_id'      => ['required','exists:vehicles,id'],
            'wash_package_id' => ['required','exists:wash_packages,id'],
            'scheduled_date'  => ['required','date','after_or_equal:today'],
            'scheduled_time'  => ['required','date_format:H:i'],
            'addon_ids'       => ['array'],
            'addon_ids.*'     => ['exists:addons,id'],
            'note'            => ['nullable','string'],
            'with_tax'        => ['sometimes','boolean'],
        ];
    }
}
