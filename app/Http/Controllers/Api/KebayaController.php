<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kebaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KebayaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Kebaya::orderBy('id', 'asc')->get();
        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil ditemukan',
            'data' => $data
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dataKebaya = new Kebaya();

        $rules = [
            'nama_kebaya' => 'required',
            'nama_brand' => 'required',
            'ukuran' => 'required',
            'kategori' => 'required',
            'harga_sewa' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => 'Data gagal ditambahkan',
                'data' => $validator->errors()
            ], 400);
        }   

        $dataKebaya->nama_kebaya = $request->nama_kebaya;
        $dataKebaya->nama_brand = $request->nama_brand;
        $dataKebaya->ukuran = $request->ukuran;
        $dataKebaya->kategori = $request->kategori;
        $dataKebaya->harga_sewa = $request->harga_sewa;

        $post = $dataKebaya->save();

        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil ditambahkan',
        ], 200);    
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Kebaya::find($id);
        if ($data) {
            return response()->json([
                'status' => 'true',
                'message' => 'Data berhasil ditemukan',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'status' => 'false',
                'message' => 'Data tidak ditemukan',
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dataKebaya = Kebaya::find($id);
        if (empty($dataKebaya)) {
            return response()->json([
                'status' => 'false',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }
 
        $rules = [
            'nama_kebaya' => 'required',
            'nama_brand' => 'required',
            'ukuran' => 'required',
            'kategori' => 'required',
            'harga_sewa' => 'required|numeric',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => 'Data gagal ditambahkan',
                'data' => $validator->errors()
            ], 400);
        }   

        $dataKebaya->nama_kebaya = $request->nama_kebaya;
        $dataKebaya->nama_brand = $request->nama_brand;
        $dataKebaya->ukuran = $request->ukuran;
        $dataKebaya->kategori = $request->kategori;
        $dataKebaya->harga_sewa = $request->harga_sewa;

        $post = $dataKebaya->save();

        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil diupdate',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dataKebaya = Kebaya::find($id);
        if (empty($dataKebaya)) {
            return response()->json([
                'status' => 'false',
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $post = $dataKebaya->delete();

        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil dihapus',
        ], 200);
    }
}
