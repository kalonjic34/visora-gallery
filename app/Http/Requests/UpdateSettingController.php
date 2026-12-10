<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class UpdateSettingController extends FormRequest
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
        
        return[
            'social.*'=>'nullable|url',
            'options.disable_comments'=>'boolean',
            'options.moderate_comments'=>'boolean',
            'options.email_notification'=>'nullable',
        ];
    }
    
    function attributes(){
        return[
            'social.facebook'=>'facebook',
            'social.twitter'=>'twitter',
            'social.instagram'=>'instagram',
            'social.website'=>'website',
        ];
    }

    function get_data(){
        return $this->validated();
    }
}