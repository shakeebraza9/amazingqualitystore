<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdCategory;
use App\Models\AdCategoryField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function create()
    {
        $categories = AdCategory::where('is_active', true)->orderBy('id')->get();

        // Active fields grouped by category_name and sub_type
        $categoryFields = AdCategoryField::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('category_name');

        $myAds = Ad::where('user_id', Auth::id())->latest()->get();

        return view('theme.user.post-ad', compact('categories', 'categoryFields', 'myAds'));
    }

public function store(Request $request)
{
    try {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:100'],
            'price'       => ['required', 'numeric', 'min:1'],
            'phone'       => ['required', 'string', 'max:30'],
            'city'        => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'details'     => ['nullable', 'array'],
            'image'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'images'      => ['nullable', 'array', 'max:8'],
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $details = collect($request->input('details', []))
            ->filter(function ($value) {
                if (is_null($value) || $value === '' || $value === []) return false;
                if (is_array($value) && isset($value['enabled']) && empty($value['enabled'])) return false;
                return true;
            })
            ->map(function ($value) {
                if (is_array($value) && isset($value['enabled'], $value['qty'])) {
                    $clean = [];
                    foreach ($value['enabled'] as $name => $on) {
                        if (!empty($on) && isset($value['qty'][$name])) {
                            $clean[$name] = $value['qty'][$name];
                        }
                    }
                    return $clean;
                }
                return $value;
            })
            ->filter(fn($value) => $value !== [] && $value !== '')
            ->toArray();

        $coverPath = $request->file('image')->store('ads/cover', 'public');

        $ad = Ad::create([
            'user_id'     => Auth::id(),
            'title'       => $data['title'],
            'category'    => $data['category'],
            'price'       => $data['price'],
            'phone'       => $data['phone'],
            'city'        => $data['city'],
            'description' => $data['description'] ?? null,
            'details'     => !empty($details) ? $details : null,
            'image'       => $coverPath,
            'status'      => 'active',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $ad->gallery()->create([
                    'image'      => $file->store('ads/gallery', 'public'),
                    'sort_order' => $index,
                ]);
            }
        }

        // ✅ AJAX ko hamesha JSON do — yehi main fix ha
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your ad has been posted successfully!',
                'ad'      => $ad->load('gallery'),
            ]);
        }

        return back()->with('success', 'Your ad has been posted successfully!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Validation error bhi JSON me bhejo taake form ka data na urre
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors'  => $e->errors(),
            ], 422);
        }
        throw $e;
    } catch (\Throwable $e) {
        \Log::error('Post Ad failed: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Server error: '.$e->getMessage(),
            ], 500);
        }
        throw $e;
    }
}

public function destroy(Ad $ad)
{
    abort_if($ad->user_id !== Auth::id(), 403);

    if ($ad->image) {
        Storage::disk('public')->delete($ad->image);
    }
    foreach ($ad->gallery as $g) {
        if ($g->image) Storage::disk('public')->delete($g->image);
    }
    $ad->delete();

    // ✅ Delete bhi JSON
    if (request()->ajax() || request()->wantsJson()) {
        return response()->json(['success' => true, 'message' => 'Ad deleted successfully.']);
    }

    return back()->with('success', 'Ad deleted successfully.');
}

}