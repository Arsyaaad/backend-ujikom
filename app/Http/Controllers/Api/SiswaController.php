<?php

namespace App\Http\Controllers\Api;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\SiswaResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index()
    {
        // get posts
        $siswas = Siswa::latest()->paginate(40);

        //return colection of posts as a resource
        return new SiswaResource(true, 'list Data Siswa', $siswas);
    }
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
            'kelas'   => 'required',
            'jurusan'   => 'required',
            'image'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

         //upload image
         $image = $request->file('image');
         $image->storeAs('public/siswas', $image->hashName());

        //create post
        $siswa = Siswa::create([
            'nama'     => $request->nama,
            'kelas'   => $request->kelas,
            'jurusan'   => $request->jurusan,
            'image'   => $image->hashName(),
        ]);

        //return response
        return new SiswaResource(true, 'Data Siswa Berhasil Ditambahkan!', $siswa);
    }
    public function show(Siswa $siswa)
{
    // return single post as a resource
    return new SiswaResource(true, 'Data Siswa Ditemukan!', $siswa);
}
public function update(Request $request, Siswa $siswa)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
            'kelas'   => 'required',
            'jurusan'   => 'required',
            'image'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

         //check if image is not empty
         if ($request->hasFile('image')) {


            //upload image
            $image = $request->file('image');
            $image->storeAs('public/siswas', $image->hashName());


            //delete old image
            Storage::delete('public/siswas/'.$siswa->image);

            //update post with image
            $siswa->update([
            'nama'     => $request->nama,
            'kelas'   => $request->kelas,
            'jurusan'   => $request->jurusan,
            'image'   => $image->hashName(),
            ]);

        } else {

            $siswa->update([
                'nama'     => $request->nama,
                'kelas'   => $request->kelas,
                'jurusan'   => $request->jurusan,
                ]);
            }
        
        //return response
        return new SiswaResource(true, 'Data Siswa Berhasil Diubah!', $siswa);
    }
    public function destroy(Siswa $siswa)
    {
        Storage::delete('public/siswas/'.$siswa->image);

        //delete post
        $siswa->delete();

        //return response
        return new SiswaResource(true, 'Data Siswa Berhasil Dihapus!', null);
    }
}
