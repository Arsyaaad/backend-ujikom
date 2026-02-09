<?php

namespace App\Http\Controllers\Api;

use App\Models\Kategori_barang;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\KategoriResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index()
    {
        // get posts
        $kategoris = Kategori_barang::latest()->paginate(5);
        
        //return colection of posts as a resource
        return new KategoriResource(true, 'list Data Kategori Barang', $kategoris);
    }
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create post
        $kategori = Kategori_barang::create([
            'nama'     => $request->nama,
        ]);

        //return response
        return new KategoriResource(true, 'Data Kategori Barang Berhasil Ditambahkan!', $kategori);
    }
    public function show(Kategori_barang $kategori)
    {
        // return single post as a resource
        return new KategoriResource(true, 'Data Kategori Barang Ditemukan!', $kategori);
    }
public function update(Request $request, Kategori_barang $kategori)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

            //update post without image
            $kategori->update([
            'nama'     => $request->nama,
            ]);

        //return response
        return new KategoriResource(true, 'Data Kategori Barang Berhasil Diubah!', $kategori);
    }
    public function destroy(Kategori_barang $kategori)
    {
        //delete post
        $kategori->delete();

        //return response
        return new KategoriResource(true, 'Data Kategori Barang Berhasil Dihapus!', null);
    }
}
