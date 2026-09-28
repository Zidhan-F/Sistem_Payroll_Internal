<?php

namespace App\Http\Controllers;

use App\Models\WorkLocationModel;
use Illuminate\Http\Request;

class WorkLocationController extends Controller
{
    public function index()
    {
        $clientId = getDefaultClientId();

        $locations = WorkLocationModel::with(['client', 'division', 'department', 'position'])
            ->where('client_id', $clientId)
            ->get()
            ->map(function ($item) {
                $data = $item->toArray();
                $data['nama_klien']  = $item->client?->nama;
                $data['nama_divisi'] = $item->division?->nama;
                $data['nama_dept']   = $item->department?->nama;
                $data['nama_posisi'] = $item->position?->nama;
                return $data;
            });

        return response()->json($locations);
    }

    public function show($id)
    {
        $location = WorkLocationModel::find($id);

        if (!$location) {
            return response()->json(['error' => 'Data lokasi kerja tidak ditemukan'], 404);
        }

        return response()->json($location);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'lokasi_kerja'   => 'required|string|max:255',
            'location_code'  => 'nullable|string|max:100',
            'division_id'    => 'nullable|integer',
            'department_id'  => 'nullable|integer',
            'position_id'    => 'nullable|integer',
            'provinsi'       => 'nullable|string',
            'kota_kabupaten' => 'nullable|string',
        ]);

        $validated['client_id'] = getDefaultClientId();

        foreach (['division_id', 'department_id', 'position_id'] as $field) {
            if (array_key_exists($field, $validated) && ($validated[$field] === '' || $validated[$field] === 'null' || $validated[$field] == 0)) {
                $validated[$field] = null;
            }
        }

        $location = WorkLocationModel::create($validated);

        return response()->json($location, 201);
    }

    public function update(Request $request, $id)
    {
        $location = WorkLocationModel::find($id);

        if (!$location) {
            return response()->json(['error' => 'Data lokasi kerja tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'lokasi_kerja'   => 'sometimes|required|string|max:255',
            'location_code'  => 'nullable|string|max:100',
            'division_id'    => 'nullable|integer',
            'department_id'  => 'nullable|integer',
            'position_id'    => 'nullable|integer',
            'provinsi'       => 'nullable|string',
            'kota_kabupaten' => 'nullable|string',
        ]);

        foreach (['division_id', 'department_id', 'position_id'] as $field) {
            if (array_key_exists($field, $validated) && ($validated[$field] === '' || $validated[$field] === 'null' || $validated[$field] == 0)) {
                $validated[$field] = null;
            }
        }

        $location->update($validated);

        return response()->json($location);
    }

    public function delete($id)
    {
        $location = WorkLocationModel::find($id);

        if (!$location) {
            return response()->json(['error' => 'Data lokasi kerja tidak ditemukan'], 404);
        }

        $location->delete();

        return response()->json(['message' => 'Work location deleted successfully']);
    }
}
