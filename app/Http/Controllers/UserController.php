<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function register(Request $request){
         $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed'
         ]);

         $user = User::create($data);

         if($user){
            return redirect()->route('signin');
         }
    }

    public function login(Request $request){
       $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
         ]);

        if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
         }

         return back()->withErrors([
            'email' => 'Invalid email or password.',
         ])->onlyInput('email');
         
    }

    public function dashboardPage(){
      if(Auth::check()){

          $employees = Employee::all();
           
           return view('dashboard.dashboard',[
               'pageTitle' => 'Dashboard',
               'employees' => $employees
           ]);
      }else{
           return redirect()->route('login');
      }
    }

    public function attendancePage(){
      if(Auth::check()){
           return view('dashboard.attendance',[
               'pageTitle' => 'Attendance'
           ]);
      }else{
           return redirect()->route('login');
      }
    }

    public function payrollPage(){
      if(Auth::check()){
           return view('dashboard.payroll',[
               'pageTitle' => 'Payroll'
           ]);
      }else{
           return redirect()->route('login');
      }
    }

    public function leavePage(){
      if(Auth::check()){
           return view('dashboard.leave',[
               'pageTitle' => 'Leave'
           ]);
      }else{
           return redirect()->route('login
           +');
      }
    }

    public function settingsPage(){
      if(Auth::check()){
           return view('dashboard.settings',[
               'pageTitle' => 'Settings'
           ]);
      }else{
           return redirect()->route('login');
      }
    }

    public function logout(){
      Auth::logout();
      return view('auth.login');
    }
}
