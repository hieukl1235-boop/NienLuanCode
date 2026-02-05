<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Http\Requests\InsertProductToCart;
use App\Http\Requests\UpdateCart;

class SellerController extends Controller
{
    public function index()
    {
        $user_id = Auth::user()->id;
        $cart = Cart::wherehas('user', function ($q) use ($user_id) {
            $q->where('id', $user_id);
        })->with(
            [
                // lấy tên sản phẩm
                'cartItems.productVariant.product',
                // lấy tên đại diện biến thể
                'cartItems.productVariant.variantAttributes.attributeValue.attribute',
                //lấy giá trị biến thể giống ở trên tời attributeValue
                //lấy giá và giảm giá
                'cartItems.productVariant.price.discount',
                // lấy hình ảnh 
                'cartItems.productVariant.product.productImages',
                // lấy số lượng 
                'cartItems.productVariant.inventory'
            ]
        )->get();
        $total = 0;

        foreach ($cart as $c) {
            foreach ($c->cartItems as $ct) {
                $total = $total + $ct->cost_product * $ct->quantity;
            }
        }


        return view('products.cart', compact('cart', 'total'));
    }
    public function cartItem($id)
    {
        $products = Product::with([
            'productImages',
            'productVariants.price',
            'productVariants.discount' => function ($q) {
                $q->where('start_date', '<=', now())
                  ->where('end_date', '>=', now());
            },
            'productVariants.variantImages',
            'productVariants.variantAttributes.attributeValue.attribute',
        ])->findOrFail($id);;
        return view('products.cart_item', compact('products'));
    }
    public function insertToCart(InsertProductToCart $request)
    {
        $user_id = Auth::user()->id;
        $variant = ProductVariant::findOrFail($request->variant_id);
        $cart = Cart::firstOrCreate(
            ['user_id' => $user_id]
        );
        $item = CartItem::where('cart_id', $cart->id)
            ->where('variant_id', $request->variant_id)
            ->first();
        if ($item) {
            $item->quantity += $request->quantity;
            $item->save();
            return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity
            ]);
            return redirect()->back()->with('success', 'Thêm vào giỏ hàng thành công');
        }
    }

  public function updateCartItem(UpdateCart $request)
{
    $user = Auth::user()->id;

    $item = CartItem::whereHas('cart', function ($q) use ($user) {
        $q->where('user_id', $user);
    })->where('variant_id', $request->variant_id)->firstOrFail();

    if ($request->action === 'increase') {
        $item->quantity++;
    } 
    elseif ($request->action === 'decrease' && $item->quantity > 1) {
        $item->quantity--;
    } 
    elseif ($request->filled('quantity')) {
        $item->quantity = max(1, (int) $request->quantity);
    }

    $item->save();
    return redirect()->back()->with('success', 'Cập nhật giỏ hàng thành công');
}


    public function deleteCartItem($id)
    {
        $user = Auth::user()->id;

        $item = CartItem::whereHas('cart', function ($q) use ($user) {
            $q->where('user_id', $user);
        })
            ->where('variant_id', $id)
            ->firstOrFail();

        $item->delete();

        return redirect()->back()->with('success', 'Xóa sản phẩm khỏi giỏ hàng thành công');
    }
}
