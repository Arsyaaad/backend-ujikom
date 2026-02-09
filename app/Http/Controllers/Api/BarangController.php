<?php

namespace App\Http\Controllers\Api;

use App\Models\Barang;
use App\Models\Kategori_barang;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index()
    {
        // get posts
        $barangs = Barang::with('kategori')->get();

        //return colection of posts as a resource
        return new BarangResource(true, 'list Data Barang', $barangs);
    }
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
            'harga'   => 'required',
            'sumber'   => 'required',
            'dapat_pada_tanggal'   => 'required',
            'kategori_barang_id'   => 'required',
            'image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //upload image
        $image = $request->file('image');
        $image->storeAs('public/barangs', $image->hashName());

        //create post
        $barang = Barang::create([
            'nama'     => $request->nama,
            'harga'   => $request->harga,
            'sumber'   => $request->sumber,
            'dapat_pada_tanggal'   => $request->dapat_pada_tanggal,
            'kategori_barang_id'   => $request->kategori_barang_id,
            'image'     => $image->hashName(),
        ]);

        //return response
        return new BarangResource(true, 'Data Barang Berhasil Ditambahkan!', $barang);
    }
    public function show($id)
{
    $barang = Barang::with('kategori')->find($id);
    
    // return single post as a resource
    return new BarangResource(true, 'Data Barang Ditemukan!', $barang);
}

public function update(Request $request, Barang $barang)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'nama'     => 'required',
            'harga'   => 'required',
            'sumber'   => 'required',
            'dapat_pada_tanggal'   => 'required',
            'kategori_barang_id'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //check if image is not empty
        if ($request->hasFile('image')) {

            //upload image
            $image = $request->file('image');
            $image->storeAs('public/barangs', $image->hashName());

            //delete old image
            Storage::delete('public/barangs/'.$barang->image);

            //update produk with new image
            $barang->update([
            'nama'     => $request->nama,
            'harga'   => $request->harga,
            'sumber'   => $request->sumber,
            'dapat_pada_tanggal'   => $request->dapat_pada_tanggal,
            'kategori_barang_id'   => $request->kategori_barang_id,
            'image'     => $image->hashName(),
            ]);

        } else {

            //update post without image
            $barang->update([
            'nama'     => $request->nama,
            'harga'   => $request->harga,
            'sumber'   => $request->sumber,
            'dapat_pada_tanggal'   => $request->dapat_pada_tanggal,
            'kategori_barang_id'   => $request->kategori_barang_id,
            ]);
        }

        //return response
        return new BarangResource(true, 'Data Barang Berhasil Diubah!', $barang);
    }
    public function destroy(Barang $barang)
    {
        //delete image
        Storage::delete('public/barangs/'.$barang->image);

        //delete post
        $barang->delete();

        //return response
        return new BarangResource(true, 'Data Barang Berhasil Dihapus!', null);
    }
}
