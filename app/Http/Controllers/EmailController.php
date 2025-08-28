<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class EmailController extends Controller
{
    public function sendWelcomeEmail()
    {
        $user = Auth::user(); // get currently logged-in user

        if (!$user) {
            return response()->json(['error' => 'User not authenticated'], 401);
        }

        $subject = 'Welcome to CareerVibe';
        $message = 'Thank you for joining CareerVibe! We are excited to have you on board.';

        Mail::to($user->email)->send(new WelcomeEmail($message, $subject, $user->name));

        return response()->json(['success' => "Welcome email sent to {$user->email}"]);
    }
}
