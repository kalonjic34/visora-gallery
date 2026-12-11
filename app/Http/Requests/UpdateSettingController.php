<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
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
            'user.username' => ['required', 'max:30', Rule::unique('users', 'username')->ignore($this->user()->getAuthIdentifier())],
            'user.name'=>'nullable|string',
            'user.profile_image'=>'nullable|image',
            'user.cover_image'=>'nullable|image',
            'user.city'=>'nullable|string',
            'user.country'=>'nullable|string',
            'user.about_me'=>'nullable|string',
            'account.email'=>['required','email',Rule::unique('users','email')->ignore($this->user()->getAuthIdentifier())],
            'account.password' => [
                Rule::requiredIf(
                    $this->input('account.email') !== $this->user()->email || !empty($this->input('account.new_password'))
                ),
                function ($attribute, $value, $fail) {
                    if (!empty($value) && !Hash::check($value, $this->user()->password)) {
                        $fail('The password is incorrect');
                    }
                },
            ],
            'account.new_password' => 'confirmed'
        ];
    }
    
    function attributes(){
        return[
            'social.facebook'=>'facebook',
            'social.twitter'=>'twitter',
            'social.instagram'=>'instagram',
            'social.website'=>'website',
            'user.username'=>'username',
            'user.name'=>'name',
            'user.profile_image'=>'profile image',
            'user.cover_image'=>'cover image',
            'user.city'=> 'city',
            'user.country'=>'country',
            'user.about_me'=>'about me',
            'account.email' => 'email',
            'account.password' => 'current password',
            'account.new_password' => 'new password',
        ];
    }

    function get_data(){
        $data= $this->validated();

        $directory =User::makeDirectory();
        $directory = $directory . "/user-" . $this->user()->getAuthIdentifier();

        if($this->hasFile('user.profile_image')){
            $data['user']['profile_image']=$this->file('user.profile_image')->store($directory);
        }
        if($this->hasFile('user.cover_image')){
            $data['user']['cover_image']=$this->file('user.cover_image')->store($directory);
        }
        if (!empty($data['account']['password'])) {
            $data['user']['email'] = $data['account']['email'];
        }
        
        if (!empty($data['account']['new_password'])) {
            $data['user']['password'] = Hash::make($data['account']['new_password']);
        }

        unset($data['account']);

        return $data;
    }
}