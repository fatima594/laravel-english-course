<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index(){
        return view('user.contact');
    }

  public function store(ContactRequest $request)
{
    // حفظ البيانات في قاعدة البيانات
    Contact::create($request->validated());

    // إعادة التوجيه إلى صفحة "contact.index" بعد إرسال النموذج بنجاح
    return redirect()->back()->with('success', 'Your message has been sent successfully');
}

}
