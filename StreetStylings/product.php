<?php
session_start();
require __DIR__ . '/config.php';

$product_id = (int)($_GET['id'] ?? 0);
$product = get_product($pdo, $product_id);

if (!$product) {
    error_log("Product not found for ID: $product_id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name'] ?? 'Product Not Found') ?> - Street Stylings</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f7fafc; }
        .header { 
            background: #1e3a8a; 
            position: sticky; 
            top: 0; 
            z-index: 30; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
            padding: 1rem 0; 
        }
        .brand { 
            font-size: 2.25rem; 
            font-weight: 800; 
            color: #ffffff; 
            text-decoration: none; 
            transition: color 0.3s ease; 
        }
        .brand:hover { color: #f43f5e; }
        .search { 
            display: flex; 
            align-items: center; 
            width: 100%; 
            max-width: 500px; 
            background: #ffffff; 
            border-radius: 9999px; 
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); 
        }
        .search input { 
            background: transparent; 
            border: none; 
            padding: 0.75rem 1.5rem; 
            width: 100%; 
            font-size: 1rem; 
            color: #1e3a8a; 
        }
        .search input:focus { outline: none; box-shadow: inset 0 0 0 2px #f43f5e; }
        .search input::placeholder { color: #6b7280; }
        .search button { 
            background: #f43f5e; 
            color: #ffffff; 
            padding: 0.75rem 1.5rem; 
            border-radius: 9999px; 
            border: none; 
            transition: background 0.3s ease; 
        }
        .search button:hover { background: #e11d48; }
        .nav-link { 
            color: #ffffff; 
            font-weight: 600; 
            font-size: 1rem; 
            text-decoration: none; 
            padding: 0.5rem 1.25rem; 
            border-radius: 9999px; 
            background: #374151; 
            transition: all 0.3s ease; 
        }
        .nav-link:hover { background: #f43f5e; transform: translateY(-2px); }
        .main-swiper { 
            width: 100%; 
            height: 400px; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1); 
        }
        .main-swiper .swiper-slide img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.5s ease; 
        }
        .main-swiper .swiper-slide-active img { transform: scale(1.05); }
        .thumb-swiper { 
            width: 100%; 
            height: 80px; 
            margin-top: 10px; 
        }
        .thumb-swiper .swiper-slide { 
            opacity: 0.4; 
            cursor: pointer; 
            border: 2px solid transparent; 
            transition: all 0.3s ease; 
        }
        .thumb-swiper .swiper-slide img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            border: 1px solid #e5e7eb; 
            border-radius: 8px; 
        }
        .thumb-swiper .swiper-slide-thumb-active { 
            opacity: 1; 
            border: 2px solid #f43f5e; 
        }
        .badge { 
            background: #e5e7eb; 
            color: #1e3a8a; 
            font-weight: 600; 
            font-size: 0.75rem; 
            border-radius: 9999px; 
            padding: 0.5rem 1rem; 
            transition: all 0.3s ease; 
        }
        .badge:hover { background: #f43f5e; color: #ffffff; }
        .add-to-cart { 
            background: #f43f5e; 
            color: #ffffff; 
            font-weight: 600; 
            border-radius: 9999px; 
            padding: 0.75rem 1.5rem; 
            transition: all 0.3s ease; 
            text-align: center; 
            display: inline-block; 
        }
        .add-to-cart:hover { 
            background: #e11d48; 
            transform: translateY(-2px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); 
        }
        .section-title { 
            font-size: 1.5rem; 
            font-weight: 700; 
            color: #1e3a8a; 
            margin-bottom: 1rem; 
        }
        .review-card { 
            background: #ffffff; 
            padding: 1.5rem; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); 
            transition: transform 0.3s ease; 
        }
        .review-card:hover { transform: translateY(-3px); }
        .review-image { 
            width: 100px; 
            height: 100px; 
            object-fit: cover; 
            border-radius: 8px; 
            cursor: pointer; 
            transition: transform 0.3s ease; 
        }
        .review-image:hover { transform: scale(1.05); }
        .lightbox { 
            display: none; 
            position: fixed; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            background: rgba(0, 0, 0, 0.8); 
            z-index: 1000; 
            align-items: center; 
            justify-content: center; 
        }
        .lightbox img { 
            max-width: 90%; 
            max-height: 90%; 
            border-radius: 8px; 
        }
        .lightbox-close { 
            position: absolute; 
            top: 20px; 
            right: 20px; 
            color: #ffffff; 
            font-size: 2rem; 
            cursor: pointer; 
        }
        .related-product-card { 
            background: #ffffff; 
            border-radius: 12px; 
            overflow: hidden; 
            transition: transform 0.3s ease, box-shadow 0.3s ease; 
        }
        .related-product-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
        }
        .fade-in { animation: fadeIn 0.8s ease-in; }
        @keyframes fadeIn { 
            from { opacity: 0; transform: translateY(15px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
        @media (max-width: 640px) {
            .brand { font-size: 1.75rem; }
            .search { max-width: 100%; }
            .nav-link { font-size: 0.9rem; padding: 0.5rem 1rem; }
            .main-swiper { height: 300px; }
            .thumb-swiper { height: 60px; }
            .review-image { width: 80px; height: 80px; }
        }
    </style>
</head>
<body class="bg-white">
    <?php include '_header.php'; ?>

    <section class="container mx-auto px-4 py-8">
        <?php if ($product): ?>
            <h1 class="text-3xl font-bold text-gray-800 mb-6 fade-in"><?= htmlspecialchars($product['name']) ?></h1>
            <div class="flex flex-col md:flex-row gap-8">
                <!-- Product Carousel -->
                <div class="md:w-1/2">
                    <div class="main-swiper fade-in">
                        <div class="swiper-wrapper">
                            <?php 
                            $images = $product['images'] ?? [$product['image'] ?? 'placeholder.jpg'];
                            foreach ($images as $img): ?>
                                <div class="swiper-slide">
                                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                    <div class="thumb-swiper mt-2">
                        <div class="swiper-wrapper">
                            <?php foreach ($images as $img): ?>
                                <div class="swiper-slide">
                                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($product['name']) ?> thumbnail">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="md:w-1/2">
                    <p class="text-2xl font-semibold text-fuchsia-600 mb-4 fade-in"><?= money_fmt((int)$product['price_cents']) ?></p>
                    <form action="add_to_cart.php" method="post" class="mb-6">
                        <div class="mb-4">
                            <h3 class="section-title">Select Size</h3>
                            <select name="size" class="p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-fuchsia-600 w-full" required>
                                <?php foreach ($product['sizes'] as $size): ?>
                                    <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <h3 class="section-title">Select Color</h3>
                            <select name="color" class="p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-fuchsia-600 w-full" required>
                                <?php foreach ($product['colors'] as $color): ?>
                                    <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                        <button type="submit" class="add-to-cart">Add to Cart</button>
                    </form>
                    <div class="mb-6">
                        <h3 class="section-title">Key Highlights</h3>
                        <ul class="list-disc pl-5 text-gray-600">
                            <?php foreach ($product['highlights'] ?? ['Premium Quality', 'Unique Design', 'Comfortable Fit'] as $highlight): ?>
                                <li class="mb-2"><?= htmlspecialchars($highlight) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="mb-6">
                        <h3 class="section-title">Categories</h3>
                        <div class="flex gap-2 flex-wrap">
                            <?php foreach ($product['categories'] ?? [] as $cat): ?>
                                <span class="badge"><?= htmlspecialchars($cat) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Description -->
            <div class="mt-8">
                <h3 class="section-title">Product Description</h3>
                <p class="text-gray-600 leading-relaxed"><?= htmlspecialchars($product['description'] ?? 'No description available.') ?></p>
            </div>

            <!-- Return Policy -->
            <div class="mt-8">
                <h3 class="section-title">Return Policy</h3>
                <p class="text-gray-600 leading-relaxed">
                    We offer a 30-day return policy. Items must be unused, in their original packaging, and in the same condition as received. 
                    Contact our support team to initiate a return. Refunds will be processed within 5-7 business days after we receive the item.
                </p>
            </div>

            <!-- Ratings and Reviews -->
            <div class="mt-8">
                <h3 class="section-title">Ratings & Reviews</h3>
                <div class="flex items-center mb-4">
                    <span class="text-2xl font-semibold text-fuchsia-600 mr-2"><?= $product['rating'] ?? '4.5' ?> / 5</span>
                    <div class="flex">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?= $i <= ($product['rating'] ?? 4.5) ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="ml-2 text-gray-600">(<?= $product['review_count'] ?? 128 ?> reviews)</span>
                </div>
                <div class="space-y-4">
                    <?php 
                    $reviews = $product['reviews'] ?? [
                        [
                            'user' => 'John D.',
                            'rating' => 5,
                            'comment' => 'Amazing quality and super comfortable!',
                            'images' => ['assets/images/review_1.jpg', 'assets/images/review_2.jpg']
                        ],
                        [
                            'user' => 'Sarah M.',
                            'rating' => 4,
                            'comment' => 'Love the design, but sizing runs a bit small.',
                            'images' => ['assets/images/review_3.jpg']
                        ]
                    ];
                    foreach ($reviews as $review): ?>
                        <div class="review-card fade-in">
                            <div class="flex items-center mb-2">
                                <span class="font-semibold text-gray-800"><?= htmlspecialchars($review['user']) ?></span>
                                <div class="flex ml-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $review['rating'] ? 'text-yellow-400' : 'text-gray-300' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="text-gray-600 mb-2"><?= htmlspecialchars($review['comment']) ?></p>
                            <?php if (!empty($review['images'])): ?>
                                <div class="flex gap-2 flex-wrap">
                                    <?php foreach ($review['images'] as $img): ?>
                                        <img src="<?= htmlspecialchars($img) ?>" alt="Review image" class="review-image" onclick="showLightbox('<?= htmlspecialchars($img) ?>')">
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Related Products -->
            <div class="mt-8">
                <h3 class="section-title">Related Products</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <?php 
                    $related_products = get_related_products($pdo, $product['id'], 3);
                    foreach ($related_products as $rp): ?>
                        <div class="related-product-card fade-in">
                            <img src="<?= htmlspecialchars($rp['image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($rp['name']) ?>" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h4 class="font-semibold text-gray-800"><?= htmlspecialchars($rp['name']) ?></h4>
                                <p class="text-fuchsia-600"><?= money_fmt((int)$rp['price_cents']) ?></p>
                                <a href="product_detail.php?id=<?= htmlspecialchars($rp['id']) ?>" class="mt-2 inline-block text-sm text-fuchsia-600 hover:text-fuchsia-800">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <p class="text-center text-lg text-gray-600 fade-in">Product not found.</p>
        <?php endif; ?>
    </section>

    <!-- Lightbox for Review Images -->
    <div id="lightbox" class="lightbox" onclick="hideLightbox()">
        <span class="lightbox-close">&times;</span>
        <img id="lightbox-image" src="" alt="Lightbox image">
    </div>

    <?php include '_footer.php'; ?>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        // Initialize main carousel
        const mainSwiper = new Swiper('.main-swiper', {
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            thumbs: {
                swiper: thumbSwiper,
            },
        });

        // Initialize thumbnail carousel
        const thumbSwiper = new Swiper('.thumb-swiper', {
            slidesPerView: 4,
            spaceBetween: 10,
            freeMode: true,
            watchSlidesProgress: true,
        });

        // Link main and thumb carousels
        mainSwiper.controller.control = thumbSwiper;
        thumbSwiper.controller.control = mainSwiper;

        // Lightbox functionality
        function showLightbox(imageSrc) {
            const lightbox = document.getElementById('lightbox');
            const lightboxImage = document.getElementById('lightbox-image');
            lightboxImage.src = imageSrc;
            lightbox.style.display = 'flex';
        }

        function hideLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.style.display = 'none';
        }
    </script>
</body>
</html>