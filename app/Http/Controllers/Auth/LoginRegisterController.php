<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class LoginRegisterController extends Controller
{
    /**
     * Register a new user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'first_name' => 'required|string|max:250',
            'last_name' => 'required|string|max:250',
            'phone_number' => 'required|string|max:15|unique:users,phone_number',
            'password' => 'required|string|min:8'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation Error!',
                'data' => $validate->errors(),
            ], 403);
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password)
        ]);

        // $data['token'] = $user->createToken($request->phone_number)->plainTextToken;
        $data['user'] = $user;

        $response = [
            'status' => 'success',
            'message' => 'User is created successfully.',
            'data' => $data,
        ];

        return response()->json($response, 201);
    }

    /**
     * Authenticate the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'phone_number' => 'required|string|max:15',
            'password' => 'required|string'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation Error!',
                'data' => $validate->errors(),
            ], 403);
        }

        // Check phone number exist
        $user = User::where('phone_number', $request->phone_number)->first();

        // Check password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials'
            ], 401);
        }

        $data['token'] = $user->createToken($request->phone_number)->plainTextToken;
        $data['user'] = $user;

        $response = [
            'status' => 'success',
            'message' => 'User is logged in successfully.',
            'data' => $data,
        ];

        return response()->json($response, 200);
    }

    /**
     * Log out the user from application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    { 
        $request->user()->tokens()->delete(); 
        return response()->json([ 
            'status' => 'success', 
            'message' => 'User is logged out successfully' ], 
            200);
    }

    public function viewPersonalInfo()
    {
        $user = Auth::user();

        return $user;
    }



    public function edit(Request $request)
    {
        $validate = Validator::make($request->all(), [
           // 'user_id' => 'required|exists:users,id',
            'first_name' => 'sometimes|string|max:250',
            'last_name' => 'sometimes|string|max:250',
            'phone_number' => 'sometimes|string|max:15|unique:users,phone_number,' . $request->user_id,
            'password' => 'sometimes|string|min:8',
            'image' => 'sometimes|image|max:2048',
            'location' => 'sometimes|string|max:255'
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation Error!',
                'data' => $validate->errors(),
            ], 403);
        }

        $user = Auth::user();
         if ($user) { 
            $updateData = [ 
                'first_name' => $request->first_name ?? $user->first_name, 
                'last_name' => $request->last_name ?? $user->last_name, 
                'phone_number' => $request->phone_number ?? $user->phone_number, 
                'password' => $request->password ? Hash::make($request->password) : $user->password, 
                'location' => $request->location ?? $user->location, ]; 
                if ($request->hasFile('image')) 
                {
                     $updateData['image'] = $request->file('image')->store('images', 'public'); 
                    }
                    $user->update($updateData); 
                    $response = [ 
                        'status' => 'success', 
                        'message' => 'User is updated successfully.', 
                        
                        'data' => $user, ]; 
                        
                        return response()->json($response, 200); } 
                        else { return response()->json([ 
                            'status' => 'failed', 'message' => 'User not found!', ], 404); } } 

    public function editPersonalInfo(Request $request)
    {
        //we should always add email to let users change their data

        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }


        $validator = Validator::make(
            $request->only(['first_name', 'last_name', 'phone_number', 'password','location']),
            [
                'first_name' => 'sometimes',
                'last_name' => 'sometimes',
                'phone_number' => 'sometimes|string|max:15|unique:users,phone_number,' . $user->id,
                'password' => 'sometimes',
                'location' => 'sometimes',
                'image' => 'sometimes|image|max:2048',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed', 'errors' => $validator->errors()
            ], 400);
        }

        $new_data = User::find($user->id);
        if (!$new_data) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $new_data->first_name = $request->first_name ?? $new_data->first_name;
        $new_data->last_name = $request->last_name ?? $new_data->last_name;
        $new_data->phone_number = $request->phone_number ?? $new_data->phone_number;
        $new_data->password = $request->password ? Hash::make($request->password) : $new_data->password;
        $new_data->location = $request->location ?? $new_data->location;

        if ($request->hasFile('image')) 
        { 
            $image = $request->file('image'); 
            $imageName = time() . '.' . $image->getClientOriginalExtension(); 
            $image->move(public_path('images/'), $imageName); 
            $new_data->image = 'images/' . $imageName; 
        }
        $new_data->save();

        return $new_data;
    }
}
