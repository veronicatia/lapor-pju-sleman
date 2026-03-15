<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ResetPasswordController extends Controller
{

    public function index(Request $request,$token)
    {
        return view('pages.auth.reset-password',[
            'token'=>$token,
            'email'=>$request->email
        ]);
    }

    public function update(Request $request)
    {

        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6|confirmed'
        ]);

        $reset = DB::table('password_reset_tokens')
            ->where('email',$request->email)
            ->where('token',$request->token)
            ->first();

        if(!$reset){
            return back()->withErrors(['email'=>'Token tidak valid']);
        }

        $user = User::where('email',$request->email)->first();

        $user->update([
            'password'=>Hash::make($request->password)
        ]);

        DB::table('password_reset_tokens')
            ->where('email',$request->email)
            ->delete();

        return redirect()->route('login')
            ->with('success','Password berhasil diubah');
    }
}