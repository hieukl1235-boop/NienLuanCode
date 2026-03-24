<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Variant_attribute;

class ProductsController extends Controller
{
  public function index($id = null)
  {
    if ($id) {
      $products = Product::whereHas(
        'category',
        function ($q) use ($id) {
          $q->where('id', $id);
        }
      )->with([
        'category',
        'productImages',
        'productVariants.price',
        'productVariants.discount' => function ($q) {
          $q->where('start_date', '<=', now())
            ->where(function ($q) {
              $q->where('end_date', '>=', now())
                ->orWhereNull('end_date');
            });
        },
      ])->get();
      $categories = Category::all();
      return view('products.index', compact('products', 'categories'));
    } else {
      $products = Product::with([
        'category',
        'productImages',
        'productVariants.price',
        'productVariants.discount' => function ($q) {
          $q->where('start_date', '<=', now())
            ->where(function ($q) {
              $q->where('end_date', '>=', now())
                ->orWhereNull('end_date');
            });
        },
      ])->get();
      $categories = Category::all();
      return view('products.index', compact('products', 'categories'));
    }
  }


  public function productDetail($id)
  {
    $p = Product::with([
      'category',
      'brand',
      'productVariants.variantImages',
      'productVariants.variantAttributes.attributeValue.Attribute',
    ])->findOrFail(id: $id);
    $reviews = $p->reviews()->with('user')->get();
    $attributeNames = $p->ProductVariants
      ->flatMap(fn($v) => $v->variantAttributes)   // gộp tất cả variantAttributes
      ->map(fn($va) => $va->attributeValue->attribute->name) // lấy tên thuộc tính
      ->unique(); // loại trùng
    return view('products.product_detail', compact('p', 'attributeNames', 'reviews'));
  }
  public function search(Request $request)
  {
    $keyword = $request->input('q');

    $products = Product::where('name', 'like', '%' . $keyword . '%')
      ->with([
        'category',
        'productImages',
        'productVariants.price',
        'productVariants.discount' => function ($q) {
          $q->where('start_date', '<=', now())
            ->where(function ($q) {
              $q->where('end_date', '>=', now())
                ->orWhereNull('end_date');
            });
        },
      ])
      ->get();

    $categories = Category::all();

    return view('products.index', compact('products', 'categories'));
  }
}
