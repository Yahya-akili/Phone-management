<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akili Mobile Phone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
            color: white;
            padding: 15px 30px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-icon {
            font-size: 2.5rem;
            color: #4fc3f7;
        }
        
        .website-name {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 1px;
        }
        
        .tagline {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 3px;
        }
        
        /* Main container */
        .container {
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Sidebar Navigation */
        .sidebar {
            width: 250px;
            background-color: white;
            padding: 20px 0;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.05);
            height: calc(100vh - 80px);
            position: sticky;
            top: 80px;
            overflow-y: auto;
        }
        
        .nav-title {
            padding: 0 20px 15px;
            font-weight: 600;
            color: #1a237e;
            border-bottom: 1px solid #eee;
            margin-bottom: 15px;
        }
        
        .nav-menu {
            list-style: none;
        }
        
        .nav-item {
            margin-bottom: 5px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #444;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: #f0f7ff;
            color: #1a237e;
            border-left: 4px solid #3949ab;
        }
        
        .nav-icon {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
        }
        
        .section-title {
            font-size: 1.8rem;
            color: #1a237e;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        /* Phone listings */
        .phone-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        
        .phone-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .phone-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .phone-image {
            height: 200px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .phone-image img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .phone-details {
            padding: 20px;
        }
        
        .phone-name {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a237e;
        }
        
        .phone-price {
            font-size: 1.5rem;
            color: #388e3c;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .specs {
            margin-bottom: 20px;
            color: #666;
        }
        
        .specs-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: #555;
        }
        
        .specs-list {
            list-style: none;
            font-size: 0.9rem;
        }
        
        .specs-list li {
            margin-bottom: 4px;
            display: flex;
            align-items: center;
        }
        
        .specs-list i {
            margin-right: 8px;
            color: #3949ab;
            font-size: 0.8rem;
        }
        
        .contact-btn {
            display: inline-block;
            background-color: #3949ab;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            transition: background-color 0.3s;
            width: 100%;
            border: none;
            cursor: pointer;
        }
        
        .contact-btn:hover {
            background-color: #1a237e;
        }
        
        /* Footer */
        .footer {
            background-color: #1a237e;
            color: white;
            padding: 40px 30px;
            margin-top: 40px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: #4fc3f7;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: #4fc3f7;
        }
        
        .copyright {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }
        
        /* Database stats */
        .db-stats {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            background-color: #f0f7ff;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #1a237e;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
                margin-bottom: 20px;
            }
            
            .nav-menu {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-item {
                flex: 1;
                min-width: 120px;
                margin: 5px;
            }
            
            .nav-link {
                justify-content: center;
                border-left: none;
                border-bottom: 3px solid transparent;
            }
            
            .nav-link:hover, .nav-link.active {
                border-left: none;
                border-bottom: 3px solid #3949ab;
            }
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                padding: 15px;
            }
            
            .logo {
                margin-bottom: 10px;
            }
            
            .phone-grid {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                padding: 20px;
            }
        }
        
        /* Scroll to top button */
        .scroll-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #3949ab;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 99;
            transition: all 0.3s;
        }
        
        .scroll-top:hover {
            background-color: #1a237e;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <?php
    // Include configuration
    require_once 'config.php';
    
    // Fetch data from database
    $phones = getPhonesByBrand();
    $brands = getBrands();
    
    // Group phones by brand for display
    $groupedPhones = [];
    foreach ($phones as $phone) {
        $groupedPhones[$phone['brand']][] = $phone;
    }
    
    // Database statistics
    $totalPhones = count($phones);
    $totalBrands = count($brands);
    $totalPrice = array_sum(array_column($phones, 'price'));
    $avgPrice = $totalPhones > 0 ? $totalPrice / $totalPhones : 0;
    ?>
    
    <!-- Header -->
    <header class="header">
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-mobile-alt"></i>
            </div>
            <div>
                <div class="website-name">Akili Mobile Phone</div>
                <div class="tagline">Phone Store</div>
            </div>
        </div>
        
    </header>
    
    <div class="container">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <div class="nav-title">PHONE BRANDS</div>
            <ul class="nav-menu">
                
                <?php foreach ($brands as $index => $brand): 
                    $iconClass = '';
                    switch($brand) {
                        case 'Samsung': $iconClass = 'fab fa-android'; break;
                        case 'iPhone': $iconClass = 'fab fa-apple'; break;
                        case 'Tecno': $iconClass = 'fas fa-mobile'; break;
                        case 'Infinix': $iconClass = 'fas fa-mobile-alt'; break;
                        case 'Huawei': $iconClass = 'fab fa-huawei'; break;
                        case 'Google Pixel': $iconClass = 'fab fa-google'; break;
                        default: $iconClass = 'fas fa-ellipsis-h';
                    }
                ?>
                <li class="nav-item">
                    <a href="#<?php echo strtolower(str_replace(' ', '-', $brand)); ?>" class="nav-link">
                        <i class="<?php echo $iconClass; ?> nav-icon"></i> <?php echo $brand; ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
           <!-- Search Bar -->
<div style="margin-bottom: 30px;">
    <input 
        type="text" 
        id="phoneSearch" 
        placeholder="Search phone by name, brand, or specs..."
        style="
            width: 100%;
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        "
    >
</div>

            
            <!-- Phone Sections -->
            <?php foreach ($groupedPhones as $brand => $brandPhones): ?>
            <section id="<?php echo strtolower(str_replace(' ', '-', $brand)); ?>" class="phone-section">
                <h2 class="section-title"><?php echo $brand; ?> Phones</h2>
                <div class="phone-grid">
                    <?php foreach ($brandPhones as $phone): 
                        // Parse specs into array
                        $specsArray = explode(', ', $phone['specs']);
                    ?>
                    <div class="phone-card"
                        data-name="<?php echo strtolower($phone['name']); ?>"
                        data-brand="<?php echo strtolower($brand); ?>"
                        data-specs="<?php echo strtolower($phone['specs']); ?>">
                        <div class="phone-image">
                            <img src="<?php echo htmlspecialchars($phone['image_url']); ?>" alt="<?php echo htmlspecialchars($phone['name']); ?>">
                        </div>
                        <div class="phone-details">
                            <h3 class="phone-name"><?php echo htmlspecialchars($phone['name']); ?></h3>
                            <div class="phone-price"> TSh <?php echo number_format($phone['price'], 0); ?></div>

                            <div class="specs">
                                <div class="specs-title">Specifications:</div>
                                <ul class="specs-list">
                                    <?php foreach ($specsArray as $spec): 
                                        $iconClass = 'fas fa-info-circle';
                                        if (stripos($spec, 'processor') !== false || stripos($spec, 'chip') !== false) {
                                            $iconClass = 'fas fa-microchip';
                                        } elseif (stripos($spec, 'ram') !== false || stripos($spec, 'storage') !== false) {
                                            $iconClass = 'fas fa-memory';
                                        } elseif (stripos($spec, 'display') !== false || stripos($spec, 'screen') !== false) {
                                            $iconClass = 'fas fa-expand-alt';
                                        } elseif (stripos($spec, 'camera') !== false || stripos($spec, 'mp') !== false) {
                                            $iconClass = 'fas fa-camera';
                                        } elseif (stripos($spec, 'battery') !== false || stripos($spec, 'mAh') !== false) {
                                            $iconClass = 'fas fa-battery-full';
                                        }
                                    ?>
                                    <li><i class="<?php echo $iconClass; ?>"></i> <?php echo htmlspecialchars(trim($spec)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <a href="tel:+255777777262" class="contact-btn"><i class="fas fa-phone"></i> Call to Buy</a>

                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endforeach; ?>
        </main>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-column">
                <h3>Akili Mobile Phone</h3>
                <p>This is a page that created to show phone price and specifications in <?php echo $totalPhones; ?> Phones <?php echo $totalBrands; ?> Brands and you can follow us in:</p>
                <div class="social-icons" style="margin-top: 15px;">
                    <i class="fab fa-facebook" style="font-size: 1.5rem; margin-right: 15px; cursor: pointer;"></i>
                    <i class="fab fa-twitter" style="font-size: 1.5rem; margin-right: 15px; cursor: pointer;"></i>
                    <i class="fab fa-instagram" style="font-size: 1.5rem; margin-right: 15px; cursor: pointer;"></i>
                    <i class="fab fa-youtube" style="font-size: 1.5rem; cursor: pointer;"></i>
                </div>
            </div>
            
            
            
            <div class="footer-column">
                <h3>Contact Us</h3>
                <ul class="footer-links">
                    <li><i class="fas fa-map-marker-alt"></i> Yuthliq, Zanzibar</li>
                    <li><i class="fas fa-phone"></i> +255 777777262</li>
                    <li><i class="fas fa-envelope"></i> yahyaabdallah57@gmail.com</li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Newsletter</h3>
                <p>Subscribe to our newsletter to get updates on new arrivals and special offers.</p>
                <div style="margin-top: 15px;">
                    <input type="email" placeholder="Your email address" style="padding: 10px; width: 100%; border-radius: 5px; border: none;">
                    <button style="background-color: #4fc3f7; color: white; border: none; padding: 10px 20px; border-radius: 5px; margin-top: 10px; width: 100%; cursor: pointer;">Subscribe</button>
                </div>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; <?php echo date('Y'); ?> Akili Mobile Phone. All rights reserved by Akili.</p>
        </div>
    </footer>
    
    <!-- Scroll to top button -->
    <div class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </div>
    
    <script>
document.addEventListener('DOMContentLoaded', function () {

    // 🔍 PHONE SEARCH
    document.getElementById('phoneSearch').addEventListener('keyup', function () {
        const searchValue = this.value.toLowerCase();
        const phoneCards = document.querySelectorAll('.phone-card');

        phoneCards.forEach(card => {
            const name = card.dataset.name;
            const brand = card.dataset.brand;
            const specs = card.dataset.specs;

            if (
                name.includes(searchValue) ||
                brand.includes(searchValue) ||
                specs.includes(searchValue)
            ) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Navigation active state
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks[0]?.classList.add('active');

    navLinks.forEach(link => {
        link.addEventListener('click', function () {
            navLinks.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Scroll to top
    const scrollTopBtn = document.getElementById('scrollTop');

    window.addEventListener('scroll', function () {
        scrollTopBtn.style.display = window.scrollY > 300 ? 'flex' : 'none';
    });

    scrollTopBtn.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    
});
</script>

</body>
</html>
