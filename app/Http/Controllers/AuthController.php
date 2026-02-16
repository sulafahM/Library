<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



use Illuminate\Testing\Fluent\Concerns\Has;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function register(UserRequest $request){
        $validate = $request -> validated();
        // $request -> validated($request);


        $user = User::create([
        'name' => $validate['name'], //this or $request->name??
        'email' => $validate['email'],
        'password'=> $validate['password']

        ]);
    
    //$user->load('role_id');
    
        return response()->json([
        'user' => $user,
        //'role_id' => $user->role_id,
        'token' => $user->createToken('auth_token')->plainTextToken,

    ],201);
    
        }
     
        
     public function login(loginRequest $request){
        
    $cred = $request ->validated();

       $user = User::where('email', $cred['email'])->first();

       if(!Auth::attempt($cred)){
         return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
       }

       return response()->json([
            'token' => $user->createToken('auth_token')->plainTextToken,
        'message' => 'You have been logged in'
    ]);

        // if (! $user || ! Hash::check($cred['password'], $user->password)) {
        //     return response()->json([
        //         'message' => 'Invalid credentials',
        //     ], 401);
        // }
        
        
        }

         public function logout (Request $request){
    
        $request->user()->currentAccessToken()->delete();
return response()->json([
        'message' => 'You have been logged out and your token has been deleted'
    ]);
  }
    
    // if (!Auth::attempt ($cred)){
    //     return response()->json([
    //         'success' => false,
    //         'message' => 'credintionals do not match',
    //     ],401);
            
    //     }
    // $user = User::where('email', $cred['email'])->first();
    // return response()->json([
    //     'user'=>$user,
    //     'token'=> $user -> createToken('Api Token of ' . $cred->name)->plainTextToken
    // ]);
    // }

   


    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
