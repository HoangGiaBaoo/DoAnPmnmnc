<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->only('newsletter_email'), [
            'newsletter_email' => ['required', 'email', 'max:100', 'unique:newsletter_subscribers,email'],
        ], [
            'newsletter_email.required' => 'Vui lòng nhập email.',
            'newsletter_email.email' => 'Email không đúng định dạng.',
            'newsletter_email.max' => 'Email quá dài.',
            'newsletter_email.unique' => 'Email này đã đăng ký nhận tin.',
        ]);

        if ($validator->fails()) {
            return back()->withFragment('newsletter')->withErrors($validator)->withInput();
        }

        NewsletterSubscriber::create(['email' => $validator->validated()['newsletter_email']]);

        return back()->with('success', 'Đăng ký nhận tin thành công. Cảm ơn bạn!');
    }
}
