<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
//            'epin' => 'required',
            'sponsor' => 'required',
            'position' => 'required|in:left,right',
            'parent_id' => 'nullable',
            'full_name' => 'required',
            'password' => 'required',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required|numeric|unique:users,mobile',
            'confirm_password' => 'required|same:password',
            'bep20_wallet_address' => [
                'required',
                'string',
                'regex:/^0x[a-fA-F0-9]{40}$/',
                'unique:users,bep20_wallet_address',
            ],
            'agent_category_id' => 'nullable|exists:agent_categories,id',
            'deposit_amount' => 'nullable|numeric|min:0',
            'receipt' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ];
    }

    public function messages()
    {
        return [
            'bep20_wallet_address.required' => 'Connected BEP-20 Wallet Address is required',
            'bep20_wallet_address.regex' => 'Please enter a valid BSC / BEP-20 wallet address (starts with 0x and 42 characters)',
            'bep20_wallet_address.unique' => 'This wallet address is already registered with another account',
            'position.required' => 'Please select a placement position (Left or Right)',
            'position.in' => 'Invalid position selected',
            'card_front.required' => 'Adhaar Front Image is required',
            'card_back.required' => 'Adhaar Back Image is required',
            'email.email' => 'Please enter valid email address',
            'adhaar_number.unique' => 'This Adhaar number is already registered',
            'mobile.integer' => 'Invalid Mobile Number',
            'mobile.unique' => 'This Mobile number is already registered',
            'email.unique' => 'This Email is already registered',
            'confirm_password.same' => 'Password does not match',
            'receipt.image' => 'The receipt must be an image (screenshot)',
            'receipt.mimes' => 'The receipt must be a jpeg, png, jpg, gif, svg or webp image',
            'receipt.max' => 'The receipt size must not exceed 4MB',
        ];
    }
}
