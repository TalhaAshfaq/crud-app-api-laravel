<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{

    



    function tasks(Request $request){
	$data = User::all();
	return view('tasks',compact('data'));
    }
    function add(Request $request){
        return view('add');

    }

   function store(Request $request){
	$validateData = $request->validate([
	    'name' => 'required',
	    'email' => 'required|email',
       	    'number' => 'required',
	]);
	
	$user = new user;
	$user->name = $request->name;
	$user->email = $request->email;
	$user->phone_number = $request->number;
	$user->save();
	
	session()->flash('success','user added successfully.');
	return redirect()->route('tasks');
   }

   function edit($id){
       $id = base64_decode($id);
       $Data = User::findorfail($id);
       return view('edit',compact('Data'));
   }
   
   function update(Request $request, $id){
       $validateData = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'number' => 'required',
        ]);
       $Data = User::findorfail(base64_decode($id));
       $Data->name = $request->name;
       $Data->email = $request->email;
       $Data->phone_number = $request->number;
       $Data->save();
       
       session()->flash('success','user details updated successfully.');
       return redirect()->route('tasks');



   }
   

   function delete($id){
       User::where('id', base64_decode($id))->delete();
       session()->flash('success','user removed successfully.');
       return redirect()->route('tasks');


   }
}
