<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('code', $request->only('code'))->first();

        if ($user) {
            Auth::login($user, true);
            return redirect(route('exam.show' , ['exam' => $request->exam_id]))->with('success', 'You are successfully logged in.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function loginView(Request $request)
    {
       return view('auth.login');
    }

    public function registerView(Request $request)
    {
       return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15',
        ]);

        

        // Generate random code
        $randomCode = mt_rand(100000, 999999);
      
      $user = User::where('phone', $request->phone)->first();
        if($user) {
            return view('code', ["randomCode" => $user->code]);

        }
        

        User::create([
            "name" => $request->name,
            "phone" => $request->phone,
            "code" => $randomCode
        ]);

        // Pass the code to the view
        return view('code', compact('randomCode'));
    }

public function registerGetCode(Request $request)
    {
       return view('auth.register');
    }

    public function postRegisterGetCode(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|digits_between:10,15',
        ]);

        

        // Generate random code
        $randomCode = mt_rand(100000, 999999);

        User::create([
            "name" => $request->name,
            "phone" => $request->phone,
            "code" => $randomCode
        ]);

        // Pass the code to the view
        return view('code', compact('randomCode'));
    }

}
