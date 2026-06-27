<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Dealer;
use App\Models\DealerNotification;
use App\Models\GoogleSheetLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tracking;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Use first user or create demo user
        $user = User::first() ?? User::create([
            'name'              => 'Demo Seller',
            'email'             => 'demo@ws2order.ai',
            'password'          => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $uid = $user->id;

        $this->seedDealers($uid);
        $this->seedCustomers($uid);
        $this->seedProducts($uid);
        $this->seedOrders($uid);
    }

    private function seedDealers(int $uid): void
    {
        $dealers = [
            ['name'=>'Sharma Traders',    'phone'=>'9876543210','whatsapp_number'=>'9876543210','city'=>'Mumbai',    'state'=>'Maharashtra','gst_number'=>'27AABCU9603R1ZX','bank_name'=>'SBI','bank_ifsc'=>'SBIN0001234','bank_account_number'=>'10012345678','bank_account_name'=>'Sharma Traders'],
            ['name'=>'Patel Wholesale',   'phone'=>'9887654321','whatsapp_number'=>'9887654321','city'=>'Surat',     'state'=>'Gujarat',    'gst_number'=>'24AABCU9604R1ZY','bank_name'=>'HDFC','bank_ifsc'=>'HDFC0002345'],
            ['name'=>'Singh Enterprises', 'phone'=>'9765432109','whatsapp_number'=>'9765432109','city'=>'Delhi',     'state'=>'Delhi',      'gst_number'=>'07AABCU9605R1ZZ'],
            ['name'=>'Kumar Distributors','phone'=>'9654321098','whatsapp_number'=>'9654321098','city'=>'Hyderabad', 'state'=>'Telangana',  'gst_number'=>'36AABCU9606R1ZA'],
            ['name'=>'Reddy Suppliers',   'phone'=>'9543210987','whatsapp_number'=>'9543210987','city'=>'Bangalore', 'state'=>'Karnataka',  'gst_number'=>'29AABCU9607R1ZB'],
        ];

        foreach ($dealers as $d) {
            Dealer::firstOrCreate(['user_id'=>$uid, 'name'=>$d['name']], array_merge($d, ['user_id'=>$uid]));
        }
    }

    private function seedCustomers(int $uid): void
    {
        $customers = [
            ['name'=>'Priya Mehta',    'phone'=>'9111111101','whatsapp_number'=>'9111111101','city'=>'Mumbai',   'state'=>'Maharashtra','address'=>'12, Andheri West','pincode'=>'400053'],
            ['name'=>'Rahul Sharma',   'phone'=>'9111111102','whatsapp_number'=>'9111111102','city'=>'Pune',     'state'=>'Maharashtra','address'=>'45, Koregaon Park','pincode'=>'411001'],
            ['name'=>'Sneha Patel',    'phone'=>'9111111103','whatsapp_number'=>'9111111103','city'=>'Ahmedabad','state'=>'Gujarat',    'address'=>'78, Navrangpura','pincode'=>'380009'],
            ['name'=>'Amit Singh',     'phone'=>'9111111104','whatsapp_number'=>'9111111104','city'=>'Delhi',    'state'=>'Delhi',      'address'=>'23, Lajpat Nagar','pincode'=>'110024'],
            ['name'=>'Kavya Nair',     'phone'=>'9111111105','whatsapp_number'=>'9111111105','city'=>'Chennai',  'state'=>'Tamil Nadu', 'address'=>'5, Anna Nagar','pincode'=>'600040'],
            ['name'=>'Deepak Verma',   'phone'=>'9111111106','whatsapp_number'=>'9111111106','city'=>'Kolkata',  'state'=>'West Bengal','address'=>'34, Park Street','pincode'=>'700016'],
            ['name'=>'Anita Joshi',    'phone'=>'9111111107','whatsapp_number'=>'9111111107','city'=>'Jaipur',   'state'=>'Rajasthan',  'address'=>'56, MI Road','pincode'=>'302001'],
            ['name'=>'Vijay Kumar',    'phone'=>'9111111108','whatsapp_number'=>'9111111108','city'=>'Hyderabad','state'=>'Telangana',  'address'=>'89, Banjara Hills','pincode'=>'500034'],
            ['name'=>'Meera Reddy',    'phone'=>'9111111109','whatsapp_number'=>'9111111109','city'=>'Bangalore','state'=>'Karnataka',  'address'=>'12, Indiranagar','pincode'=>'560038'],
            ['name'=>'Ravi Kapoor',    'phone'=>'9111111110','whatsapp_number'=>'9111111110','city'=>'Lucknow',  'state'=>'Uttar Pradesh','address'=>'34, Hazratganj','pincode'=>'226001'],
        ];

        foreach ($customers as $c) {
            Customer::firstOrCreate(['phone'=>$c['phone']], array_merge($c, ['user_id'=>$uid]));
        }
    }

    private function seedProducts(int $uid): void
    {
        $products = [
            ['name'=>'Banarasi Silk Saree','category'=>'Sarees','price'=>3499,'cost_price'=>1800,'stock'=>25,'color'=>'Red','material'=>'Silk','description'=>'Pure Banarasi silk saree with gold zari work. Perfect for weddings and festive occasions.'],
            ['name'=>'Cotton Kurti Set',   'category'=>'Kurtis & Salwar Suits','price'=>899,'cost_price'=>400,'stock'=>50,'color'=>'Blue','material'=>'Cotton','description'=>'Comfortable daily wear cotton kurti with palazzo pants.'],
            ['name'=>'Kundan Necklace Set','category'=>'Jewellery','price'=>1299,'cost_price'=>500,'stock'=>15,'color'=>'Gold','description'=>'Traditional kundan necklace with earrings and maang tikka.'],
            ['name'=>'Lehenga Choli',      'category'=>'Lehengas & Ethnic Wear','price'=>5999,'cost_price'=>2800,'stock'=>8,'color'=>'Pink','material'=>'Georgette','description'=>'Designer lehenga choli with heavy embroidery work.'],
            ['name'=>'Oxidised Earrings',  'category'=>'Jewellery','price'=>299,'cost_price'=>100,'stock'=>100,'color'=>'Silver','description'=>'Trendy oxidised silver earrings in jhumka style.'],
            ['name'=>'Chanderi Dupatta',   'category'=>'Sarees','price'=>699,'cost_price'=>300,'stock'=>30,'color'=>'Yellow','material'=>'Chanderi','description'=>'Light and airy chanderi dupatta with hand block print.'],
            ['name'=>'Anarkali Suit',      'category'=>'Kurtis & Salwar Suits','price'=>1899,'cost_price'=>850,'stock'=>20,'color'=>'Green','material'=>'Georgette','description'=>'Floor-length anarkali suit with churidar and dupatta.'],
            ['name'=>'Meenakari Bangles',  'category'=>'Bangles & Accessories','price'=>499,'cost_price'=>180,'stock'=>60,'color'=>'Multi','description'=>'Traditional Rajasthani meenakari bangles, set of 8.'],
            ['name'=>'Phulkari Dupatta',   'category'=>'Sarees','price'=>1199,'cost_price'=>550,'stock'=>18,'color'=>'Orange','material'=>'Cotton','description'=>'Hand-embroidered Punjabi phulkari dupatta with vibrant thread work.'],
            ['name'=>'Kolhapuri Chappals', 'category'=>'Footwear','price'=>599,'cost_price'=>220,'stock'=>35,'size'=>'6-9','color'=>'Brown','material'=>'Leather','description'=>'Authentic Kolhapuri leather chappals, handcrafted.'],
            ['name'=>'Madhubani Wall Art', 'category'=>'Home Decor','price'=>899,'cost_price'=>300,'stock'=>12,'description'=>'Original Madhubani painting on canvas, framed.'],
            ['name'=>'Kashmiri Pashmina',  'category'=>'Sarees','price'=>4999,'cost_price'=>2200,'stock'=>5,'color'=>'Ivory','material'=>'Pashmina','description'=>'Authentic Kashmiri pashmina shawl with intricate embroidery.'],
            ['name'=>'Mirror Work Clutch', 'category'=>'Bags & Purses','price'=>749,'cost_price'=>280,'stock'=>22,'color'=>'Multi','description'=>'Handmade mirror work clutch bag, perfect for festive occasions.'],
            ['name'=>'Block Print Bedsheet','category'=>'Home Decor','price'=>1299,'cost_price'=>500,'stock'=>16,'color'=>'Blue','material'=>'Cotton','description'=>'Rajasthani hand block print cotton double bedsheet set.'],
            ['name'=>'Silver Payal',       'category'=>'Jewellery','price'=>1899,'cost_price'=>800,'stock'=>10,'color'=>'Silver','material'=>'Silver','description'=>'925 sterling silver anklets with ghungroo bells.'],
            ['name'=>'Organic Face Pack',  'category'=>'Skincare & Beauty','price'=>349,'cost_price'=>120,'stock'=>45,'description'=>'Herbal face pack with turmeric and sandalwood, 100g.'],
            ['name'=>'Tulsi Mala',         'category'=>'Jewellery','price'=>199,'cost_price'=>60,'stock'=>80,'description'=>'Genuine tulsi wood prayer beads with silver clasp.'],
            ['name'=>'Embroidered Potli',  'category'=>'Bags & Purses','price'=>499,'cost_price'=>180,'stock'=>28,'color'=>'Red','description'=>'Traditional embroidered potli bag for weddings and functions.'],
            ['name'=>'Chikankari Kurti',   'category'=>'Kurtis & Salwar Suits','price'=>1199,'cost_price'=>480,'stock'=>3,'color'=>'White','material'=>'Cotton','description'=>'Lucknowi chikankari hand-embroidered white cotton kurti.'],
            ['name'=>'Handloom Saree',     'category'=>'Sarees','price'=>2199,'cost_price'=>950,'stock'=>14,'color'=>'Green','material'=>'Cotton','description'=>'Handwoven Bengal cotton saree with traditional woven border.'],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(
                ['user_id'=>$uid, 'name'=>$p['name']],
                array_merge($p, [
                    'user_id'     => $uid,
                    'status'      => 'active',
                    'slug'        => \Illuminate\Support\Str::slug($p['name']),
                    'public_token'=> \Illuminate\Support\Str::random(12),
                ])
            );
        }
    }

    private function seedOrders(int $uid): void
    {
        $customers = Customer::where('user_id', $uid)->get();
        $products  = Product::where('user_id', $uid)->get();
        $dealers   = Dealer::where('user_id', $uid)->get();

        if ($customers->isEmpty() || $products->isEmpty()) return;

        $statuses     = ['pending','confirmed','processing','packed','shipped','out_for_delivery','delivered','delivered','delivered','cancelled'];
        $payMethods   = ['cod','upi','upi','bank_transfer'];
        $payStatuses  = ['pending','paid','paid','paid','pending'];
        $couriers     = ['DTDC','Blue Dart','Delhivery','Ekart','Xpressbees'];

        $existingCount = Order::where('user_id', $uid)->count();
        if ($existingCount >= 30) return;

        for ($i = 0; $i < 50; $i++) {
            $customer   = $customers->random();
            $dealer     = $dealers->isNotEmpty() && rand(0,1) ? $dealers->random() : null;
            $status     = $statuses[array_rand($statuses)];
            $payMethod  = $payMethods[array_rand($payMethods)];
            $payStatus  = $payMethod === 'cod' ? ($status === 'delivered' ? 'paid' : 'pending') : 'paid';
            $orderDate  = Carbon::now()->subDays(rand(0, 45))->subHours(rand(0,23));

            $orderNum = 'WS-' . $orderDate->format('Ymd') . '-' . str_pad($existingCount + $i + 1, 4, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number'      => $orderNum,
                'user_id'           => $uid,
                'customer_id'       => $customer->id,
                'dealer_id'         => $dealer?->id,
                'subtotal'          => 0,
                'shipping_charge'   => rand(0,1) ? 0 : 49,
                'discount'          => 0,
                'total'             => 0,
                'payment_method'    => $payMethod,
                'payment_status'    => $payStatus,
                'status'            => $status,
                'source'            => 'whatsapp',
                'shipping_address'  => $customer->address,
                'shipping_city'     => $customer->city,
                'shipping_state'    => $customer->state,
                'shipping_pincode'  => $customer->pincode,
                'confirmed_at'      => in_array($status, ['confirmed','processing','packed','shipped','out_for_delivery','delivered']) ? $orderDate->copy()->addMinutes(rand(30,120)) : null,
                'shipped_at'        => in_array($status, ['shipped','out_for_delivery','delivered']) ? $orderDate->copy()->addDays(1) : null,
                'delivered_at'      => $status === 'delivered' ? $orderDate->copy()->addDays(rand(3,7)) : null,
                'created_at'        => $orderDate,
                'updated_at'        => $orderDate,
            ]);

            // Add 1-3 items
            $subtotal = 0;
            $itemCount = rand(1, 3);
            $pickedProducts = $products->random(min($itemCount, $products->count()));

            foreach ($pickedProducts as $product) {
                $qty   = rand(1, 3);
                $price = $product->price;
                $total = $price * $qty;
                $subtotal += $total;

                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $product->id,
                    'product_name'=> $product->name,
                    'product_sku' => $product->sku,
                    'unit_price'  => $price,
                    'quantity'    => $qty,
                    'total'       => $total,
                    'color'       => $product->color,
                    'size'        => $product->size,
                    'created_at'  => $orderDate,
                    'updated_at'  => $orderDate,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'total'    => $subtotal + $order->shipping_charge,
            ]);

            // Create tracking for non-pending orders
            if (! in_array($status, ['pending','cancelled'])) {
                $trackingStatus = match($status) {
                    'confirmed','processing','packed' => 'picked_up',
                    'shipped'          => 'in_transit',
                    'out_for_delivery' => 'out_for_delivery',
                    'delivered'        => 'delivered',
                    default            => 'pending',
                };

                Tracking::create([
                    'order_id'          => $order->id,
                    'awb_code'          => 'TRK' . date('Y') . str_pad($order->id, 6, '0', STR_PAD_LEFT),
                    'courier_name'      => $couriers[array_rand($couriers)],
                    'status'            => $trackingStatus,
                    'status_description'=> 'Order ' . ucwords(str_replace('_',' ',$status)),
                    'current_location'  => 'Mumbai Hub',
                    'estimated_delivery'=> $orderDate->copy()->addDays(rand(3,7)),
                    'tracking_history'  => $this->buildMockHistory($orderDate, $status),
                    'created_at'        => $orderDate->copy()->addHours(2),
                    'updated_at'        => $orderDate->copy()->addHours(2),
                ]);
            }

            // Dealer notification
            if ($dealer && in_array($status, ['confirmed','packed','shipped','delivered'])) {
                DealerNotification::create([
                    'order_id'    => $order->id,
                    'dealer_id'   => $dealer->id,
                    'user_id'     => $uid,
                    'channel'     => 'whatsapp',
                    'message'     => "New Order #{$order->order_number} assigned to you.",
                    'status'      => 'sent',
                    'sent_at'     => $orderDate->copy()->addMinutes(5),
                    'whatsapp_message_id' => 'SIM-' . substr(md5($order->order_number), 0, 8),
                    'created_at'  => $orderDate->copy()->addMinutes(5),
                    'updated_at'  => $orderDate->copy()->addMinutes(5),
                ]);
            }

            // Google Sheet log
            GoogleSheetLog::create([
                'user_id'    => $uid,
                'sheet_name' => 'Orders',
                'row_id'     => $order->order_number,
                'action'     => 'append',
                'data'       => ['order_number' => $order->order_number, 'total' => $subtotal],
                'status'     => 'success',
                'synced_at'  => $orderDate->copy()->addMinutes(1),
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);
        }
    }

    private function buildMockHistory(Carbon $orderDate, string $status): array
    {
        $stages = ['pending'=>0,'confirmed'=>1,'packed'=>2,'shipped'=>3,'out_for_delivery'=>4,'delivered'=>5];
        $currentLevel = $stages[$status] ?? 0;

        $history = [];

        if ($currentLevel >= 0) $history[] = ['status'=>'pending','label'=>'Order Placed','description'=>'Order received','location'=>'Online','timestamp'=>$orderDate->toIso8601String()];
        if ($currentLevel >= 1) $history[] = ['status'=>'picked_up','label'=>'Order Confirmed','description'=>'Seller confirmed','location'=>'Warehouse','timestamp'=>$orderDate->copy()->addHours(1)->toIso8601String()];
        if ($currentLevel >= 2) $history[] = ['status'=>'picked_up','label'=>'Packed','description'=>'Packed and ready','location'=>'Warehouse','timestamp'=>$orderDate->copy()->addHours(4)->toIso8601String()];
        if ($currentLevel >= 3) $history[] = ['status'=>'in_transit','label'=>'In Transit','description'=>'On the way','location'=>'Mumbai Hub','timestamp'=>$orderDate->copy()->addDays(1)->toIso8601String()];
        if ($currentLevel >= 4) $history[] = ['status'=>'out_for_delivery','label'=>'Out for Delivery','description'=>'Delivery agent on the way','location'=>$status.' Hub','timestamp'=>$orderDate->copy()->addDays(3)->toIso8601String()];
        if ($currentLevel >= 5) $history[] = ['status'=>'delivered','label'=>'Delivered','description'=>'Successfully delivered','location'=>'Doorstep','timestamp'=>$orderDate->copy()->addDays(4)->toIso8601String()];

        return array_reverse($history);
    }
}
