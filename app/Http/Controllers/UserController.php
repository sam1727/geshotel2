<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('auth.login');
    }

    public function list()
    {
        $users = User::all();
        return view('user.list',compact('users'));
    }



    public function getform(){
         $roles = Role::all();
         return view('user.register',compact('roles'));
    }

    public function register(Request $request){
         $data = $request->validate([
             'name' => 'required|max:50',
             'email' => 'required|unique:users|max:50',
             'password' => 'required|min:8|max:150',
             'role_id' => 'required|max:50',
         ]);

         $user = new User();
         $user->name = $data['name'];
         $user->email = $data['email'];
         $user->password = sha1($data['password']);
         $user->role_id = $data['role_id'];
         $user->save();
         return redirect()->route('user.list')->with('success','User created successfully');
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);
    
        $user = User::where('email', $request->email)->first();
    
        if ($user && $user->password === sha1($request->password)) {
            session(['user' => $user, 'role_id' => $user->role_id]);

       
            switch ($user->role_id) {
                case 1:
                    return redirect()->route('dashboards.superadmin')->with('success', 'Bienvenue Super Admin');
                case 2:
                    return redirect()->route('dashboards.admin')->with('success', 'Bienvenue Administrateur');
                default:
                    return redirect()->route('user.welcome')->with('success', 'Bienvenue Utilisateur');
            }
        } else {
            return view('auth.error_login');
        }
    }
    
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

     public function showLoginForm()
     {
         return view('auth.login');
     }
     
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('user.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email|max:50|unique:users,email,' . $id,
            'password' => 'nullable|min:8|max:150',
            'role_id' => 'required|integer',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = sha1($data['password']);
        }
        $user->role_id = $data['role_id'];
        $user->save();

        return redirect()->route('user.list')->with('success', 'User updated successfully');


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
      $user =   DB::table('users')->where('id', $id)->delete();
        return redirect()->route('user.list');
    }
}
