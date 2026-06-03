<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BodyMetric;
use Illuminate\Http\Request;

class BodyMetricController extends Controller
{
    public function index()
    {
        return BodyMetric::orderBy('recorded_at')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recorded_at' => 'required|date',
            'weight' => 'nullable|numeric|min:0',
            'body_fat' => 'nullable|numeric|min:0|max:100',
            'measurements' => 'nullable|array',
            'notes' => 'nullable|string|max:255',
        ]);

        return BodyMetric::create($data);
    }

    public function update(Request $request, BodyMetric $bodyMetric)
    {
        $data = $request->validate([
            'recorded_at' => 'sometimes|date',
            'weight' => 'nullable|numeric|min:0',
            'body_fat' => 'nullable|numeric|min:0|max:100',
            'measurements' => 'nullable|array',
            'notes' => 'nullable|string|max:255',
        ]);

        $bodyMetric->update($data);

        return $bodyMetric;
    }

    public function destroy(BodyMetric $bodyMetric)
    {
        $bodyMetric->delete();

        return response()->noContent();
    }
}
