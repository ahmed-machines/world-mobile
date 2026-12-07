-- World Mobile Bilingual Seed Data (English + Arabic)
USE `world_mobile`;

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password_hash`, `role`, `is_active`) VALUES
(1, 'Store Admin', 'admin@worldmobile.local', '+967770000001', '$2y$10$ejSZA.ad2sC9f.dxiriTM.JXIuT4vY0sd6oZ2bNTO8dPVxtM9fzvm', 'admin', 1),
(2, 'Ahmed Al-Mansoor', 'customer@worldmobile.local', '+967770000002', '$2y$10$ztqKiRlts.4NuCFZk7pxRu1FkGqJm6u0PjHii.5DgAO2P0uzb1EmK', 'customer', 1);

INSERT INTO `brands` (`id`, `name`, `name_ar`, `slug`, `logo_path`, `description`, `sort_order`, `is_active`) VALUES
(1, 'Samsung', 'سامسونج', 'samsung', 'assets/img/brands/samsung.png', 'Flagship Galaxy smartphones with AMOLED displays and pro cameras', 1, 1),
(2, 'Apple', 'أبل آيفون', 'apple', 'assets/img/brands/apple.png', 'iPhone lineup powered by Apple Silicon and iOS security', 2, 1),
(3, 'Xiaomi', 'شاومي ريدمي', 'xiaomi', 'assets/img/brands/xiaomi.png', 'Best value performance with large batteries and vivid screens', 3, 1),
(4, 'Huawei', 'هواوي', 'huawei', 'assets/img/brands/huawei.png', 'Sleek designs and flagship Leica camera optics', 4, 1),
(5, 'Oppo', 'أوبو', 'oppo', 'assets/img/brands/oppo.png', 'Ultra-fast SUPERVOOC charging and portrait photography', 5, 1),
(6, 'Itel', 'آيتل / إل تي', 'itel', 'assets/img/brands/itel.png', 'Practical budget smartphones for everyday reliability', 6, 1);

INSERT INTO `products`
(`id`, `brand_id`, `name`, `slug`, `short_desc`, `short_desc_en`, `description`, `description_en`, `price`, `old_price`, `stock`, `ram`, `storage`, `screen`, `camera`, `battery`, `processor`, `image_path`, `is_featured`, `is_active`, `arrived_at`) VALUES
(1, 1, 'Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra',
 'فلاجشيب سامسونج بقلم S-Pen وهيكل تيتانيوم وكاميرا 200MP',
 'Samsung flagship with Titanium frame, built-in S-Pen & 200MP camera',
 'يأتي هاتف Samsung Galaxy S24 Ultra بشاشة Dynamic AMOLED 2X مقاس 6.8 بوصة بمعدل تحديث 120Hz، مع معالج Snapdragon 8 Gen 3 ودعم كامل لميزات الذكاء الاصطناعي Galaxy AI وقلم S-Pen المدمج.',
 'Samsung Galaxy S24 Ultra features a 6.8" Dynamic AMOLED 2X 120Hz display, Snapdragon 8 Gen 3 processor, Galaxy AI tools, and an integrated S-Pen.',
 1199.00, 1399.00, 14, '12 GB', '256 GB', '6.8" Dynamic AMOLED 2X 120Hz', '200 MP + 50 MP + 12 MP', '5000 mAh (45W)', 'Snapdragon 8 Gen 3',
 'uploads/products/samsung-galaxy-s24-ultra.png', 1, 1, '2026-01-15'),

(2, 1, 'Samsung Galaxy S23 Ultra', 'samsung-galaxy-s23-ultra',
 'أداء فائق مع تقريب بصري 10x وقلم S-Pen مدمج',
 'Pro-grade 10x optical zoom camera with built-in S-Pen',
 'هاتف جالاكسي S23 ألترا يقدم توازناً رائعاً بين الأداء القوي والتصوير الليلي المذهل مع بطارية تدوم طوال اليوم.',
 'Galaxy S23 Ultra delivers powerhouse performance, stunning Nightography, and all-day battery life.',
 949.00, 1149.00, 9, '12 GB', '256 GB', '6.8" Dynamic AMOLED 2X 120Hz', '200 MP + 10 MP + 12 MP', '5000 mAh (45W)', 'Snapdragon 8 Gen 2',
 'uploads/products/samsung-galaxy-s23-ultra.jpg', 1, 1, '2025-11-20'),

(3, 1, 'Samsung Galaxy S21 Ultra 5G', 'samsung-galaxy-s21-ultra',
 'شاشة QHD+ بدقة عالية وكاميرا 108 ميجابكسل',
 'QHD+ 120Hz display with 108MP pro camera and 5G speed',
 'جالاكسي S21 ألترا يدعم شبكات الجيل الخامس 5G مع زووم رقمي حتى 100x وشاشة ساطعة سلسة.',
 'Galaxy S21 Ultra 5G supports up to 100x Space Zoom and a silky-smooth adaptive 120Hz display.',
 620.00, 750.00, 7, '12 GB', '256 GB', '6.8" Dynamic AMOLED 120Hz', '108 MP + 10 MP + 12 MP', '5000 mAh (25W)', 'Exynos 2100 / SD 888',
 'uploads/products/samsung-galaxy-s21-ultra.jpeg', 0, 1, '2025-09-10'),

(4, 1, 'Samsung Galaxy S21 Plus', 'samsung-galaxy-s21-plus',
 'تصميم أنيق وشاشة كبيرة 6.7 بوصة بألوان غنية',
 'Sleek flagship design with vivid 6.7-inch 120Hz display',
 'خيار ممتاز لمحبي الشاشات الواسعة والأداء المستقر في الألعاب والتصوير اليومي.',
 'An excellent choice for large-screen fans seeking stable gaming and crisp daily photography.',
 499.00, 580.00, 11, '8 GB', '128 GB', '6.7" Dynamic AMOLED 120Hz', '64 MP + 12 MP + 12 MP', '4800 mAh (25W)', 'Snapdragon 888',
 'uploads/products/samsung-galaxy-s21-plus.png', 0, 1, '2025-08-18'),

(5, 1, 'Samsung Galaxy S20 Ultra', 'samsung-galaxy-s20-ultra',
 'بطارية 5000mAh وكاميرا Space Zoom احترافية',
 '5000mAh battery with 108MP Space Zoom camera',
 'جالاكسي S20 ألترا بتقنيات تصوير متقدمة وشاشة 120Hz تمنحك تجربة مشاهدة سينمائية.',
 'Galaxy S20 Ultra pairs a cinematic 6.9-inch 120Hz screen with high-resolution camera zoom.',
 430.00, NULL, 6, '12 GB', '128 GB', '6.9" Dynamic AMOLED 120Hz', '108 MP + 48 MP + 12 MP', '5000 mAh (45W)', 'Exynos 990',
 'uploads/products/samsung-galaxy-s20-ultra.png', 0, 1, '2025-07-01'),

(6, 1, 'Samsung Galaxy Note 20 Ultra', 'samsung-galaxy-note-20-ultra',
 'سلسلة النوت الكلاسيكية لإنتاجية الأعمال مع قلم S-Pen',
 'Classic Note productivity powerhouse with low-latency S-Pen',
 'مصمم لإنجاز الأعمال وتدوين الملاحظات بسرعة فائقة مع شاشة من الحافة للحافة.',
 'Built for business productivity, rapid note-taking, and edge-to-edge 120Hz viewing.',
 510.00, 610.00, 5, '8 GB', '256 GB', '6.9" Dynamic AMOLED 120Hz', '108 MP + 12 MP + 12 MP', '4500 mAh (25W)', 'Snapdragon 865+',
 'uploads/products/samsung-galaxy-note-20.jpg', 0, 1, '2025-06-15'),

(7, 1, 'Samsung Galaxy Note 10', 'samsung-galaxy-note-10',
 'حجم مدمج وخفيف مع قلم S-Pen السحري',
 'Compact and lightweight productivity phone with S-Pen',
 'هاتف عملي وخفيف الوزن يجمع بين أناقة التصميم وقوة الإنتاجية.',
 'A slim, lightweight Note device combining refined aesthetics with S-Pen productivity.',
 340.00, NULL, 8, '8 GB', '256 GB', '6.3" Dynamic AMOLED', '16 MP + 12 MP + 12 MP', '3500 mAh (25W)', 'Exynos 9825',
 'uploads/products/samsung-galaxy-note-10.jpg', 0, 1, '2025-05-11'),

(8, 2, 'Apple iPhone 12 5G', 'apple-iphone-12',
 'شريحة A14 Bionic وشاشة Super Retina XDR OLED',
 'A14 Bionic chip with Ceramic Shield and Super Retina XDR OLED',
 'آيفون 12 بتصميم الحواف المسطحة ودرع السيراميك المقاوم للصدمات مع دعم شبكات 5G وتصوير Dolby Vision.',
 'iPhone 12 combines a flat-edge aerospace aluminum frame, 5G speed, and Dolby Vision HDR video recording.',
 560.00, 640.00, 15, '4 GB', '128 GB', '6.1" Super Retina XDR OLED', '12 MP + 12 MP Dual', '2815 mAh (20W MagSafe)', 'Apple A14 Bionic',
 'uploads/products/apple-iphone-12.jpg', 1, 1, '2026-01-05'),

(9, 2, 'Apple iPhone 11', 'apple-iphone-11',
 'الأكثر مبيعاً بكاميرا مزدوجة وأداء مستقر وسلس',
 'Best-selling dual-camera iPhone powered by A13 Bionic',
 'آيفون 11 مع معالج A13 Bionic ومقاومة الماء والغبار IP68 وبطارية تدوم طوال اليوم.',
 'iPhone 11 delivers fast A13 Bionic performance, IP68 water resistance, and ultra-wide dual cameras.',
 410.00, 470.00, 18, '4 GB', '128 GB', '6.1" Liquid Retina IPS', '12 MP + 12 MP Dual', '3110 mAh (18W)', 'Apple A13 Bionic',
 'uploads/products/apple-iphone-11.jpg', 1, 1, '2025-12-01'),

(10, 4, 'Huawei P50 Pro', 'huawei-p50-pro',
 'كاميرا Leica رباعية وتصميم Dual-Matrix الفريد',
 'Quad Leica camera system with Dual-Matrix curved OLED design',
 'هاتف هواوي P50 Pro يرفع معايير التصوير الفوتوغرافي بالهواتف مع شاشة OLED منحنية 120Hz وشحن سريع 66W.',
 'Huawei P50 Pro elevates mobile photography with True-Chroma Leica optics and 66W SuperCharge.',
 680.00, 790.00, 8, '8 GB', '256 GB', '6.6" OLED 120Hz', '50 MP + 64 MP + 13 MP + 40 MP', '4360 mAh (66W)', 'Snapdragon 888 4G',
 'uploads/products/huawei-p50-pro.jpg', 1, 1, '2025-11-12'),

(11, 4, 'Huawei Nova Y70', 'huawei-nova-y70',
 'بطارية عملاقة 6000mAh وشاشة واسعة 6.75 بوصة',
 'Massive 6000mAh battery with expansive 6.75-inch FullView display',
 'هاتف يومي مميز من هواوي ببطارية تصمد حتى 3 أيام من الاستخدام العادي وشحن سريع 22.5W.',
 'Designed to last up to 3 days on a single charge with 22.5W Huawei SuperCharge.',
 185.00, 215.00, 20, '4 GB', '128 GB', '6.75" FullView LCD', '48 MP + 5 MP + 2 MP', '6000 mAh (22.5W)', 'Kirin 710A',
 'uploads/products/huawei-nova-y70.jpg', 0, 1, '2025-10-08'),

(12, 4, 'Huawei P20 Pro', 'huawei-p20',
 'تصوير ليلي مميز وتصميم زجاجي أنيق',
 'Low-light Leica triple camera with sleek glass finish',
 'هاتف هواوي الاقتصادي الأنيق بكاميرا ثلاثية وشاشة OLED واضحة.',
 'Stylish smartphone featuring a 40MP Leica triple camera and vivid FHD+ OLED display.',
 230.00, NULL, 6, '6 GB', '128 GB', '6.1" OLED FHD+', '40 MP + 20 MP + 8 MP', '4000 mAh (22.5W)', 'Kirin 970',
 'uploads/products/huawei-p20.png', 0, 1, '2025-04-20'),

(13, 3, 'Xiaomi Redmi 13C', 'xiaomi-redmi-13c',
 'رام 8 جيجابايت وسعة 256 جيجابايت بسعر اقتصادي مذهل',
 '8GB RAM & 256GB storage with smooth 90Hz display at unbeatable value',
 'ريدمي 13C يقدم شاشة 90Hz سلسة وكاميرا 50 ميجابكسل ومساحة تخزين ضخمة 256GB بسعر لا ينافس.',
 'Redmi 13C packs a smooth 90Hz display, 50MP AI camera, and spacious 256GB storage on a budget.',
 159.00, 189.00, 25, '8 GB', '256 GB', '6.74" IPS LCD 90Hz', '50 MP AI Triple', '5000 mAh (18W)', 'MediaTek Helio G85',
 'uploads/products/xiaomi-redmi-13c.png', 1, 1, '2026-01-20'),

(14, 3, 'Xiaomi Redmi Note 10 Pro', 'xiaomi-redmi-note-10-pro',
 'شاشة AMOLED 120Hz وكاميرا 108 ميجابكسل',
 '120Hz AMOLED display with flagship-grade 108MP quad camera',
 'من أنجح هواتف الفئة المتوسطة بشاشة أموليد ساطعة وسماعات ستيريو وشحن سريع 33W.',
 'Mid-range icon featuring a bright 120Hz AMOLED screen, dual stereo speakers, and 33W fast charging.',
 265.00, 310.00, 12, '8 GB', '128 GB', '6.67" AMOLED 120Hz', '108 MP + 8 MP + 5 MP', '5020 mAh (33W)', 'Snapdragon 732G',
 'uploads/products/xiaomi-redmi-note-10-pro.png', 1, 1, '2025-11-01'),

(15, 3, 'Xiaomi Redmi Note 9', 'xiaomi-redmi-note-9',
 'بطارية قوية 5020mAh وأداء مستقر للمهام اليومية',
 'Reliable 5020mAh battery and quad camera for daily use',
 'هاتف عملي بسعر اقتصادي وتصميم متين مع كاميرا رباعية متعددة الاستخدامات.',
 'Practical everyday performer with a durable build and versatile 48MP quad camera.',
 165.00, NULL, 10, '4 GB', '128 GB', '6.53" IPS FHD+', '48 MP + 8 MP + 2 MP', '5020 mAh (18W)', 'MediaTek Helio G85',
 'uploads/products/xiaomi-redmi-note-9.jpg', 0, 1, '2025-07-14'),

(16, 3, 'Xiaomi Redmi Note 8 Pro', 'xiaomi-redmi-note-8-pro',
 'معالج ألعاب Helio G90T وتبريد سائل وكاميرا 64MP',
 'Helio G90T gaming processor with LiquidCool & 64MP quad camera',
 'مصمم لعشاق الألعاب في الفئة الاقتصادية مع أداء قوي وتصميم زجاجي محمي بـ Gorilla Glass 5.',
 'Built for mobile gamers with LiquidCool technology and Gorilla Glass 5 front and back.',
 190.00, 220.00, 8, '6 GB', '128 GB', '6.53" IPS FHD+', '64 MP + 8 MP + 2 MP', '4500 mAh (18W)', 'MediaTek Helio G90T',
 'uploads/products/xiaomi-redmi-note-8-pro.jpg', 0, 1, '2025-06-01'),

(17, 5, 'Oppo Find X6 Pro', 'oppo-find-x6-pro',
 'رائد أوبو بكاميرات Hasselblad وشحن خارق 100W',
 'Hasselblad triple 50MP cameras with blazing 100W SuperVOOC charging',
 'تجربة تصوير احترافية بمستشعر 1 بوصة ومعالج Snapdragon 8 Gen 2 مع شاشة ساطعة جداً.',
 'Flagship photography featuring a 1-inch main sensor, Snapdragon 8 Gen 2, and ultra-bright LTPO AMOLED.',
 890.00, 999.00, 6, '12 GB', '256 GB', '6.82" LTPO AMOLED 120Hz', '50 MP + 50 MP + 50 MP', '5000 mAh (100W)', 'Snapdragon 8 Gen 2',
 'uploads/products/oppo-find-x6-pro.webp', 1, 1, '2026-01-10'),

(18, 5, 'Oppo A79 5G', 'oppo-a79',
 'تصميم أنيق باللون الأخضر وسماعات ستيريو وشحن 33W',
 'Glowing feather design, dual stereo speakers & 33W SuperVOOC 5G',
 'أوبو A79 يجمع بين النحافة ودعم الجيل الخامس وشاشة FHD+ ساطعة تحت الشمس.',
 'Oppo A79 5G blends a slim profile with 5G connectivity and a sunlight-readable FHD+ display.',
 245.00, 280.00, 14, '8 GB', '256 GB', '6.72" IPS FHD+ 90Hz', '50 MP + 2 MP', '5000 mAh (33W)', 'Dimensity 6020',
 'uploads/products/oppo-a79.jpg', 0, 1, '2025-12-12'),

(19, 5, 'Oppo A77', 'oppo-a77',
 'شحن سريع SUPERVOOC 33W ومقاومة رذاذ الماء IPX4',
 '33W SuperVOOC fast charge with IPX4 splash resistance',
 'هاتف يومي متوازن بمظهر عصري وألوان جذابة وبطارية تدوم طويلاً.',
 'Balanced daily smartphone with modern aesthetics, dual speakers, and long-lasting battery.',
 195.00, NULL, 11, '4 GB', '128 GB', '6.56" IPS LCD', '50 MP + 2 MP', '5000 mAh (33W)', 'MediaTek Helio G35',
 'uploads/products/oppo-a77.webp', 0, 1, '2025-08-22'),

(20, 5, 'Oppo A16', 'oppo-a16',
 'تصميم مريح وخفيف للاستخدام الأساسي والبطارية الكبيرة',
 'Ergonomic lightweight body with 5000mAh AI Eye-Care battery',
 'هاتف اقتصادي موثوق للمكالمات والتصفح اليومي ببطارية 5000mAh.',
 'Dependable entry-level phone tailored for calls, social apps, and all-day battery life.',
 135.00, 155.00, 16, '3 GB', '32 GB', '6.52" HD+ Eye-Care', '13 MP + 2 MP + 2 MP', '5000 mAh', 'MediaTek Helio G35',
 'uploads/products/oppo-a16.jpg', 0, 1, '2025-05-03'),

(21, 6, 'Itel P40', 'itel-p40',
 'بطارية ضخمة 6000mAh وسعر اقتصادي جداً',
 'Giant 6000mAh battery and ultra-affordable daily performance',
 'هاتف عملي وبسيط يناسب الاستخدام اليومي المكثف بفضل بطاريته الكبيرة وسعره الموفر.',
 'Practical budget phone built for heavy daily usage with a massive 6000mAh battery.',
 110.00, 130.00, 22, '4 GB', '64 GB', '6.6" IPS HD+', '13 MP AI Dual', '6000 mAh (18W)', 'Unisoc SC9863A',
 'uploads/products/itel-p40.png', 0, 1, '2025-09-19');

INSERT INTO `reviews` (`product_id`, `user_id`, `rating`, `comment`) VALUES
(1, 2, 5, 'Incredible flagship! The 200MP camera and S-Pen are top-notch, and delivery was super fast.'),
(8, 2, 5, 'Brand-new sealed iPhone 12 with 100% battery health. Great service from World Mobile.'),
(13, 2, 4, 'Best budget phone right now — 256GB storage at this price is unbeatable.');

INSERT INTO `orders`
(`id`, `order_number`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `shipping_city`, `shipping_address`, `payment_method`, `subtotal`, `discount`, `total`, `status`, `notes`) VALUES
(1, 'WM-2026-0001', 2, 'Ahmed Al-Mansoor', 'customer@worldmobile.local', '+967770000002', 'Sanaa', '60th South St - Al-Noor Tower', 'cash_on_delivery', 1358.00, 0.00, 1358.00, 'delivered', 'Please call 30 minutes before delivery');

INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `line_total`) VALUES
(1, 1, 'Samsung Galaxy S24 Ultra', 1199.00, 1, 1199.00),
(1, 13, 'Xiaomi Redmi 13C', 159.00, 1, 159.00);

INSERT INTO `contact_messages` (`name`, `email`, `subject`, `message`, `is_read`) VALUES
('Salem Al-Otaibi', 'salem@example.com', 'Warranty Inquiry', 'Hello, how long is the official warranty on Samsung and Apple smartphones?', 0);
