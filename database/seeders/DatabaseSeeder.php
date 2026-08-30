<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create demo user (cenius)
        User::firstOrCreate(
            ['email' => 'cenius@cenius.ai'],
            [
                'name' => 'Cenius',
                'password' => bcrypt('cenius'),
                'is_admin' => true,
                'email_verified_at' => now(),
                'address' => '123 Demo Street',
                'city' => 'San Francisco',
                'state' => 'CA',
                'zip' => '94102',
                'country' => 'US',
                'phone' => '555-0100',
            ]
        );

        // Create a regular customer
        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Jane Customer',
                'password' => bcrypt('password'),
                'is_admin' => false,
                'email_verified_at' => now(),
                'address' => '456 Main St',
                'city' => 'Austin',
                'state' => 'TX',
                'zip' => '73301',
                'country' => 'US',
                'phone' => '555-0200',
            ]
        );

        // Categories
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Cutting-edge gadgets, audio gear, and tech accessories for the modern lifestyle.',
                'image' => '/images/categories/electronics.svg',
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Contemporary apparel crafted from premium materials for everyday wear.',
                'image' => '/images/categories/clothing.svg',
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'description' => 'Everything you need to make your living space beautiful and functional.',
                'image' => '/images/categories/home.svg',
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'description' => 'Curated selection of fiction, non-fiction, and technical books.',
                'image' => '/images/categories/books.svg',
            ],
            [
                'name' => 'Sports & Outdoors',
                'slug' => 'sports-outdoors',
                'description' => 'Gear and equipment for every adventure, from trails to courts.',
                'image' => '/images/categories/sports.svg',
            ],
            [
                'name' => 'Food & Beverages',
                'slug' => 'food-beverages',
                'description' => 'Artisanal foods, specialty coffee, teas, and gourmet treats.',
                'image' => '/images/categories/food.svg',
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Products
        $products = $this->productData();

        foreach ($products as $data) {
            $category = Category::where('slug', $data['category_slug'])->first();
            if (!$category) continue;

            Product::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'slug' => $data['slug'],
                    'description' => $data['description'],
                    'price' => $data['price'], // already in cents
                    'stock' => $data['stock'],
                    'image' => $data['image'] ?? null,
                    'category_id' => $category->id,
                    'is_featured' => $data['is_featured'] ?? false,
                    'is_active' => true,
                ]
            );
        }

        // Create a sample order for the demo user
        $this->seedSampleOrder();
    }

    protected function productData(): array
    {
        return [
            // Electronics
            [
                'name' => 'Wireless Noise-Cancelling Headphones',
                'slug' => 'wireless-noise-cancelling-headphones',
                'description' => 'Premium over-ear headphones with active noise cancellation, 30-hour battery life, and ultra-comfortable memory foam cushions. Features Bluetooth 5.3 with multipoint connection and hi-res audio support.',
                'price' => 24999,
                'stock' => 45,
                'category_slug' => 'electronics',
                'image' => '/images/products/headphones.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Mechanical Keyboard RGB',
                'slug' => 'mechanical-keyboard-rgb',
                'description' => 'Full-size mechanical keyboard with Cherry MX Blue switches, per-key RGB backlighting, aircraft-grade aluminum frame, and detachable USB-C cable. N-key rollover for competitive gaming.',
                'price' => 14999,
                'stock' => 32,
                'category_slug' => 'electronics',
                'image' => '/images/products/keyboard.svg',
                'is_featured' => false,
            ],
            [
                'name' => '27-inch 4K Monitor',
                'slug' => '27-inch-4k-monitor',
                'description' => 'IPS panel with 3840x2160 resolution, 144Hz refresh rate, 1ms response time, HDR600 certification, and factory color calibration (Delta E < 2). USB-C with 90W power delivery.',
                'price' => 54999,
                'stock' => 15,
                'category_slug' => 'electronics',
                'image' => '/images/products/monitor.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'USB-C Hub 7-in-1',
                'slug' => 'usb-c-hub-7-in-1',
                'description' => 'Compact 7-in-1 adapter with HDMI 4K@60Hz, 3x USB-A 3.2, SD/microSD reader, and 100W PD passthrough. Works with MacBook, iPad Pro, and USB-C laptops.',
                'price' => 4999,
                'stock' => 120,
                'category_slug' => 'electronics',
                'image' => '/images/products/hub.svg',
                'is_featured' => false,
            ],

            // Clothing
            [
                'name' => 'Classic Fit Oxford Shirt',
                'slug' => 'classic-fit-oxford-shirt',
                'description' => '100% organic cotton oxford cloth with a button-down collar, chest pocket, and back box pleat. Pre-washed for a lived-in feel. Available in white, blue, and pink.',
                'price' => 7999,
                'stock' => 200,
                'category_slug' => 'clothing',
                'image' => '/images/products/shirt.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Slim Fit Chino Pants',
                'slug' => 'slim-fit-chino-pants',
                'description' => 'Stretch cotton chinos with a tailored slim fit, mid-rise, and tapered leg. Features a hidden flex waistband for all-day comfort. Machine washable.',
                'price' => 6999,
                'stock' => 150,
                'category_slug' => 'clothing',
                'image' => '/images/products/chinos.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Merino Wool Crew Sweater',
                'slug' => 'merino-wool-crew-sweater',
                'description' => 'Fine-gauge merino wool sweater with ribbed cuffs and hem. Temperature regulating, odor resistant, and incredibly soft against the skin. Ethically sourced.',
                'price' => 11999,
                'stock' => 85,
                'category_slug' => 'clothing',
                'image' => '/images/products/sweater.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Canvas Sneakers',
                'slug' => 'canvas-sneakers',
                'description' => 'Vulcanized rubber sole with organic cotton canvas upper. Removable cushioned insole, metal eyelets, and reinforced toe cap. Timeless low-top silhouette.',
                'price' => 5999,
                'stock' => 300,
                'category_slug' => 'clothing',
                'image' => '/images/products/sneakers.svg',
                'is_featured' => true,
            ],

            // Home & Garden
            [
                'name' => 'Ceramic Planter Set',
                'slug' => 'ceramic-planter-set',
                'description' => 'Set of 3 hand-glazed ceramic planters in matte white, terracotta, and sage. Each has a drainage hole and matching saucer. Perfect for succulents and small houseplants.',
                'price' => 4499,
                'stock' => 60,
                'category_slug' => 'home-garden',
                'image' => '/images/products/planter.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Linen Throw Blanket',
                'slug' => 'linen-throw-blanket',
                'description' => 'Stonewashed European linen throw with hand-knotted fringe. 140x200cm. Gets softer with every wash. Naturally temperature regulating for year-round comfort.',
                'price' => 8999,
                'stock' => 40,
                'category_slug' => 'home-garden',
                'image' => '/images/products/blanket.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Scented Soy Candle Trio',
                'slug' => 'scented-soy-candle-trio',
                'description' => 'Three 8oz candles: Cedar + Vanilla, Sea Salt + Sage, and Bergamot + Amber. 100% soy wax, cotton wicks, 50-hour burn time each. Poured in amber glass jars.',
                'price' => 3499,
                'stock' => 90,
                'category_slug' => 'home-garden',
                'image' => '/images/products/candles.svg',
                'is_featured' => false,
            ],

            // Books
            [
                'name' => 'The Pragmatic Programmer',
                'slug' => 'the-pragmatic-programmer',
                'description' => '20th Anniversary Edition. The classic guide to software craftsmanship — updated with modern languages, methodologies, and new sections on concurrency, security, and team dynamics.',
                'price' => 4999,
                'stock' => 75,
                'category_slug' => 'books',
                'image' => '/images/products/pragmatic.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Designing Data-Intensive Applications',
                'slug' => 'designing-data-intensive-applications',
                'description' => 'The definitive guide to distributed systems: consistency, scalability, fault-tolerance, and the trade-offs behind databases, stream processors, and batch processors.',
                'price' => 4499,
                'stock' => 50,
                'category_slug' => 'books',
                'image' => '/images/products/ddia.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Atomic Habits',
                'slug' => 'atomic-habits',
                'description' => 'An easy and proven way to build good habits and break bad ones. Learn the four laws of behavior change and the science of tiny improvements that lead to remarkable results.',
                'price' => 1699,
                'stock' => 200,
                'category_slug' => 'books',
                'image' => '/images/products/atomic.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Deep Work',
                'slug' => 'deep-work',
                'description' => 'Rules for focused success in a distracted world. Cal Newport makes the case for cultivating intense focus and offers a training regimen for transforming your mind and habits.',
                'price' => 1599,
                'stock' => 180,
                'category_slug' => 'books',
                'image' => '/images/products/deepwork.svg',
                'is_featured' => false,
            ],

            // Sports & Outdoors
            [
                'name' => 'Insulated Water Bottle 32oz',
                'slug' => 'insulated-water-bottle-32oz',
                'description' => 'Double-wall vacuum insulated stainless steel. Keeps drinks cold for 24 hours or hot for 12. Powder-coated exterior, leak-proof flex cap, and wide mouth for ice cubes.',
                'price' => 3499,
                'stock' => 250,
                'category_slug' => 'sports-outdoors',
                'image' => '/images/products/bottle.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Yoga Mat Premium',
                'slug' => 'yoga-mat-premium',
                'description' => '6mm thick natural tree rubber mat with microfiber suede surface. Non-slip even when wet, antimicrobial, and includes carrying strap. 72x26 inches. Free from PVC and toxic glues.',
                'price' => 7999,
                'stock' => 65,
                'category_slug' => 'sports-outdoors',
                'image' => '/images/products/yogamat.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Camping Hammock Double',
                'slug' => 'camping-hammock-double',
                'description' => 'Two-person parachute nylon hammock with integrated bug net, rainfly, and tree straps. Supports 500 lbs, packs down to the size of a grapefruit. Includes aluminum carabiners.',
                'price' => 5999,
                'stock' => 40,
                'category_slug' => 'sports-outdoors',
                'image' => '/images/products/hammock.svg',
                'is_featured' => true,
            ],

            // Food & Beverages
            [
                'name' => 'Single Origin Coffee Beans',
                'slug' => 'single-origin-coffee-beans',
                'description' => 'Ethiopian Yirgacheffe, light roast. Tasting notes of blueberry, jasmine, and dark chocolate. Direct trade, freshly roasted within 48 hours of shipping. 12oz bag.',
                'price' => 1899,
                'stock' => 150,
                'category_slug' => 'food-beverages',
                'image' => '/images/products/coffee.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Artisan Dark Chocolate Bar',
                'slug' => 'artisan-dark-chocolate-bar',
                'description' => '72% single-origin Ecuadorian cacao. Stone-ground for 48 hours, hand-tempered, with tasting notes of red fruit, honey, and roasted nuts. 85g. Bean-to-bar.',
                'price' => 899,
                'stock' => 200,
                'category_slug' => 'food-beverages',
                'image' => '/images/products/chocolate.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Organic Matcha Green Tea',
                'slug' => 'organic-matcha-green-tea',
                'description' => 'Ceremonial grade matcha from Uji, Kyoto. Stone-ground tencha leaves, vibrant green color, smooth umami flavor with no bitterness. 30g tin. USDA organic.',
                'price' => 2499,
                'stock' => 70,
                'category_slug' => 'food-beverages',
                'image' => '/images/products/matcha.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Hot Sauce Collection 4-Pack',
                'slug' => 'hot-sauce-collection-4-pack',
                'description' => 'Four 5oz bottles: Habanero Mango, Smoked Chipotle, Ghost Pepper, and Classic Jalapeño. Small-batch fermented, all-natural ingredients, no artificial preservatives.',
                'price' => 2499,
                'stock' => 90,
                'category_slug' => 'food-beverages',
                'image' => '/images/products/hotsauce.svg',
                'is_featured' => false,
            ],
        ];
    }

    protected function seedSampleOrder(): void
    {
        $user = User::where('email', 'cenius@cenius.ai')->first();
        if (!$user) return;

        // Don't create duplicate sample orders
        if (Order::where('user_id', $user->id)->exists()) return;

        $product1 = Product::where('slug', 'wireless-noise-cancelling-headphones')->first();
        $product2 = Product::where('slug', 'classic-fit-oxford-shirt')->first();
        $product3 = Product::where('slug', 'single-origin-coffee-beans')->first();

        if (!$product1 || !$product2 || !$product3) return;

        $orderNumber = 'ORD-' . strtoupper(bin2hex(random_bytes(4)));

        $item1Total = $product1->price * 1;
        $item2Total = $product2->price * 2;
        $item3Total = $product3->price * 3;
        $subtotal = $item1Total + $item2Total + $item3Total;
        $tax = (int) round($subtotal * 0.08);
        $total = $subtotal + $tax;

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'payment_method' => 'cash_on_delivery',
            'shipping_name' => $user->name,
            'shipping_address' => $user->address ?? '123 Demo Street',
            'shipping_city' => $user->city ?? 'San Francisco',
            'shipping_state' => $user->state ?? 'CA',
            'shipping_zip' => $user->zip ?? '94102',
            'shipping_country' => $user->country ?? 'US',
            'shipping_phone' => $user->phone ?? '555-0100',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'notes' => 'Please leave package at the door.',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product1->id,
            'name' => $product1->name,
            'price' => $product1->price,
            'quantity' => 1,
            'subtotal' => $item1Total,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product2->id,
            'name' => $product2->name,
            'price' => $product2->price,
            'quantity' => 2,
            'subtotal' => $item2Total,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product3->id,
            'name' => $product3->name,
            'price' => $product3->price,
            'quantity' => 3,
            'subtotal' => $item3Total,
        ]);
    }
}
