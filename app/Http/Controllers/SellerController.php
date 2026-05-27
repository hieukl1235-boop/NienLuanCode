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
use App\Models\OrderItem;
use App\Models\Order;
use App\Http\Requests\BuyRequest;
use App\Models\inventory;
use App\Models\Address;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\review;
use App\Http\Requests\ReviewRequest;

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
                'cartItems.productVariant.inventory',
                'user.addresses',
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

            'productVariants' => function ($q) {
                $q->where('status', 'active');
            },

            'productVariants.price',

            'productVariants.discount' => function ($q) {
                $q->where('start_date', '<=', now())
                    ->where(function ($q2) {
                        $q2->where('end_date', '>=', now())
                            ->orWhereNull('end_date');
                    });
            },

            'productVariants.variantImages',
            'productVariants.variantAttributes.attributeValue.attribute',
        ])
            ->whereHas('productVariants', function ($q) {
                $q->where('status', 'active');
            })
            ->findOrFail($id);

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
            return redirect()->route('cart')->with('success', 'Cập nhật giỏ hàng thành công');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity
            ]);
        }
        return redirect()->route('cart')->with('success', 'Thêm vào giỏ hàng thành công');
    }

    public function updateCartItem(UpdateCart $request)
    {
        $user = Auth::user()->id;

        $item = CartItem::whereHas('cart', function ($q) use ($user) {
            $q->where('user_id', $user);
        })->where('variant_id', $request->variant_id)->firstOrFail();

        if ($request->action === 'increase') {
            $item->quantity++;
        } elseif ($request->action === 'decrease' && $item->quantity > 1) {
            $item->quantity--;
        } elseif ($request->filled('quantity')) {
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

    // đặt hàng 
    function buy(BuyRequest $request)
    {
        $address = DB::table('addresses')->where('user_id', Auth::id())->first();
        if (!$address) {
            return redirect()->route("user.profile")->with('error', 'Vui lòng thêm địa chỉ trước khi đặt hàng');
        }
        $infor = DB::table('users')->where('id', Auth::id())->first();
        if (!$infor) {
            return redirect()->back()->with('error', 'Vui lòng cập nhật thông tin cá nhân trước khi đặt hàng');
        }
        $cart = Cart::where('user_id', Auth::id())->with('cartItems.productVariant.inventory', 'cartItems.productVariant.product')->firstOrFail();
        // kiểm tra số lượng
        foreach ($cart->cartItems as $ci) {
            $variant = $ci->productVariant;
            if ($ci->quantity > $variant->inventory->quantity) {
                return redirect()->back()->with('error', 'Sản phẩm ' . $variant->product->name . ' chỉ còn ' . $variant->inventory->quantity . ' sản phẩm trong kho');
            }
        }
        // tao don hang 
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $request->total,
            'status' => 'Chờ xác nhận',
        ]);
        // tao order item
        foreach ($cart->cartItems as $ci) {
            OrderItem::create([
                'order_id' => $order->id,
                'variant_id' => $ci->variant_id,
                'quantity' => $ci->quantity,
                'price' => $ci->productVariant->price->price
                    - ($ci->productVariant->price->price * (($ci->productVariant->discount->discount_percent ?? 0) / 100)),
            ]);
            // tru so luong trong kho
            $quantity = $ci->productVariant->inventory->quantity - $ci->quantity;
            inventory::where(
                'variant_id',
                $ci->variant_id
            )->update([
                'quantity' => $quantity
            ]);
            // xoa cart item
            $ci->delete();
        }
        return redirect()->route("cart");
    }

    // xem don hang 
    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->with(
            'orderItems.variant.product.productImages',
            'orderItems.variant.inventory',
            'orderItems.variant.variantAttributes.attributeValue',
            'orderItems.variant.discount'
        )->get();
        return view('products.order', compact('orders'));
    }

    // đánh giá sản phẩm đã mua
    public function review($id)
    {
        $orders = Order::where('user_id', Auth::id())->where('id', $id)->with('orderItems.variant.product')->get();
        $product = Product::where('id', $id)->with('productImages')->first();
        return view('products.review', compact('orders', 'id','product'));
    }

    public function postReview(ReviewRequest $request, $id)
    {
        $user_id = Auth::id();
        $product_id = $id;
        $rating = $request->input('rating');
        $comment = $request->input('review');
        review::insert([
            'user_id' => $user_id,
            'product_id' => $product_id,
            'rating' => $rating,
            'comment' => $comment,
        ]);
        return redirect()->back()->with('success', 'Đánh giá sản phẩm thành công');
    }

    // xóa đánh giá 
    public function deleteReview($id)
    {
        $review = review::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $review->delete();
        return redirect()->back()->with('success', 'Xóa đánh giá thành công');
    }

    // hủy đơn hàng 
    public function cancelOrder($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($order->status != 'Chờ xác nhận') {
            return redirect()->back()->with('error', 'Không thể hủy đơn hàng đã được xác nhận');
        }
        $order->update([
            'status' => 'Đã hủy',
        ]);
        // trả lại số lượng trong kho
        foreach ($order->orderItems as $oi) {
            $quantity = $oi->variant->inventory->quantity + $oi->quantity;
            inventory::where(
                'variant_id',
                $oi->variant_id
            )->update([
                'quantity' => $quantity
            ]);
        }
        return redirect()->back()->with('success', 'Hủy đơn hàng thành công');
    }
}
