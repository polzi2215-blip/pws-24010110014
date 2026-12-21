<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    // Menampilkan semua data kota
    public function index()
    {
        return CityResource::collection(
            City::with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    // Menampilkan kota berdasarkan provinsi
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()
                ->with('province')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    // Menampilkan satu data kota
    public function show(City $city)
    {
        return new CityResource(
            $city->load('province')
        );
    }

    // Menambahkan data kota
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city->load('province')))
            ->response()
            ->setStatusCode(201);
    }

    // Mengubah data kota
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        return new CityResource(
            $city->load('province')
        );
    }

    // Menghapus data kota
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

    // Memulihkan data kota yang terhapus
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