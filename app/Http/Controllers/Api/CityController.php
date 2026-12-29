<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;
use Dedoc\Scramble\Attributes\QueryParameter;
use Dedoc\Scramble\Attributes\Response;

class CityController extends Controller
{
    /**
     * Daftar City
     *
     * Menampilkan seluruh data kota beserta relasi province.
     * Data diurutkan berdasarkan kode kota dan menggunakan pagination.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function index()
    {
        return CityResource::collection(
            City::with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    /**
     * Daftar City berdasarkan Province
     *
     * Menampilkan seluruh kota berdasarkan provinsi tertentu.
     */
    #[QueryParameter('page', description: 'Nomor halaman', type: 'int', default: 1)]
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()
                ->with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    /**
     * Detail City
     *
     * Menampilkan detail kota beserta informasi provinsinya.
     */
    public function show(City $city)
    {
        return new CityResource(
            $city->load('province')
        );
    }

    /**
     * Tambah City
     *
     * Menambahkan data kota baru berdasarkan validasi CityRequest.
     * Mengembalikan HTTP 201 jika berhasil.
     */
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city->load('province')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Ubah City
     *
     * Memperbarui informasi kota berdasarkan ID.
     */
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource(
            $city->load('province')
        );
    }

    /**
     * Hapus City
     *
     * Menghapus data kota jika tidak memiliki data district.
     * Mengembalikan HTTP 409 jika masih memiliki district.
     */
    #[Response(409, 'City still has districts.')]
    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(),
            409,
            'City still has districts.'
        );

        $city->delete();

        return response()->noContent();
    }

    /**
     * Pulihkan City
     *
     * Memulihkan data kota yang sebelumnya dihapus.
     * Mengembalikan 404 jika kota tidak ditemukan.
     * Mengembalikan 409 jika provinsi induknya sudah dihapus.
     */
    #[Response(404, 'City not found.')]
    #[Response(409, 'Province is deleted.')]
    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        $province = Province::withTrashed()
            ->find($city->province_id);

        abort_if(
            !$province || $province->trashed(),
            409,
            'Province is deleted.'
        );

        $city->restore();

        return new CityResource(
            $city->load('province')
        );
    }
}