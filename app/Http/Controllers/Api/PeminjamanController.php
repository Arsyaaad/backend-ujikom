<?php

namespace App\Http\Controllers\Api;

use App\Models\Peminjaman;
use App\Models\Detail_Peminjaman;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\PeminjamanResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        // get posts
        $peminjamans = Peminjaman::with(['siswa', 'user'])->get();

        //return colection of posts as a resource
        return new PeminjamanResource(true, 'list Data Peminjaman', $peminjamans);
    }
    public function store(Request $request)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'siswa_id'     => 'required',
            'user_id'     => 'required',
            // 'barang_id'     => 'required',
            'tanggal_peminjaman'   => 'required',

        ]);
        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create post
        $peminjaman = Peminjaman::create([
            'siswa_id'     => $request->siswa_id,
            'user_id'   => $request->user_id,
            'tanggal_peminjaman'   => $request->tanggal_peminjaman,
        ]);

        // $lastId = $peminjaman->id;

        // $detail_peminjamen = Detail_Peminjaman::create([
        //     'peminjaman_id'     => $lastId,
        //     'barang_id'   => $request->barang_id,
        // ]);


        //return response
        return new PeminjamanResource(true, 'Data Peminjaman Berhasil Ditambahkan!', $peminjaman);
    }
    public function show(Peminjaman $peminjaman)
{
    // return single post as a resource
    return new PeminjamanResource(true, 'Data Peminjaman Ditemukan!', $peminjaman);
}
public function update(Request $request, Peminjaman $peminjaman)
    {
        //define validation rules
        $validator = Validator::make($request->all(), [
            'siswa_id'     => 'required',
            'user_id'     => 'required',
            // 'barang_id'     => 'required',
            'tanggal_peminjaman'   => 'required',
        ]);

        //check if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

            //update post without image
            $peminjaman->update([
            'siswa_id'     => $request->siswa_id,
            'user_id'   => $request->user_id,
            'tanggal_peminjaman'   => $request->tanggal_peminjaman,
            ]);

            //  //update related Detail_Peminjaman directly with where
            //  Detail_Peminjaman::where('peminjaman_id', $peminjaman->id)->update([
            //     'barang_id' => $request->barang_id,
            // ]);
        //return response
        return new PeminjamanResource(true, 'Data Peminjaman Berhasil Diubah!', $peminjaman);
    }
    public function destroy(Peminjaman $peminjaman)
    {

        //delete post
        $peminjaman->delete();

        //return response
        return new PeminjamanResource(true, 'Data Peminjaman Berhasil Dihapus!', null);
    }
}
