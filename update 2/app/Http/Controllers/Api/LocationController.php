<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Product;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class LocationController extends Controller
{
    public function findRecommended(Request $request)
    {
        $request->validate([
            'regency' => 'required|string',
            'product_id' => 'required|integer|exists:products,id',
        ]);

        $product = Product::select('category_id')->find($request->product_id);

        if (!$product) {
            return response()->json([], 200);
        }

        // 🔹 1. Ambil dari businesses
        $businesses = Business::query()
            ->where('status', 'active')
            ->where('is_recommended', true)
            ->where('regency', $request->regency)
            ->select('id', 'name', 'address', 'phone', 'regency')
            ->get()
            ->map(function ($b) {
                return [
                    'id' => 'B-' . $b->id, // prefix biar unik
                    'name' => $b->name,
                    'address' => $b->address,
                    'phone' => $b->phone,
                    'regency' => $b->regency,
                    'source' => 'business',
                ];
            });

        // 🔹 2. Ambil dari user_profiles
        $profiles = UserProfile::query()
            ->where('is_recommended', true)
            ->where('regency', $request->regency)
            ->select('id', 'business_name as name', 'address', 'phone', 'regency')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => 'U-' . $p->id, // prefix biar gak tabrakan id
                    'name' => $p->name,
                    'address' => $p->address,
                    'phone' => $p->phone,
                    'regency' => $p->regency,
                    'source' => 'user_profile',
                ];
            });

        // 🔹 3. Gabungkan dua hasil
        $merged = $businesses->merge($profiles)->values();

        // 🔹 4. Return hasil gabungan
        return response()->json($merged);
    }
}
