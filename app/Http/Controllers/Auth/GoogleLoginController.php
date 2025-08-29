<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class GoogleLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }


    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
        $user = User::where('email', $googleUser->email)->first();
        if(!$user)
        {
			//var_dump($googleUser);
            $user = User::create(['first_name' => $googleUser->user['given_name'],'last_name' => $googleUser->user['family_name'], 'username' => $googleUser->email, 'email' => $googleUser->email, 'user_type' => 'user', 'password' => \Hash::make(rand(100000,999999))]); 
        }

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}