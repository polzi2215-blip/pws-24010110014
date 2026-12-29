<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class DistrictController extends Controller
{
    /**
     * Daftar District
     *
     * Menampilkan seluruh data kecamatan beserta relasi kota.
     * Data diurutkan berdasarkan kode dan menggunakan pagination.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function index()
    {
        return DistrictResource::collection(
            District::with('city')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    /**
     * Daftar District berdasarkan City
     *
     * Menampilkan seluruh kecamatan berdasarkan kota tertentu.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()
                ->with('city')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    /**
     * Detail District
     *
     * Menampilkan detail kecamatan beserta informasi kota.
     */
    public function show(District $district)
    {
        return new DistrictResource(
            $district->load('city')
        );
    }

    /**
     * Tambah District
     *
     * Menambahkan data kecamatan baru berdasarkan validasi DistrictRequest.
     * Mengembalikan HTTP 201 jika berhasil.
     */
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district->load('city')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Ubah District
     *
     * Memperbarui data kecamatan berdasarkan ID.
     */
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource(
            $district->load('city')
        );
    }

    /**
     * Hapus District
     *
     * Menghapus data kecamatan berdasarkan ID.
     */
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan District
     *
     * Memulihkan data kecamatan yang sebelumnya dihapus.
     * Mengembalikan 404 jika kecamatan tidak ditemukan.
     * Mengembalikan 409 jika kota induknya sudah dihapus.
     */
    #[Response(404, 'District not found.')]
    #[Response(409, 'City is deleted.')]
    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        $city = City::withTrashed()
            ->find($district->city_id);

        abort_if(
            !$city || $city->trashed(),
            409,
            'City is deleted.'
        );

        $district->restore();

        return new DistrictResource(
            $district->load('city')
        );
    }
}