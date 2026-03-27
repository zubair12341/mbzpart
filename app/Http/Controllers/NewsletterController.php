<?php
namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $request->email],
            [
                'is_active'       => true,
                'subscribed_at'   => now(),
                'unsubscribed_at' => null,
            ]
        );

        return back()->with('success', 'You\'ve been subscribed to our newsletter!');
    }
}
