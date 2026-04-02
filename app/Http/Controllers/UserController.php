<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;

class UserController extends Controller
{
    // ambil request data client menggunakan class UserRegisterRequest
    // dan return data dengan menggunakan class UserResponse
    public function register(UserRegisterRequest $request): JsonResponse
    {
        // lakukan validasi data dulu
        $data = $request->validated();

        // baru, lakukan logic
        if (User::where('username', $data['username'])->count() == 1) {
            // jika ada di database, maka tampilkan error
            throw new HttpResponseException(response([
                "errors" => [
                    "username" => [
                        "Username already registered"
                    ]
                ]
            ], 400));
        }

        // simpan data ke database
        // di model harus sudah di set, kolom mana saja yang fillable / bisa diubah
        $user = new User($data);
        $user->password = Hash::make($data['password']);
        $user->save();

        return (new UserResource($user))->response()->setStatusCode(201);
    }
}
