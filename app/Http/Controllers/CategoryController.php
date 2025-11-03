<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CategoryController extends Controller
{
    public function show($category)
{
    $products = \App\Models\Product::where('category', $category)->get();

    $productsData = $products->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => "₱" . number_format($p->price, 2),
            'images' => [$p->image],
            'colors' => ['Black', 'Brown', 'Tan'],
            'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
            'soldOut' => [],
        ];
    });

    return view("categories.$category", compact('products', 'productsData'));
}

  public function boots()
{
     $products = \App\Models\Product::where('category', 'boots')->get();

    // Prepare JS-friendly data
    $productsData = $products->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => "₱" . number_format($p->price, 2),
            'images' => [$p->image],
            'colors' => ['Black','Brown','Tan'],
            'sizes' => ['S','M','L','XL','XXL'],
            'soldOut' => [],
        ];
    });

    return view('categories.boots', compact('products', 'productsData'));
}
public function lowcut()
{
    $products = \App\Models\Product::where('category', 'lowcut')->get();

    $productsData = $products->map(function($p) {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => "₱" . number_format($p->price, 2),
            'images' => [$p->image],
            'colors' => ['Black','Brown','Tan'],
            'sizes' => ['S','M','L','XL','XXL'],
            'soldOut' => [],
        ];
    });

    return view('categories.lowcut', compact('products', 'productsData'));
}

    public function index()
    {
        // Fetch only slippers category products
        $products = Product::where('category', 'slippers')->get();

        return view('categories.slippers', compact('products'));
    }
 public function womentshirts()
{
    $products = Product::where('category', 'womentshirts')->get();

    return view('categories.womentshirts', compact('products'));
}
public function mentshirts()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'mentshirts')->get();

        // Pass to the Blade view
        return view('categories.mentshirts', compact('products'));
    }

public function mentanktops()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'mentanktops')->get();

        // Pass to the Blade view
        return view('categories.mentanktops', compact('products'));
    }
    public function mensweatshirt()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'mensweatshirt')->get();

        // Pass to the Blade view
        return view('categories.mensweatshirt', compact('products'));
    }
    public function menjeans()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'menjeans')->get();

        // Pass to the Blade view
        return view('categories.menjeans', compact('products'));
    }
    public function menjoggers()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'menjoggers')->get();

        // Pass to the Blade view
        return view('categories.menjoggers', compact('products'));
    }
    public function menjorts()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'menjorts')->get();

        // Pass to the Blade view
        return view('categories.menjorts', compact('products'));
    }
    public function menbags()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'menbags')->get();

        // Pass to the Blade view
        return view('categories.menbags', compact('products'));
    }
    public function menwatches()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'menwatches')->get();

        // Pass to the Blade view
        return view('categories.menwatches', compact('products'));
    }
     public function mencaps()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'mencaps')->get();

        // Pass to the Blade view
        return view('categories.mencaps', compact('products'));
    }
     public function womencroptops()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womencroptops')->get();

        // Pass to the Blade view
        return view('categories.womencroptops', compact('products'));
    }
    public function womensweaters()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womensweaters')->get();

        // Pass to the Blade view
        return view('categories.womensweaters', compact('products'));
    }
    public function womenjeans()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womenjeans')->get();

        // Pass to the Blade view
        return view('categories.womenjeans', compact('products'));
    }
    public function womenshorts()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womenshorts')->get();

        // Pass to the Blade view
        return view('categories.womenshorts', compact('products'));
    }
     public function womenskirts()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womenskirts')->get();

        // Pass to the Blade view
        return view('categories.womenskirts', compact('products'));
    }
    public function womenbags()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womenbags')->get();

        // Pass to the Blade view
        return view('categories.womenbags', compact('products'));
    }
    public function womennecklaces()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womennecklaces')->get();

        // Pass to the Blade view
        return view('categories.womennecklaces', compact('products'));
    }
    public function womensunglasses()
    {
        // Fetch products from your seeder (filtered by category)
        $products = Product::where('category', 'womensunglasses')->get();

        // Pass to the Blade view
        return view('categories.womensunglasses', compact('products'));
    }
   public function kidstshirts()
{
    $products = \App\Models\Product::where('category', 'kidstshirts')->get();
    return view('kidstshirt', compact('products'));
}
public function kidstanktops()
{
    $products = \App\Models\Product::where('category', 'kidstanktops')->get();
    return view('kidstanktops', compact('products'));
}
public function kidssweatshirts()
{
    $products = \App\Models\Product::where('category', 'kidssweatshirts')->get();
    return view('kidssweatshirts', compact('products'));
}
public function kidsjeans()
{
    $products = \App\Models\Product::where('category', 'kidsjeans')->get();
    return view('kidsjeans', compact('products'));
}
public function kidsjoggers()
{
    $products = \App\Models\Product::where('category', 'kidsjoggers')->get();
    return view('kidsjoggers', compact('products'));
}
public function kidsshorts()
{
    $products = \App\Models\Product::where('category', 'kidsshorts')->get();
    return view('kidsshorts', compact('products'));
}
public function kidsbackpacks()
{
    $products = \App\Models\Product::where('category', 'kidsbackpacks')->get();
    return view('kidsbackpacks', compact('products'));
}
public function kidssocks()
{
    $products = \App\Models\Product::where('category', 'kidssocks')->get();
    return view('kidssocks', compact('products'));
}

public function kidstoys()
{
    $products = \App\Models\Product::where('category', 'kidstoys')->get();
    return view('kidstoys', compact('products'));
}
}