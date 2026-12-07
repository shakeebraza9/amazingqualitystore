<?php

namespace App\Http\Controllers;


use App\Models\Brand;
use App\Models\Product;
use App\Models\newsletter;
use App\Models\Attribute;
use App\Models\Value;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Page;
use App\Models\ProductCollection;
use App\Models\Variation;
use App\Models\VariationAttribute;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Part\HtmlPart;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class HomeController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }




    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
public function home()
{
    $categories = Category::where('is_enable',1)->where('is_featured',1)->where('parent_id',null)->get();
    $sliders = Slider::where('is_enable',1)->get();
    $products = Product::where('is_enable',1)->where('is_featured',1)->get();
    $collectionProducts = Product::where('is_enable',1)->get();
    $collections = Collection::where('is_featured',1)->orderBy('sort')->get();
    $ProductCollections = ProductCollection::where('is_enable',1)->get();
    $brands = Brand::where('is_enable', 1)->get();

    // 🔻 Get global discount percent from settings table
    $discountSetting = DB::table('settings')->where('field', 'discount_percent')->first();
    $discountPercent = $discountSetting ? floatval($discountSetting->value) : 0;

    // 🔻 Apply discount to all featured products
    foreach ($products as $product) {
        $discountAmount = ($product->price * $discountPercent) / 100;
        $product->price = round($product->price - $discountAmount, 2);
    }

    // 🔻 Apply discount to all collection products
    foreach ($collectionProducts as $product) {
        $discountAmount = ($product->price * $discountPercent) / 100;
        $product->price = round($product->price - $discountAmount, 2);
    }

    return view('theme.home.home', compact(
        'categories',
        'products',
        'sliders',
        'collections',
        'ProductCollections',
        'collectionProducts',
        'brands'
    ));
}




    /**
     * Show the application dashboard.
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // public function shop(Request $request)
    // {

    //     $data = Product::query();

    //     if($request->has('search') && $request->search != ''){

    //         $data->where('title','LIKE',"%{$request->search}%")
    //         ->orWhere('slug', 'LIKE', "%{$request->search}%")
    //         ->orWhere('sku', 'LIKE', "%{$request->search}%")
    //         ->orWhere('details', 'LIKE', "%{$request->search}%")
    //         ->orWhere('description', 'LIKE', "%{$request->search}%")
    //         ->orWhere('meta_title', 'LIKE', "%{$request->search}%")
    //         ->orWhere('meta_description', 'LIKE', "%{$request->searchm}%")
    //         ->orWhere('meta_keywords', 'LIKE', "%{$request->search}%");
    //     }

    //     if ($request->has('sort') && $request->sort != '') {
    //         $sortBy = $request->input('sort');

    //         if ($sortBy == 'latest') {
    //             $data->orderBy('id', 'desc');
    //         } elseif ($sortBy == 'ascending') {
    //             $data->orderBy('title', 'asc');
    //         } elseif ($sortBy == 'descending') {
    //             $data->orderBy('title', 'desc');
    //         } elseif ($sortBy == 'low_to_high') {
    //             $data->orderBy('price', 'asc');
    //         }elseif ($sortBy == 'high_to_low') {
    //             $data->orderBy('price', 'desc');
    //         }
    //     }else{
    //         $data->orderBy('id', 'desc');
    //     }



    //     if($request->has('category') && $request->category != ''){
    //        $category = Category::where('slug',$request->category)->first();
    //        if(!$category){
    //          return back();
    //         }
    //         $data = $data->where('category_id',$category->id);
    //     }


    //     if($request->has('collection') && $request->collection != ''){
    //         $collection = Collection::where('slug',$request->collection)->first();
    //         if(!$collection){
    //           return back();
    //          }

    //             $ProductCollection = ProductCollection::where('collection_id',$collection->id)->get()->pluck('product_id');
    //             $data = $data->whereIn('id',$ProductCollection);

    //     }


    //     $data = $data->paginate(10);
    //     $categories = Category::with('children.children')->where('is_enable',1)->where('parent_id', NULL)->get();
    //     $collections = Collection::where('is_enable',1)->get();

    //     return view('theme.shop.shop',compact('data','categories','collections'));
    // }





public function shop(Request $request)
{
    $productModel = new Product();
    $productTable = $productModel->getTable();
    $hasVariationsRelation = method_exists($productModel, 'variations');

    $data = $hasVariationsRelation
        ? Product::with(['variations'])
        : Product::query();

    // Handle search
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $data->where(function ($query) use ($searchTerm) {
            $query->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('slug', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('details', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('meta_title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('meta_description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('meta_keywords', 'LIKE', "%{$searchTerm}%");
        });
    }

    // Handle sorting
    if ($request->filled('sort')) {
        $sortBy = $request->input('sort');
        switch ($sortBy) {
            case 'latest': $data->orderBy('id', 'desc'); break;
            case 'ascending': $data->orderBy('title', 'asc'); break;
            case 'descending': $data->orderBy('title', 'desc'); break;
            case 'low_to_high': $data->orderBy('price', 'asc'); break;
            case 'high_to_low': $data->orderBy('price', 'desc'); break;
            default: $data->orderBy('id', 'desc'); break;
        }
    } else {
        $data->orderBy('id', 'desc');
    }

    // Handle category filter
    $selectedCategoryId = null;
    if ($request->filled('category')) {
        $category = Category::where('slug', $request->category)->first();
        if (!$category) {
            return back();
        }
        $selectedCategoryId = $category->id;
        $data->where('category_id', $category->id);
        $cat = $request->category;
    } else {
        $cat = '';
    }

    // Handle collection filter
    if ($request->filled('collection')) {
        $collection = Collection::where('slug', $request->collection)->first();
        if (!$collection) {
            return back();
        }
        $productCollectionIds = ProductCollection::where('collection_id', $collection->id)->pluck('product_id');
        $data->whereIn('id', $productCollectionIds);
        $col = $request->collection;
    } else {
        $col = '';
    }

    // Handle Availability - Variation aware
    $numStockCols = array_values(array_filter(
        ['stock', 'qty', 'quantity'],
        fn ($colName) => Schema::hasColumn($productTable, $colName)
    ));
    $boolStockCols = array_values(array_filter(
        ['is_in_stock', 'in_stock', 'is_available'],
        fn ($colName) => Schema::hasColumn($productTable, $colName)
    ));

    // Variation table cols for stock check
    $varNumCols = [];
    $varBoolCols = [];
    $variationTable = null;
    if ($hasVariationsRelation) {
        $variationInstance = $productModel->variations()->getRelated();
        $variationTable = $variationInstance->getTable();
        $varNumCols = array_values(array_filter(
            ['stock', 'qty', 'quantity'],
            fn ($c) => Schema::hasColumn($variationTable, $c)
        ));
        $varBoolCols = array_values(array_filter(
            ['is_in_stock', 'in_stock', 'is_available'],
            fn ($c) => Schema::hasColumn($variationTable, $c)
        ));
    }

    if ($request->filled('stock')) {
        $stockFilter = $request->stock;

        if ($stockFilter === 'in_stock') {
            $data->where(function ($q) use ($numStockCols, $boolStockCols, $hasVariationsRelation, $varNumCols, $varBoolCols) {
                // Parent stock
                $hasParentCheck = false;
                foreach ($numStockCols as $colName) {
                    $q->{$hasParentCheck ? 'orWhere' : 'where'}($colName, '>', 0);
                    $hasParentCheck = true;
                }
                foreach ($boolStockCols as $colName) {
                    $q->{$hasParentCheck ? 'orWhere' : 'where'}($colName, 1);
                    $hasParentCheck = true;
                }
                // Koi 1 variation bhi In Stock ho to product In Stock
                if ($hasVariationsRelation && (count($varNumCols) > 0 || count($varBoolCols) > 0)) {
                    $q->orWhereHas('variations', function ($vq) use ($varNumCols, $varBoolCols) {
                        $vq->where(function ($sub) use ($varNumCols, $varBoolCols) {
                            $first = true;
                            foreach ($varNumCols as $c) {
                                $sub->{$first ? 'where' : 'orWhere'}($c, '>', 0);
                                $first = false;
                            }
                            foreach ($varBoolCols as $c) {
                                $sub->{$first ? 'where' : 'orWhere'}($c, 1);
                                $first = false;
                            }
                        });
                    });
                }
                // Agar na parent me stock column ha na variation me, to sab ko In Stock maano
                if (!$hasParentCheck && !($hasVariationsRelation && (count($varNumCols) > 0 || count($varBoolCols) > 0))) {
                    $q->whereRaw('1 = 1');
                }
            });
        } elseif ($stockFilter === 'out_of_stock') {
            $data->where(function ($q) use ($numStockCols, $boolStockCols, $hasVariationsRelation, $varNumCols, $varBoolCols) {
                // Parent out of stock
                foreach ($numStockCols as $colName) {
                    $q->where(function ($sub) use ($colName) {
                        $sub->where($colName, '<=', 0)->orWhereNull($colName);
                    });
                }
                foreach ($boolStockCols as $colName) {
                    $q->where(function ($sub) use ($colName) {
                        $sub->where($colName, 0)->orWhereNull($colName);
                    });
                }
                // Aur koi bhi variation In Stock na ho
                if ($hasVariationsRelation && (count($varNumCols) > 0 || count($varBoolCols) > 0)) {
                    $q->whereDoesntHave('variations', function ($vq) use ($varNumCols, $varBoolCols) {
                        $vq->where(function ($sub) use ($varNumCols, $varBoolCols) {
                            $first = true;
                            foreach ($varNumCols as $c) {
                                $sub->{$first ? 'where' : 'orWhere'}($c, '>', 0);
                                $first = false;
                            }
                            foreach ($varBoolCols as $c) {
                                $sub->{$first ? 'where' : 'orWhere'}($c, 1);
                                $first = false;
                            }
                        });
                    });
                }
            });
        }
    }

    // Handle Variation / Swatch filter
    $availableVariations = collect();
    if ($hasVariationsRelation) {
        $variationInstance = $productModel->variations()->getRelated();
        $variationTable = $variationInstance->getTable();

        $varTextCols = array_values(array_filter(
            ['title', 'name', 'size', 'color', 'value'],
            fn ($colName) => Schema::hasColumn($variationTable, $colName)
        ));
        $varColorCols = array_values(array_filter(
            ['color_code', 'hex'],
            fn ($colName) => Schema::hasColumn($variationTable, $colName)
        ));

        if ($request->filled('variation') && count($varTextCols) > 0) {
            $selectedVar = $request->variation;
            $data->whereHas('variations', function ($q) use ($varTextCols, $selectedVar) {
                $q->where(function ($sub) use ($varTextCols, $selectedVar) {
                    foreach ($varTextCols as $idx => $colName) {
                        $sub->{$idx === 0 ? 'where' : 'orWhere'}($colName, $selectedVar);
                    }
                });
            });
        }

        $selectCols = array_merge($varTextCols, $varColorCols);
        if (count($selectCols) > 0) {
            $availableVariations = DB::table($variationTable)
                ->select($selectCols)
                ->distinct()
                ->limit(24)
                ->get();
        }
    }

    $data = $data->paginate(12);

    $categories = Category::with('children.children')->where('is_enable', 1)->whereNull('parent_id')->get();
    $collections = Collection::where('is_enable', 1)->get();

    $getcategories = $request->filled('category') ? $request->category : null;
    $getCollection = $request->filled('collection') ? $request->collection : null;

    $discountSetting = DB::table('settings')->where('field', 'discount_percent')->first();
    $discountPercent = $discountSetting ? floatval($discountSetting->value) : 0;

    foreach ($data as $product) {
        if ($discountPercent > 0) {
            $discountAmount = ($product->price * $discountPercent) / 100;
            $product->price = round($product->price - $discountAmount, 2);
        }
    }

    $topRatedQuery = $hasVariationsRelation ? Product::with(['variations']) : Product::query();
    if (Schema::hasColumn($productTable, 'rating')) {
        $topRatedQuery->orderBy('rating', 'desc');
    } else {
        $topRatedQuery->orderBy('id', 'desc');
    }
    $topRatedProducts = $topRatedQuery->limit(4)->get();

    foreach ($topRatedProducts as $topProduct) {
        if ($discountPercent > 0) {
            $discountAmount = ($topProduct->price * $discountPercent) / 100;
            $topProduct->price = round($topProduct->price - $discountAmount, 2);
        }
    }

    $currentIds = $data->pluck('id')->toArray();
    $relatedQuery = ($hasVariationsRelation ? Product::with(['variations']) : Product::query())
        ->whereNotIn('id', $currentIds);

    if ($selectedCategoryId) {
        $relatedQuery->where('category_id', $selectedCategoryId);
    }

    $relatedProducts = $relatedQuery->inRandomOrder()->limit(4)->get();

    if ($relatedProducts->count() < 4) {
        $excludeMore = array_merge($currentIds, $relatedProducts->pluck('id')->toArray());
        $fallbackProducts = ($hasVariationsRelation ? Product::with(['variations']) : Product::query())
            ->whereNotIn('id', $excludeMore)
            ->inRandomOrder()
            ->limit(4 - $relatedProducts->count())
            ->get();
        $relatedProducts = $relatedProducts->merge($fallbackProducts);
    }

    foreach ($relatedProducts as $relProduct) {
        if ($discountPercent > 0) {
            $discountAmount = ($relProduct->price * $discountPercent) / 100;
            $relProduct->price = round($relProduct->price - $discountAmount, 2);
        }
    }

    return view('theme.shop.shop', compact(
        'data',
        'categories',
        'collections',
        'getcategories',
        'getCollection',
        'col',
        'cat',
        'topRatedProducts',
        'relatedProducts',
        'availableVariations'
    ));
}
    public function shopData(Request $request)
    {
        if ($request->ajax()) {
            $data = Product::query();

            // Check if collection filter is provided
            if ($request->has('collection') && $request->collection != '') {
                $collection = Collection::where('slug', $request->collection)->first();

                // If collection not found, return a response (optional)
                if (!$collection) {
                    return response()->json(['error' => 'Collection not found'], 404);
                }

                // Get product IDs belonging to the collection
                $productCollectionIds = ProductCollection::where('collection_id', $collection->id)
                    ->pluck('product_id')
                    ->toArray();

                // Filter products based on the collection IDs
                $data->whereIn('id', $productCollectionIds);
            }
            if($request->has('category') && $request->category != ''){
                $category = Category::where('slug', $request->category)->first();
                if(!$category){
                    return back();
                }
                $data->where('category_id', $category->id);
            }

            // Fetch products based on the query
            $products = $data->get();

            // Return JSON response
            return response()->json(['products' => $products]);
        }

        // Handle non-AJAX requests (optional)
        return back();
    }


     /**
     * Show the application dashboard.
     * @return \Illuminate\Contracts\Support\Renderable
     */

     public function product($id)
{
    $product = Product::with(['variations.attributes.values', 'variations.attributes.attribute'])
        ->where('slug', $id)
        ->firstOrFail();

    $releated_products = Product::orderByRaw('RAND()')->limit(5)->get();

    // Discount percent (backend settings se)
    $discountSetting = DB::table('settings')->where('field', 'discount_percent')->first();
    $discount = ($discountSetting && is_numeric($discountSetting->value)) ? (float) $discountSetting->value : 0;

    // Original price (discount se PEHLE) - view me cut-price dikhane ke liye
    $originalPrice = (float) $product->price;

    if ($discount > 0 && $product->price > 0) {
        $product->price = round($product->price - ($product->price * $discount) / 100, 2);
    }

    $attributes = [];
    $values = [];
    $variations = [];

    foreach ($product->variations as $variation) {
        foreach ($variation->attributes as $attribute) {

            $originalVariationPrice = (float) $variation->price;
            $variationPrice = $originalVariationPrice;
            if ($discount > 0 && $variationPrice > 0) {
                $variationPrice = round($variationPrice - ($variationPrice * $discount) / 100, 2);
            }

            $variations[] = [
                'variation_id'    => $variation->id,
                'sku'             => $variation->sku,
                'quantity'        => $variation->quantity,
                'price'           => $variationPrice,          // discounted
                'original_price'  => $originalVariationPrice,  // discount se pehle
                'image'           => $variation->image,
                'attribute_id'    => $attribute->attribute->id,
                'attribute_title' => $attribute->attribute->title,
                'value_id'        => $attribute->values->id,
                'value_title'     => $attribute->values->title,
            ];

            $attributes[$attribute->attribute->id] = $attribute->attribute->toArray();
            $values[$attribute->values->id] = $attribute->values->toArray();
        }
    }

    return view('theme.product.product-detail', compact(
        'product',
        'attributes',
        'values',
        'variations',
        'releated_products',
        'discount',
        'originalPrice'
    ));
}


    /**
     * Show the application dashboard.
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function category($id)
    {

        $category = Category::where('slug',$id)->first();
        if(!$category){
          return back();
        }
        $categories = Category::where('parent_id',$category->id)->get();
        return view('theme.category',compact('category','categories'));

    }
    public function pageContent($slug){
        $pageData = Page::where('slug', $slug)->first();
        if(!$pageData){
            return back()->with('error', 'Record Not Found');
        }

        return view('theme.page', compact('pageData'));
    }
    public function test(){
        Mail::send('theme.emails.order-confirmation-email',[], function($message){

            $message->to("supermanman0300@gmail.com");
            $message->subject('Order Receipt - ' . '[ID]');
            $message->from(env('MAIL_USERNAME'), env('MAIL_FROM_NAME'));

        });

    }
    public function newslettertSubmit(Request $request)
    {

        $request->validate([
            'EMAIL' => 'required|email',
        ]);

        // Create a new newsletter subscriber
        $subscriber = new newsletter();
        $subscriber->email = $request->input('EMAIL');
        $subscriber->save();
        return response()->json(['message' => 'Subscription successful'], 200);
    }


public function storeReview(\Illuminate\Http\Request $request)
{
    $request->validate([
        'product_id' => 'required|integer',
        'rating' => 'required|integer|min:1|max:5',
        'comment' => 'required|string|max:2000',
    ]);

    // ===== 1 USER = 1 REVIEW PER PRODUCT - CHECK =====
    $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
        ->where(function($q) use ($request){
            $q->where('product_id', $request->product_id)
              ->orWhere('ad_id', $request->product_id);
        })->exists();

    if($alreadyReviewed){
        return back()->with('error', 'You have already reviewed this product. You can only submit 1 review per product.');
    }

    \App\Models\Review::create([
        'product_id' => $request->product_id,
        'ad_id' => $request->product_id,
        'user_id' => auth()->id(),
        'name' => auth()->user()->name ?? 'Customer',
        'customer_name' => auth()->user()->name ?? 'Customer',
        'rating' => $request->rating,
        'comment' => $request->comment,
        'review' => $request->comment,
        'variation' => $request->variation,
        'size' => $request->variation,
        'status' => 'approved',
    ]);

    return back()->with('success', 'Thank you! Your review has been submitted.');
}

}