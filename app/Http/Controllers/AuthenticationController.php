<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller
{
    public function showRegister(){
        return view('register/register');
    }

    public function showLogin(){
        return view("login/login");
    }

    public function register(Request $request){
        $validation = Validator::make($request->all(), [
            "username" => "required|min:3",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:8",
            "confirm_password" => "required|same:password|min:8"
        ]);

        if($validation->passes()){
            $users = new User();
            $users->username = $request->username;
            $users->email = $request->email;
            $users->password = Hash::make($request->password);
            $users->confirm_password = Hash::make($request->confirm_password);
            $users->save();
            Session::flash("status", "Insert is successfully");
            if($users == true){
                return response()->json([
                    "status" => 200,
                    "meassage" => "Insert is successfully.",
                ]);
            }else{
                return redirect()->back()->withInput()->with("status", "Insert is unsuccessfull.");
            }
        }
        return redirect()->back()->withInput()->withErrors($validation);
    }

    public function login(Request $request){
        $validation = Validator::make($request->all(), [
            "email" => "required|email",
            "password" => "required|min:8",
            "confirm_password"=> "required|min:8|same:password"
        ]);
        if($validation->passes()){
            $email = $request->email;
            $password = $request->password;
            
            $data = User::where("email", "=", $email)->get()->first();
            $checkedPassword = Hash::check($password, $data->password);            
            if($data && $checkedPassword == true){
                Session::flash("status", "Login is successfully.");
                session([
                    'username' => $data->username,
                    'email' => $data->email,
                ]);
                return response()->json([
                    "status" => 200,
                    "message" => "Login is successfully."
                ]);
            }else{
                return redirect()->back()->withInput()->with("status", "Login is unsuccessfully.");
            }
        }
        return redirect()->back()->withInput()->withErrors($validation);
    }

    public function signOut(){
        session()->flush();
        return redirect()->route('login');
    }
}
