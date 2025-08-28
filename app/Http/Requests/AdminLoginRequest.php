<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminLoginRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

public function rules()
{
    return [
        'email' => 'required|string|email|max:255',  // تأكد من أنك لا تتحقق من `unique` في تسجيل الدخول
        'password' => 'required|string|min:8',  // فقط تحقق من كلمة المرور
    ];
}
public function messages()
{
    return [
        'email.required' => 'يرجى إدخال البريد الإلكتروني.',
        'password.required' => 'يرجى إدخال كلمة المرور.',
        'email.email' => 'يرجى إدخال بريد إلكتروني صالح.',
        'password.min' => 'يجب أن تكون كلمة المرور على الأقل 8 أحرف.',
    ];
}


}
