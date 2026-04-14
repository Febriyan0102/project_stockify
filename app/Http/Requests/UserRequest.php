<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array {
        $id = $this->route('user');
        return [
            'name'      => 'required|string|max:255',
            'email'     => "required|email|unique:users,email,{$id}",
            'password'  => $id ? 'nullable|string|min:8|confirmed' : 'required|string|min:8|confirmed',
            'role'      => 'required|in:admin,manager,staff',
            'is_active' => 'boolean',
        ];
    }
}