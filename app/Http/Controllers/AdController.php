<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use App\Models\AdCategory;
use App\Models\AdCategoryField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AdController extends Controller
{
    public function create()
    {
        $categories = AdCategory::where('is_active', true)->orderBy('id')->get();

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
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'category'    => ['required', 'string', 'max:100'],
            'price'       => ['nullable', 'numeric', 'min:0'],
            'phone'       => ['required', 'string', 'max:30'],
            'city'        => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'details'     => ['nullable', 'array'],
            'image'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'images'      => ['required', 'array', 'min:1', 'max:8'],
            'images.*'    => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fields = AdCategoryField::where('category_name', $data['category'])
            ->where('is_active', true)
            ->get()
            ->keyBy('field_name');

        [$details, $variantPrices, $errors] = $this->cleanDetails($request->input('details', []), $fields);

        foreach ($fields as $f) {
            if (in_array($f->field_type, ['checkbox_qty', 'checkbox_qty_price']) && empty($details[$f->field_name])) {
                $errors[] = $f->field_label . ': kam se kam 1 option select karo.';
            }
        }

        $finalPrice = !empty($variantPrices)
            ? min($variantPrices)
            : (float) ($data['price'] ?? 0);

        if ($finalPrice <= 0) {
            $errors[] = 'Price zaroori ha.';
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages(['details' => $errors]);
        }

        $storedFiles = [];
        try {
            $ad = DB::transaction(function () use ($request, $data, $details, $finalPrice, &$storedFiles) {
                $imagePath     = $request->file('image')->store('ads', 'public');
                $storedFiles[] = $imagePath;

                $ad = Ad::create([
                    'user_id'     => Auth::id(),
                    'title'       => $data['title'],
                    'category'    => $data['category'],
                    'price'       => $finalPrice,
                    'phone'       => $data['phone'],
                    'city'        => $data['city'],
                    'description' => $data['description'],
                    'details'     => !empty($details) ? $details : null,
                    'image'       => $imagePath,
                    'status'      => 'active',
                ]);

                foreach ($request->file('images') as $photo) {
                    $path          = $photo->store('ads/gallery', 'public');
                    $storedFiles[] = $path;
                    $ad->gallery()->create(['image' => $path]);
                }

                return $ad;
            });
        } catch (\Throwable $e) {
            foreach ($storedFiles as $file) {
                Storage::disk('public')->delete($file);
            }
            report($e);

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Ad save nahi ho saka. Dobara try karo.'], 500);
            }
            return back()->withInput()->withErrors(['general' => 'Ad save nahi ho saka. Dobara try karo.']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your ad has been posted successfully!',
                'ad'      => $ad->load('gallery'),
            ]);
        }

        return back()->with('success', 'Your ad has been posted successfully!');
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

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Ad deleted successfully.']);
        }

        return back()->with('success', 'Ad deleted successfully.');
    }

    private function cleanDetails(array $raw, $fields): array
    {
        $details       = [];
        $variantPrices = [];
        $errors        = [];

        $colorField   = $fields->first(fn($f) => in_array($f->field_name, ['colors', 'color', 'colour']) && $f->field_type === 'checkbox');
        $colorOptions = $colorField ? ($colorField->options ?? []) : [];

        foreach ($raw as $key => $value) {
            $field = $fields->get($key);
            if (!$field && $key !== 'property_type') {
                continue;
            }

            if (is_array($value)) {

                /* ---------- Size / Volume wali field ---------- */
                if (isset($value['enabled']) && is_array($value['enabled'])) {
                    if (!$field) continue;
                    $allowedOpts = $field->options ?? [];
                    $variants    = [];
                    $allColors   = [];

                    foreach ($value['enabled'] as $opt => $isOn) {
                        if (!$isOn || !in_array($opt, $allowedOpts, true)) continue;

                        $colorsRaw = $value['variants'][$opt]['colors'] ?? null;

                        // ---- Size -> Colors -> har color ki Qty + Price ----
                        if (!empty($colorOptions) && is_array($colorsRaw)) {
                            $colors = [];
                            foreach ($colorsRaw as $color => $c) {
                                if (!is_array($c) || empty($c['enabled']) || !in_array($color, $colorOptions, true)) continue;
                                $qty   = isset($c['qty']) && is_numeric($c['qty']) ? (int) $c['qty'] : 0;
                                $price = isset($c['price']) && is_numeric($c['price']) ? (float) $c['price'] : 0;
                                if ($qty < 1 || $price <= 0) {
                                    $errors[] = "{$opt} → {$color}: Qty aur Price sahi bharo.";
                                    continue;
                                }
                                $colors[$color] = ['qty' => $qty, 'price' => $price];
                                $allColors[] = $color;
                            }
                            if (empty($colors)) {
                                $errors[] = "{$opt} select kiya ha lekin koi Color select nahi kiya.";
                                continue;
                            }
                            $prices = array_column($colors, 'price');
                            $variants[$opt] = [
                                'qty'    => array_sum(array_column($colors, 'qty')),
                                'price'  => min($prices),
                                'colors' => $colors,
                            ];
                            array_push($variantPrices, ...$prices);

                        // ---- Sirf Qty + Price (Perfumes volume) ----
                        } else {
                            $qty   = isset($value['qty'][$opt]) && is_numeric($value['qty'][$opt]) ? (int) $value['qty'][$opt] : 0;
                            $price = isset($value['price'][$opt]) && is_numeric($value['price'][$opt]) ? (float) $value['price'][$opt] : 0;
                            if ($qty < 1 || $price <= 0) {
                                $errors[] = "{$opt}: Qty aur Price sahi bharo.";
                                continue;
                            }
                            $variants[$opt] = ['qty' => $qty, 'price' => $price];
                            $variantPrices[] = $price;
                        }
                    }

                    if (!empty($variants)) {
                        // FIX: product page isi shape ko dhoondta ha
                        $details[$key] = ['variants' => $variants];
                        // Colors ko alag se bhi save karo taake filter / listing me kaam aaye
                        if (!empty($allColors)) {
                            $details['colors'] = array_values(array_unique($allColors));
                        }
                    }

                /* ---------- Normal multi-checkbox ---------- */
                } else {
                    $allowedOpts = $field?->options ?? null;
                    $list = array_values(array_filter($value, function ($item) use ($allowedOpts) {
                        if (!is_string($item) || trim($item) === '') return false;
                        return $allowedOpts ? in_array($item, $allowedOpts, true) : true;
                    }));
                    if (!empty($list)) $details[$key] = $list;
                }

            } else {
                $value = is_string($value) ? trim($value) : $value;
                if ($value === null || $value === '') continue;
                if ($field && $field->field_type === 'select' && !empty($field->options) && !in_array($value, $field->options, true)) continue;
                $details[$key] = mb_substr((string) $value, 0, 255);
            }
        }

        return [$details, $variantPrices, $errors];
    }
}