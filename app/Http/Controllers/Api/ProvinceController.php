<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;

class ProvinceController extends Controller
{
    /**
     * Daftar Province
     *
     * Mengembalikan seluruh data provinsi dengan pagination
     * sebanyak 10 data per halaman dan diurutkan berdasarkan ID.
     */
    #[QueryParameter(
        'page',
        description: 'Nomor halaman',
        type: 'int',
        default: 1
    )]
    public function index()
    {
        return ProvinceResource::collection(
            Province::orderBy('id')->paginate(10)
        );
    }

    /**
     * Tambah Province
     *
     * Menambahkan data provinsi baru berdasarkan validasi ProvinceRequest.
     * Mengembalikan status HTTP 201 jika berhasil.
     */
    public function store(ProvinceRequest $request)
    {
        $province = Province::create($request->validated());

        return (new ProvinceResource($province))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Detail Province
     *
     * Mengembalikan detail satu provinsi berdasarkan ID.
     */
    public function show(Province $province)
    {
        return new ProvinceResource($province);
    }

    /**
     * Ubah Province
     *
     * Memperbarui data provinsi berdasarkan ID
     * menggunakan data yang telah divalidasi.
     */
    public function update(ProvinceRequest $request, Province $province)
    {
        $province->update($request->validated());

        return new ProvinceResource($province);
    }

    /**
     * Hapus Province
     *
     * Menghapus data provinsi apabila tidak memiliki data kota.
     * Mengembalikan HTTP 409 jika provinsi masih memiliki kota.
     */
    public function destroy(Province $province)
    {
        abort_if(
            $province->cities()->exists(),
            409,
            'Province still has cities.'
        );

        $province->delete();

        return response()->noContent();
    }
}