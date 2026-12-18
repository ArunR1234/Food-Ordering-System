<?php

namespace App\Http\Controllers;

use App\Mail\UserNotificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Users;

class AdminMailController extends Controller
{
    public function showForm()
    {
        $users = Users::select('id', 'name', 'email', 'role')->orderBy('name')->get();
        $totalUsers = $users->count();

        return view('sendMail', compact('users', 'totalUsers'));
    }
    

    public function sendMail(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $details = [
            'subject' => $request->subject,
            'title' => 'Message from R Menu Admin',
            'body' => $request->message,
        ];


        if ($request->email === 'all') {
            $users = Users::select('email')->get();

            if ($users->isEmpty()) {
                return back()->with('error', 'No users found to send mail to.');
            }

            $failed = 0;
            foreach ($users as $user) {
                try {
                    Mail::to($user->email)->send(new UserNotificationMail($details));
                } catch (\Throwable $e) {
                    $failed++;
                    Log::error('Admin bulk mail failed', ['email' => $user->email, 'error' => $e->getMessage()]);
                }
            }

            if ($failed === $users->count()) {
                return back()->withInput()->with('error', 'Failed to send emails. Please check mail configuration.');
            }

            if ($failed > 0) {
                return back()->with('success', 'Mail sent with ' . $failed . ' delivery failure(s).');
            }

            return back()->with('success', 'Mail sent successfully to all users.');
        }

        
        if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($request->email)->send(new UserNotificationMail($details));
                return back()->with('success', 'Mail sent successfully to ' . $request->email);
            } catch (\Throwable $e) {
                Log::error('Admin mail failed', ['email' => $request->email, 'error' => $e->getMessage()]);
                return back()->withInput()->with('error', 'Failed to send email. Please check mail configuration.');
            }
        }

        return back()->withInput()->with('error', 'Invalid email address.');
    }
}
