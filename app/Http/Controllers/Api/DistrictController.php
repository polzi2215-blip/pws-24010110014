<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    // Menampilkan semua kecamatan
    public function index()
    {
        return DistrictResource::collection(
            District::with('city')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    // Menampilkan kecamatan berdasarkan kota
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()
                ->with('city')
                ->orderBy('code')
                ->paginate(10)
        );
    }

    // Menampilkan detail kecamatan
    public function show(District $district)
    {
        return new DistrictResource(
            $district->load('city')
        );
    }

    // Menambahkan kecamatan
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district->load('city')))
            ->response()
            ->setStatusCode(201);
    }

    // Mengubah kecamatan
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());

        return new DistrictResource(
            $district->load('city')
        );
    }

    // Menghapus kecamatan
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    // Memulihkan kecamatan yang terhapus
    public function restore(int $id)
    {
        $district = District::onlyTrashed()->findOrFail($id);

        $city = City::withTrashed()->find($district->city_id);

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