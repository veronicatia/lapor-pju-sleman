<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{

    public function index()
    {
        return view('pages.auth.forgot-password');
    }

    public function send(Request $request)
    {

        $request->validate([
            'email'=>'required|email|exists:users,email'
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email'=>$request->email],
            [
                'token'=>$token,
                'created_at'=>now()
            ]
        );

        $link = url('/reset-password/'.$token.'?email='.$request->email);

        Mail::raw(
            "Klik link berikut untuk reset password: ".$link,
            function($message) use ($request){
                $message->to($request->email)
                ->subject('Reset Password');
            }
        );

        return back()->with('success','Link reset password dikirim ke email');
    }
}