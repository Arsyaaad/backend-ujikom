<?php

namespace App\Http\Controllers\Api;

use App\Models\Produk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProdukResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        // get posts
        $produks = Produk::latest()->paginate(5);

        //return colection of posts as a resource
        return new ProdukResource(true, 'list Data Produk', $produks);
    }
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama_produk'     => 'required',
            'deskripsi'   => 'required',
            'harga'   => 'required',
            'stok'   => 'required',
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',


        ]);


        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }


        //upload image
        $image = $request->file('image');
        $image->storeAs('public/produks', $image->hashName());


        //create post
        $produk = Produk::create([
            'nama_produk'     => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'   => $request->harga,
            'stok'   => $request->stok,
            'image'     => $image->hashName(),

        ]);


        //return response
        return new ProdukResource(true, 'Data Produk Berhasil Ditambahkan!', $produk);
    }
    public function show(Produk $produk)
{
    // return single post as a resource
    return new ProdukResource(true, 'Data Produks Ditemukan!', $produk);
}

public function update(Request $request, Produk $produk)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama_produk'     => 'required',
            'deskripsi'   => 'required',
            'harga'   => 'required',
            'stok'   => 'required',

        ]);


        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }


        //check if image is not empty
        if ($request->hasFile('image')) {


            //upload image
            $image = $request->file('image');
            $image->storeAs('public/produks', $image->hashName());


            //delete old image
            Storage::delete('public/produks/'.$produk->image);


            //update produk with new image
            $produk->update([
            'nama_produk'     => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'   => $request->harga,
            'stok'   => $request->stok,
            'image'     => $image->hashName(),

            ]);


        } else {


            //update post without image
            $produk->update([
            'nama_produk'     => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'   => $request->harga,
            'stok'   => $request->stok,
            ]);
        }


        //return response
        return new ProdukResource(true, 'Data Produk Berhasil Diubah!', $produk);
    }


    public function destroy(Produk $produk)
    {
        //delete image
        Storage::delete('public/produks/'.$produk->image);


        //delete post
        $produk->delete();


        //return response
        return new ProdukResource(true, 'Data Produk Berhasil Dihapus!', null);
    }


}
