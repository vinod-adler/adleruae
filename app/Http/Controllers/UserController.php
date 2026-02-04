<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User not found.']);
        }

        if (!\Illuminate\Support\Facades\Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }
    
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    public function create(){
    
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
      
        $data=new User();
        $data->name=$request->name;
        $data->email=$request->email;
        $data->password=bcrypt($request->password);
        $data->save();

        return redirect()->route('users.index')->with('message','Data Inserted Successfully...!');
    }

    public function FetchUserData(){

        $data=User::all();

        return view('admin.users.index',compact('data'));
    }

    public function edit($id){

        $data=User::find($id);
        return view('admin.users.edit',compact('data'));
    }

    public function update(Request $request,$id){
        $data=User::find($id);
        $data->name=$request->name;
        $data->email=$request->email;
        $data->password=bcrypt($request->password);
        $data->save();

        return redirect()->route('users.index')->with('message','Data Updated Successfully ...!');
    }

    public function delete($id){

       $data=User::find($id);
       $data->delete();
    
      return redirect()->route('users.index')->with('message','Data deleted Successfully..!');
     }

}
