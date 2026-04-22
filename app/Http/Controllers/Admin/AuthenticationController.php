<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthenticationController extends BaseController
{

    /*
     * Display a view
     * Method GET
     */
    public function index() {
        $title = 'Login';
    	return view('admin.authentication.login', ['title' => $title]);
    }

    /*
     * Store authentication
     * Method POST
     */
    public function store(Request $req) {
        $remember = ($req->remember) ? true : false;
        $userData = Auth::attempt([ 'email' => $req->email, 'password' => $req->password], $remember);
        if (!empty($userData)){
            // a(Auth::user());
            return redirect()->route('dashboard');
        }

        Session::flash('message', 'Incorrect Email or Password.');
        return redirect()->back();
    }

    /*
     * Logout
     * Method GET
     */
    public function logout() {
        $title = 'Logout';
        Auth::logout();
    	return view('admin.authentication.logout', ['title' => $title]);
    }
}
