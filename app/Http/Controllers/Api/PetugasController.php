<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Petugas;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PetugasResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class PetugasController extends Controller
{
    public function index()
    {
        // get posts
        $petugass = User::latest()->paginate(40);
        
        //return colection of posts as a resource
        return new PetugasResource(true, 'list Data Petugas', $petugass);
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password'
        ]);

        if ($validator->fails()){
            return response()->json([
                'success' => false,
                'message' => 'Ada Kesalahan',
                'data' => $validator->errors()
            ], 400);
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']); // Menggunakan bcrypt() untuk mengenkripsi password
        $user = User::create($input);

        $success['token'] = $user->createToken('auth_token')->plainTextToken;
        $success['name'] = $user->name;

        return response()->json([
            'success' => true,
            'message' => 'Sukses register',
            'data' => $success
        ], 201);
        return new PetugasResource(true, 'Data Petugas Barang Berhasil Ditambahkan!', $petugas);
    }
    public function show($id)
    {
        $petugas = User::find($id);
        // return single post as a resource
        return new PetugasResource(true, 'Data Petugas Ditemukan!', $petugas);
    }
public function update(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password'
        ]);

        // Check if validation fails
    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'data' => $validator->errors()
        ], 422);
    }

    // Find the user
    $petugas = User::find($id);
    if (!$petugas) {
        return response()->json([
            'success' => false,
            'message' => 'Petugas tidak ditemukan'
        ], 404);
    }

    // Update data
    $input = $request->all();

    // Encrypt password only if it's provided
    if (!empty($input['password'])) {
        $input['password'] = bcrypt($input['password']);
    } else {
        // Remove password field from input to avoid overwriting it with null
        unset($input['password']);
    }

    // Update user data
    $petugas->update($input);

    return response()->json([
        'success' => true,
        'message' => 'Data Petugas Barang Berhasil Diubah!',
        'data' => $petugas
    ], 200);

        //return response
        return new PetugasResource(true, 'Data Petugas Barang Berhasil Diubah!', $petugas);
    }

    public function destroy($id)
    {
        //delete post
        $petugas = User::find($id);
 
        $petugas->delete();

        //return response
        return new PetugasResource(true, 'Data Petugas Barang Berhasil Dihapus!', null);
    }
}
