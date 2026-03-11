<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Requests\InsertProduct;
use Illuminate\Support\Facades\DB;
use App\Models\Price;
use App\Models\Category;
use App\Models\Brand;
use App\Http\Requests\UpdateProduct;
use App\Http\Requests\PostUdProduct;
use App\Models\Attribute;
use App\Models\Inventory;
// use Illuminate\Container\Attributes\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\VariantImage;
use App\Models\VariantAttribute;
use App\Http\Requests\InsertCateRequest;
use App\Models\Order;
use App\Http\Requests\AdminInsertUserRequest;
use App\Http\Requests\ChangeRoleRequest;
use function Symfony\Component\String\u;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function countVariants() {}
    public function manageProducts()
    {
        $now = Carbon::now();
        $products = Product::with([
            'category',
            'productImages',
            'productVariants.price',
            'productVariants.discount' => function ($q) use ($now) {
                $q->where('start_date', '<=', $now)
                    ->where(function ($q) use ($now) {
                        $q->where('end_date', '>=', $now)
                            ->orWhereNull('end_date');
                    });
            },

            'productVariants.inventory',
            'productVariants.variantAttributes.attributeValue.Attribute',
            'productVariants.variantImages'
        ])->get();
        return view('admin.manage_product', compact('products'));
    }

    public function insertProducts()
    {
        $category = Category::all();
        $brand = Brand::all();
        $attribute = Attribute::with(
            [
                'attributeValues'
            ]
        )->get();
        return view('admin.form-insert-products', compact('category', 'brand', 'attribute'));
    }

    public function PostInsertProducts(InsertProduct $request)
    {
        DB::enableQueryLog();

        try {
            // upload ảnh
            $fileName = null;
            if ($request->hasFile('main_image')) {
                $fileName = time() . '-' . $request->file('main_image')->getClientOriginalName();
                $request->file(key: 'main_image')->storeAs('images/products', $fileName, 'public');
            }

            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'brand_id' => $request->brand,
                'category_id' => $request->category,
            ]);

            if ($fileName) {
                $product->productImages()->create([
                    'image_url' => $fileName,
                ]);
            }

            if (!$request->boolean('has_variant')) {

                $variant = $product->productVariants()->create([
                    'sku' => 'SKU-' . strtoupper(Str::random(8)),
                    'status' => 'active',
                ]);

                DB::table('prices')->insert([
                    'variant_id' => $variant->id,
                    'price' => $request->price ?? 0,
                    'cost_price' => $request->costprice,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('inventory')->insert([
                    'variant_id' => $variant->id,
                    'quantity' => $request->stock ?? 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                // thêm thuộc tính
                $attributeValue = DB::table('attribute_values')
                    ->where('value', $request->input('attributes'))->first();
                DB::table('variant_attributes')->insert([
                    'variant_id' => $variant->id,
                    'attribute_value_id' => $attributeValue->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                // giảm giá
                if (!isset($request->discount)) {
                    DB::table('discounts')->insert(
                        [
                            'variant_id' => $variant->id,
                            'discount_percent' => 0,
                            'start_date' => now(),
                            'end_date' => null,
                        ]
                    );
                } else {
                    DB::table('discounts')->insert(
                        [
                            'variant_id' => $variant->id,
                            'discount_percent' => $request->discount,
                            'start_date' => now(),
                            'end_date' => null,
                        ]
                    );
                }
                // thêm ảnh biến thể
                if ($request->hasFile('main_image')) {
                    $fileName = time() . '-' . $request->file('main_image')->getClientOriginalName();
                    $request->file('main_image')->storeAs('images/variants', $fileName, 'public');
                    DB::table('variant_images')->insert(
                        [
                            'variant_id' => $variant->id,
                            'image_url' => $fileName,
                        ]
                    );
                }
            } else {
                // XỬ LÝ KHI CÓ BIẾN THỂ (nếu có)
                foreach ($request->variants as $var) {
                    $variant = $product->productVariants()->create([
                        'sku' => 'SKU-' . strtoupper(Str::random(8)),
                        'status' => 'active',
                    ]);

                    DB::table('prices')->insert([
                        'variant_id' => $variant->id,
                        'price' => $var['price'] ?? 0,
                        'cost_price' => $var['cost_price'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::table('inventory')->insert([
                        'variant_id' => $variant->id,
                        'quantity' => $var['stock'] ?? 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    // them anh bien the
                    if (isset($var['image'])) {
                        $variantFileName = time() . '-' . $var['image']->getClientOriginalName();
                        $var['image']->storeAs('images/variants', $variantFileName, 'public');
                        DB::table('variant_images')->insert(
                            values: [
                                'variant_id' => $variant->id,
                                'image_url' =>  $variantFileName
                            ]
                        );
                    }
                    // them giam gia cho tung bien the
                    DB::table('discounts')->insert([
                        'variant_id'       => $variant->id,
                        'discount_percent' => $var['discount'] ?? 0,
                        'start_date'       => now(),
                        'end_date'         => null,
                    ]);

                    // them thuoc tinh
                    foreach ($var['attributes'] as $attrValue) {
                        foreach ($attrValue as $value) {
                            DB::table('variant_attributes')->insert(
                                [
                                    'variant_id' => $variant->id,
                                    'attribute_value_id' => $value
                                ]
                            );
                        }
                    }
                }
            }

            return redirect()->route('admin.manage_products')->with('success', 'OK');
        } catch (\Exception $e) {
            dd(DB::getQueryLog(), $e->getMessage());
        }
    }

    // sửa sản phẩm
    public function updateProduct($id)
    {
        $product = Product::where('id', $id)->with(
            [
                'productVariants',
                'productImages',
                'brand',
                'productVariants.price',
                'productVariants.inventory',
                'productVariants.variantImages',
                'productVariants.discount',
                'productVariants.variantAttributes.attributeValue.Attribute',
            ]
        )->first();
        $attribute = Attribute::with([
            'attributeValues'
        ])->get();

        $brand = Brand::get();
        $category = Category::get();
        return view('admin.updateProduct', compact('product', 'brand', 'category', 'attribute'));
    }

    public function postUpdateProduct(PostUdProduct $request, $id)
    {
        $product  = Product::findOrFail($id);
        // cập nhật sản phẩm
        $product->update(
            [
                'name' => $request->name,
                'description' => $request->description,
                'category_id' => $request->category,
                'brand_id' => $request->brand,
            ]
        );
        if ($request->hasFile('img_main')) {
            // xóa ảnh 
            foreach ($product->productImages as $p) {

                Storage::disk(name: 'public')->delete('images/products/' . $p->image_url);
                $p->delete();
            }
            // lấy tên ảnh
            $fileName = time() . '-' . $request->file('img_main')->getClientOriginalName();
            $request->file('img_main')->storeAs('images/products', $fileName, 'public');
            // thêm ảnh vào database
            DB::table('product_images')->insert(
                [
                    'product_id' => $product->id,
                    'image_url' => $fileName,
                    'created_at' => now(),
                    'updated_at' => now(),

                ]
            );
        }
        // cập nhật biến thể
        foreach ($request->variants as $varId => $data) {
            // số lượng
            $variant = ProductVariant::findOrFail($varId);
            DB::table('inventory')
                ->where('variant_id', $variant->id)
                ->update([
                    'quantity' => $data['quantity'],
                    'updated_at' => now(),
                ]);

            // giá cả
            DB::table('prices')
                ->where('variant_id', $variant->id)
                ->update([
                    'price' => $data['price'],
                    'cost_price' => $data['cost_price'],
                    'updated_at' => now(),
                ]);

            // giảm giá
            DB::table('discounts')
                ->where('variant_id', $variant->id)
                ->update([
                    'discount_percent' => $data['discount'],
                    'start_date' => now(),
                    'end_date' => null,
                    'updated_at' => now(),
                ]);

            // hình ảnh 
            if ($request->hasFile("variants.$variant->id.imgVar")) {

                // lấy ảnh cũ
                $oldImage = VariantImage::where('variant_id', $variant->id)->first();

                if ($oldImage && Storage::disk('public')->exists('images/variants/' . $oldImage->image_url)) {
                    Storage::disk('public')->delete('images/variants/' . $oldImage->image_url);
                }

                // lưu ảnh mới
                $file = $request->file("variants.$variant->id.imgVar");
                $fileName = time() . '-' . $file->getClientOriginalName();
                $file->storeAs('images/variants', $fileName, 'public');

                // cập nhật DB
                VariantImage::updateOrCreate(
                    ['variant_id' => $variant->id],
                    ['image_url' => $fileName]
                );
            }
            // cập nhật thuộc tính 
            // xóa thuộc tính cũ
            $defaultAttributeId = 3; // ví dụ: attribute_value_id mặc định

            $atts = array_filter(array: $data['att'] ?? []);

            $variant->variantAttributes()->delete();

            if (empty($atts)) {
                // không chọn gì → gán mặc định
                DB::table('variant_attributes')->insert([
                    'variant_id' => $variant->id,
                    'attribute_value_id' => $defaultAttributeId
                ]);
            } else {
                foreach ($atts as $a) {
                    DB::table('variant_attributes')->insert([
                        'variant_id' => $variant->id,
                        'attribute_value_id' => $a
                    ]);
                }
            }
        }

        return redirect()->route('admin.manage_products')->with('success', 'OK');
    }

    // xóa một biến thể 
    public function deleteVariant($id)
    {
        $selled = OrderItem::where('variant_id', $id)->count();

        if ($selled > 0) {
            return back()->with('error', 'Biến thể đã được bán, không thể xóa');
        }

        $variant = ProductVariant::with('product')->findOrFail($id);


        $countVariant = ProductVariant::where('product_id', $variant->product->id)->count();

        // 4. Nếu chỉ còn 1 biến thể → không cho xóa
        if ($countVariant < 2) {
            return back()->with('error', 'Biến thể là duy nhất, không thể xóa');
        }
        // xóa số lượng 
        if ($variant->inventory) {
            Inventory::where('variant_id', $id)->delete();
        }
        // xóa ảnh
        if ($variant->variantImages) {
            foreach ($variant->variantImages as $img) {
                Storage::disk(name: 'public')->delete('images/variants/' . $img->image_url);
                $img->delete();
            }
        }
        // xóa khỏi cart
        $variant->cartItems()->delete();
        // xóa giá
        $variant->price()->delete();
        // xóa khuyến mãi
        $variant->discount()->delete();
        // xóa liên kết thuộc tính
        $variant->variantAttributes()->delete();
        //xóa biến thể
        $variant->delete();

        return redirect()->back();
    }

    // xóa một sản phẩm 
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        foreach ($product->productVariants as $p) { // xóa số lượng
            $orders = OrderItem::where('variant_id', $p->id)->count();
            if ($orders > 0) {
                return back()->with('error', 'Sản phẩm đã được bán, không thể xóa');
            }
            $p->inventory()->delete();
            // xóa giá
            $p->price()->delete();
            // xóa giảm giá
            $p->discount()->delete();
            // xóa liên kết thuộc tính 
            $p->variantAttributes()->delete();
            // xóa ảnh biến thể 
            foreach ($p->variantImages as $img) {
                $fileName =  $img->image_url;
                Storage::disk('public')->delete('images/variants/' . $fileName);
            }
            $p->variantImages()->delete();
            //xóa khỏi cart
            $p->cartItems()->delete();
            // xóa khỏi oreder
            $p->orderItems()->delete();
            // xóa biến thể 
            $p->delete();
        }
        foreach ($product->productImages as $img) {
            $fileNameMain = $img->image_url;
            Storage::disk('public')->delete('images/products/' . $fileNameMain);
            $img->delete();
        }
        $product->delete();
        return redirect()->back();
    }

    // lay danh sach san pham 
    public function getProductsByCategory()
    {
        $category = Category::all();
        return view('admin.manageCategory', compact('category'));
    }

    // thêm danh mục mới 
    public function addCategory(InsertCateRequest $request)
    {
        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.manage_category')->with('success', 'Thêm danh mục thành công');
    }
    // xóa danh mục
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        $products = $category->products()->count();
        if ($products > 0) {
            return back()->with('error', 'Danh mục đã có sản phẩm, không thể xóa');
        }
        $category->delete();
        return redirect()->back()->with('success', 'Xóa danh mục thành công');
    }
    // hiển thị form thêm danh mục
    public function insertCategory()
    {
        return view('admin.formInsertCate');
    }
    // hiển thị form cập nhật danh mục
    public function updateCategory($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.form-ud-cate', compact('category'));
    }
    // cap nhật danh mục
    public function postUpdateCategory(InsertCateRequest $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.manage_category')->with('success', 'Cập nhật danh mục thành công');
    }
    // xoa danh muc
    public function deleteCate($id)
    {
        $category = Category::findOrFail($id);
        $products = $category->products()->count();
        if ($products > 0) {
            return back()->with('error', 'Danh mục đã có sản phẩm, không thể xóa');
        }
        $category->delete();
        return redirect()->route('admin.manage_category')->with('success', 'Xóa danh mục thành công');
    }
    // quản lí đơn hàng 
    public function manageOrders()
    {
        $orders = Order::with('orderItems.variant.product', 'user.addresses', 'user.userProfile')->get();
        return view('admin.manage_orders', compact('orders'));
    }
    // xác nhận đơn hàng
    public function confirmOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status' => 'Đang giao hàng',
        ]);
        return redirect()->back()->with('success', 'Xác nhận đơn hàng thành công');
    }
    // từ chối đơn hàng
    public function rejectOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->update([
            'status' => 'Đã hủy',
        ]);
        return redirect()->back()->with('success', 'Đã hủy đơn hàng thành công');
    }

    // hiển thị chi tiết 1 đơn hàng
    public function orderDetails($id)
    {
        $order = Order::with('orderItems.variant.product', 'user.addresses'
        , 'user.userProfile','orderItems.variant.variantAttributes.attributeValue',
        'orderItems.variant.inventory','orderItems.variant.variantImages')->findOrFail($id);
        return view('admin.orderItems', compact('order'));
    }   

    public function showUser()
    {
        $users = User::with('userProfile')->get();
        return view('admin.manage-users', compact('users'));
    }

    public function insertUser(AdminInsertUserRequest $request)
    {
        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('user_profiles')->insert([
            'user_id' => DB::getPdo()->lastInsertId(),
            'phone' => $request->phone,
        ]);
        return redirect()->route('admin.manage_users')->with('success', 'Thêm người dùng thành công');
    }

    public function changeUserRole(ChangeRoleRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'role' => $request->role,
        ]);
        return redirect()->route('admin.manage_users')->with('success', 'Cập nhật vai trò thành công');
    }

    // khóa tài khoản 
    public function lockUser($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'status' => 0,
        ]);
        return redirect()->route('admin.manage_users')->with('success', 'Khóa tài khoản thành công');
    }
    // mở khóa tài khoản
    public function unlockUser($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'status' => 1,
        ]);
        return redirect()->route('admin.manage_users')->with('success', 'Mở khóa tài khoản thành công');
    }
    // xóa tài khoản người dùng
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $orders = $user->orders()->count();
        if ($orders > 0) {
            return back()->with('error', 'Tài khoản đã có đơn hàng, không thể xóa');
        }
        $carts = $user->cart()->count();
        if ($carts > 0) {
            return back()->with('error', 'Tài khoản đã có sản phẩm trong giỏ hàng, không thể xóa');
        }
        foreach ($user->addresses as $address) {
            $address->delete();
        }
        $user->userProfile()->delete();
        $user->delete();
        return redirect()->route('admin.manage_users')->with('success', 'Xóa tài khoản thành công');
    }
}
