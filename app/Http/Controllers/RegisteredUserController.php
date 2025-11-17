<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\File;

class RegisteredUserController extends Controller
{


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $userAttributes=$request->validate([
            'name' => ['required'],
            'email' => ['required','email','unique:users','email'],
            'password' => ['required','min:5','confirmed'],
        ]);


        $employerAttributes=$request->validate([
            'employer' => ['required'],
            'logo' => ['required',File::image()->types(['jpeg','jpg','png','webp','gif'])],
        ]);

        $user=User::create($userAttributes);

        $logoPath=$request->file('logo')->store('logos');

        $user->employer()->create([
            'name'=>$employerAttributes['employer'],
            'logo'=>$logoPath,
        ]);

        Auth::login($user);

        return redirect('/');

    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
