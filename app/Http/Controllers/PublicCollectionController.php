<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCollection;
use App\Services\OrderAutomationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PublicCollectionController extends Controller
{
    public function __construct(private readonly OrderAutomationService $automation) {}

    public function show(string $slug)
    {
        $collection = ProductCollection::where('slug', $slug)
            ->where('status', 'active')
            ->with(['products' => fn ($q) => $q->where('status', 'active')->with(['images' => fn($q) => $q->orderBy('sort_order'), 'primaryImage'])])
            ->firstOrFail();

        $collection->increment('views');

        return view('public.collection', compact('collection'));
    }

    public function checkout(Request $request, string $slug)
    {
        $collection = ProductCollection::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $productId = $request->query('product_id');
        if (!$productId) {
            return redirect()->route('collection.show', $slug)
                ->with('error', 'Please select a product first.');
        }

        $product = Product::with('primaryImage')->findOrFail($productId);

        // Ensure product belongs to this collection
        if (!$collection->products()->where('products.id', $productId)->exists()) {
            return redirect()->route('collection.show', $slug)
                ->with('error', 'Product not found in this collection.');
        }

        return view('public.checkout', compact('collection', 'product', 'slug'));
    }

    public function placeOrder(Request $request, string $slug)
    {
        $collection = ProductCollection::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $data = $request->validate([
            'product_id'       => 'required|integer|exists:products,id',
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'required|digits:10',
            'alt_phone'        => 'nullable|digits:10',
            'address_line1'    => 'required|string|max:255',
            'address_line2'    => 'nullable|string|max:255',
            'city'             => 'required|string|max:100',
            'shipping_state'   => 'required|string|max:100',
            'shipping_pincode' => 'required|digits:6',
            'quantity'         => 'required|integer|min:1|max:100',
            'color'            => 'nullable|string|max:50',
            'size'             => 'nullable|string|max:50',
            'payment_method'   => 'required|in:cod,online',
            'special_notes'    => 'nullable|string|max:500',
        ]);

        try {
            $order = DB::transaction(function () use ($data, $collection) {
                $product  = Product::findOrFail($data['product_id']);
                $qty      = (int) $data['quantity'];
                $price    = (float) $product->price;
                $total    = $price * $qty;

                $shippingAddress = $data['address_line1'] . ($data['address_line2'] ? ', ' . $data['address_line2'] : '');

                // Find or create customer (scoped by broker user_id)
                $customer = Customer::firstOrCreate(
                    ['user_id' => $collection->user_id, 'phone' => $data['customer_phone']],
                    [
                        'name'    => $data['customer_name'],
                        'address' => $shippingAddress,
                        'city'    => $data['city'],
                        'state'   => $data['shipping_state'],
                        'pincode' => $data['shipping_pincode'],
                    ]
                );

                $order = Order::create([
                    'order_number'      => Order::generateOrderNumber(),
                    'user_id'           => $collection->user_id,
                    'customer_id'       => $customer->id,
                    'collection_id'     => $collection->id,
                    'customer_name'     => $data['customer_name'],
                    'customer_phone'    => $data['customer_phone'],
                    'subtotal'          => $total,
                    'shipping_charge'   => 0,
                    'discount'          => 0,
                    'total'             => $total,
                    'payment_method'    => $data['payment_method'],
                    'payment_status'    => 'pending',
                    'status'            => 'pending',
                    'shipping_address'  => $shippingAddress,
                    'shipping_city'     => $data['city'],
                    'shipping_state'    => $data['shipping_state'],
                    'shipping_pincode'  => $data['shipping_pincode'],
                    'notes'             => $data['special_notes'] ?? null,
                    'source'            => 'whatsapp_status',
                ]);

                $order->items()->create([
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'product_sku'  => $product->sku ?? null,
                    'unit_price'   => $price,
                    'quantity'     => $qty,
                    'total'        => $total,
                    'color'        => $data['color'] ?? null,
                    'size'         => $data['size']  ?? null,
                ]);

                return $order;
            });

            // Run full automation
            try {
                $this->automation->run($order);
            } catch (\Throwable $e) {
                Log::error('OrderAutomation failed for order ' . $order->order_number . ': ' . $e->getMessage());
            }

            $collection->increment('shares');

            return redirect()->route('order.success', $order->order_number);
        } catch (\Throwable $e) {
            Log::error('Order placement failed: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return back()->withInput()->with('error', 'Could not place your order. Please try again.');
        }
    }

    public function orderSuccess(string $orderNumber)
    {
        $order = Order::with(['items', 'events', 'collection'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('public.order-success', compact('order'));
    }
}
