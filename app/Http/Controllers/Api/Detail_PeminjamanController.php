<?php

namespace App\Http\Controllers\Api;

use App\Models\Detail_Peminjaman;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\Detail_PeminjamanResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class Detail_PeminjamanController extends Controller
{
    public function index($id)
    {
        // get posts
        $detail_peminjamen = Detail_Peminjaman::with(['barang'])->where('peminjaman_id', $id)->get();
        //return colection of posts as a resource
        return new Detail_PeminjamanResource(true, 'list Data Detail Peminjaman', $detail_peminjamen);
    }
    public function store(Request $request, Detail_Peminjaman $detail_peminjamen)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'peminjaman_id'     => 'required',
            'barang_id'     => 'required',

        ]);
        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create post
        $detail_peminjamen = Detail_Peminjaman::create([
            'peminjaman_id'     => $request->peminjaman_id,
            'barang_id'   => $request->barang_id,
        ]);


        //return response
        return new Detail_PeminjamanResource(true, 'Data Peminjaman Berhasil Ditambahkan!', $detail_peminjamen);
    }
    public function show( $id)
{
    // $detail_peminjamen->load('barang');
    $detail_peminjamen = Detail_Peminjaman::with('barang')->find($id);

    // return single post as a resource
    return new Detail_PeminjamanResource(true, 'Data Peminjaman Ditemukan!', $detail_peminjamen);
}
public function update(Request $request, $id)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'peminjaman_id'     => 'required',
            'barang_id'     => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        $detail_peminjamen = Detail_Peminjaman::find($id);
        
            //update post without image
            $detail_peminjamen->update([
                 // 'peminjaman_id'     => $request->peminjaman_id,
                'barang_id'   => $request->barang_id,
            ]);

        //return response
        return new Detail_PeminjamanResource(true, 'Data Peminjaman Berhasil Diubah!', $detail_peminjamen);
    }
    public function destroy( $id)
    {
        $detail_peminjamen = Detail_Peminjaman::find($id);

        //delete post
        $detail_peminjamen->delete();

        //return response
        return new Detail_PeminjamanResource(true, 'Data Peminjaman Berhasil Dihapus!', null);
    }
}
