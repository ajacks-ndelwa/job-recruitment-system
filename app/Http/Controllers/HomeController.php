<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Job;


class HomeController extends Controller
{
    //
    //homepage controller
    public function home()
    {
        return view('pages.home');
    }

    //vacancyepage controller
    public function vacancy()
    {
        $jobs = Job::all();
        return view('pages.vacancy',compact('jobs'));
    }

    //registerpage controller
    public function register()
    {
        return view('pages.register');
    }

      //add_register controller
    public function add_register(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'role'=>'required',
            'password'=>'required|min:8',
        ]);
        $insert = new User();
        $insert->name=$request->name;
        $insert->email=$request->email;
        $insert->role=$request->role;
        $insert->password=Hash::make($request->password);
        $insert->Save();
        return redirect('/login');
    }

    //loginpage controller
    public function login()
    {
        return view('pages.login');
    }

     //auth login controller
    public function auth_login(Request $request)
    {
         $request->validate([
            
            'email'=>'required|email',
            'password'=>'required|min:8',
        ]);

        if(Auth::Attempt(['email'=>$request->email,'password'=>$request->password]))
        {
            $request->session()->regenerate();
            if(Auth::User()->role=="admin")
            {
                return view('pages.admin_dashboard');
            }
            else if (Auth::User()->role=="panelist")
            {
                return view('pages.panelist_dashboard');
            }
              else
            {
                return view('pages.candidate_dashboard');
            }
        }
        return back()->withErrors(['Wrong credentials!! Please try again']);

    }

    
    //admin_dashboardpage controller
    public function admin_dashboard()
    {
        return view('pages.admin_dashboard');
    }

     //add_jobpage controller
    public function add_job()
    { 
        return view('pages.add_job');
    }

     //post job

     public function post_job(Request $request)
     {
        $request->validate([
            'title'=>'required',
            'location'=>'required',
            'salary'=>'required',
            'description'=>'required',
        ]);
        $insert = new Job();
        $insert->title=$request->title;
        $insert->location=$request->location;
        $insert->salary=$request->salary;
        $insert->description=$request->description;
        $insert->Save();
        return redirect('/view_jobs');
     }

    //view_jobspage controller
    public function view_jobs()
    { 
        $jobs = Job::all();
        return view('pages.view_jobs',compact('jobs'));
    }


     //candidate_dashboardpage controller
    public function candidate_dashboard()
    {
        return view('pages.candidate_dashboard');
    }

     //panelist_dashboardpage controller
    public function panelist_dashboard()
    {
        return view('pages.panelist_dashboard');
    }

    //logoutpage controller
    public function logout()
    {
        Auth::logout();
        Session()->flush();
        return redirect('/login');
    }
}
