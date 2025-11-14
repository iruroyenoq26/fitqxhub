<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitqxHub Florist - Fresh Flowers & Arrangements | Local Flower Delivery</title>
    <meta name="description" content="FitqxHub Florist offers beautiful fresh flower arrangements, bouquets, and floral designs for all occasions. Professional flower delivery service with expert florists creating stunning arrangements for weddings, birthdays, and special events.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .main-container-fx9k2 {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
        }

        .header-nav-zx8m4 {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-wrapper-qw7r3 {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo-section-bv5n8 {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
        }

        .nav-menu-ty4k9 {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-item-pl6x2 a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-item-pl6x2 a:hover {
            color: #f1c40f;
        }

        .hero-banner-mn8v7 {
            background: linear-gradient(rgba(46, 204, 113, 0.8), rgba(39, 174, 96, 0.8)), url('https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero-content-ds3f1 {
            max-width: 800px;
            padding: 2rem;
        }

        .hero-title-kj9m2 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle-lp4x8 {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .cta-button-rw7n5 {
            background: #f39c12;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .cta-button-rw7n5:hover {
            background: #e67e22;
            transform: translateY(-2px);
        }

        .services-section-gh8k4 {
            padding: 5rem 2rem;
            background: #ecf0f1;
        }

        .section-container-vb2m9 {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title-qz5x7 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .services-grid-nx4p8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .service-card-ht9w3 {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .service-card-ht9w3:hover {
            transform: translateY(-5px);
        }

        .service-icon-mk7r2 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .about-section-fy6n1 {
            padding: 5rem 2rem;
            background: white;
        }

        .about-content-wp8k5 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text-zr4m7 {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image-container-bx9p3 {
            text-align: center;
        }

        .about-image-container-bx9p3 img {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .history-section-jk5w8 {
            padding: 5rem 2rem;
            background: #f8f9fa;
        }

        .timeline-container-mv3x9 {
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline-item-qr7k2 {
            display: flex;
            margin-bottom: 2rem;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .timeline-year-nt8m4 {
            background: #27ae60;
            color: white;
            padding: 1rem;
            border-radius: 50%;
            margin-right: 2rem;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
        }

        .specialties-section-lw9r5 {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            color: white;
        }

        .specialties-grid-px4n7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .specialty-card-hm6k8 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        .process-section-dn3w9 {
            padding: 5rem 2rem;
            background: white;
        }

        .process-steps-kv7m2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
        }

        .process-step-ry8x4 {
            text-align: center;
            padding: 2rem;
        }

        .step-number-qj5n6 {
            background: #e74c3c;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .reviews-section-bt9k7 {
            padding: 5rem 2rem;
            background: #2c3e50;
            color: white;
        }

        .reviews-grid-mw4x8 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .review-card-fp6n3 {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            border-left: 4px solid #f39c12;
        }

        .reviewer-name-kx8m5 {
            font-weight: bold;
            margin-top: 1rem;
            color: #f39c12;
        }

        .stars-rating-nz7w4 {
            color: #f1c40f;
            margin-bottom: 1rem;
        }

        .care-tips-section-vq5k9 {
            padding: 5rem 2rem;
            background: #e8f5e8;
        }

        .tips-grid-jr3x7 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .tip-card-bw8n2 {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            border-top: 4px solid #27ae60;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .footer-section-hy4m8 {
            background: #34495e;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-content-zk9x5 {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-column-pv7n4 h3 {
            margin-bottom: 1rem;
            color: #f39c12;
        }

        .contact-info-qm8k6 a {
            color: white;
            text-decoration: none;
        }

        .contact-info-qm8k6 a:hover {
            color: #f39c12;
        }

        .footer-bottom-rx3w7 {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #7f8c8d;
        }

        .modal-overlay-kn5m9 {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
        }

        .modal-content-tw7x4 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            width: 90%;
        }

        .modal-close-bq8n5 {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: #e74c3c;
        }

        @media (max-width: 768px) {
            .nav-menu-ty4k9 {
                flex-direction: column;
                gap: 1rem;
            }
            
            .hero-title-kj9m2 {
                font-size: 2.5rem;
            }
            
            .about-content-wp8k5 {
                grid-template-columns: 1fr;
            }
            
            .nav-wrapper-qw7r3 {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body class="main-container-fx9k2">
    <header class="header-nav-zx8m4">
        <nav class="nav-wrapper-qw7r3">
            <div class="logo-section-bv5n8">🌸 FitqxHub Florist</div>
            <ul class="nav-menu-ty4k9">
                <li class="nav-item-pl6x2"><a href="#services-anchor-mk7">Services</a></li>
                <li class="nav-item-pl6x2"><a href="#about-anchor-nx4">About</a></li>
                <li class="nav-item-pl6x2"><a href="#history-anchor-qw8">History</a></li>
                <li class="nav-item-pl6x2"><a href="#specialties-anchor-rt5">Specialties</a></li>
                <li class="nav-item-pl6x2"><a href="#process-anchor-yu9">Process</a></li>
                <li class="nav-item-pl6x2"><a href="#reviews-anchor-io2">Reviews</a></li>
                <li class="nav-item-pl6x2"><a href="#care-anchor-as7">Care Tips</a></li>
                <li class="nav-item-pl6x2"><a href="#" onclick="openModal('privacy-modal-zx9k4')">Privacy</a></li>
                <li class="nav-item-pl6x2"><a href="#" onclick="openModal('terms-modal-cv8m2')">Terms</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero-banner-mn8v7">
        <div class="hero-content-ds3f1">
            <h1 class="hero-title-kj9m2">Beautiful Flowers for Every Moment</h1>
            <p class="hero-subtitle-lp4x8">Creating stunning floral arrangements that bring joy and elegance to your special occasions</p>
            <a href="#services-anchor-mk7" class="cta-button-rw7n5">Explore Our Flowers</a>
        </div>
    </section>

    <section id="services-anchor-mk7" class="services-section-gh8k4">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">Our Floral Services</h2>
            <div class="services-grid-nx4p8">
                <div class="service-card-ht9w3">
                    <div class="service-icon-mk7r2">💐</div>
                    <h3>Wedding Arrangements</h3>
                    <p>Breathtaking bridal bouquets, centerpieces, and ceremony decorations that make your special day unforgettable with fresh seasonal blooms.</p>
                </div>
                <div class="service-card-ht9w3">
                    <div class="service-icon-mk7r2">🎂</div>
                    <h3>Birthday Bouquets</h3>
                    <p>Vibrant and cheerful flower arrangements perfect for celebrating another year of life with colorful roses, lilies, and mixed seasonal flowers.</p>
                </div>
                <div class="service-card-ht9w3">
                    <div class="service-icon-mk7r2">🏢</div>
                    <h3>Corporate Events</h3>
                    <p>Professional floral designs for business events, office spaces, and corporate celebrations that create welcoming and impressive environments.</p>
                </div>
                <div class="service-card-ht9w3">
                    <div class="service-icon-mk7r2">🚚</div>
                    <h3>Same-Day Delivery</h3>
                    <p>Fast and reliable flower delivery service throughout the city, ensuring your fresh arrangements arrive on time and in perfect condition.</p>
                </div>
                <div class="service-card-ht9w3">
                    <div class="service-icon-mk7r2">🌹</div>
                    <h3>Sympathy Flowers</h3>
                    <p>Thoughtful and respectful floral tributes that express condolences and provide comfort during difficult times with elegant white and soft-colored blooms.</p>
                </div>
                <div class="service-card-ht9w3">
                    <div class="service-icon-mk7r2">🎨</div>
                    <h3>Custom Designs</h3>
                    <p>Personalized floral creations tailored to your specific vision, color preferences, and occasion requirements with artistic flair and attention to detail.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about-anchor-nx4" class="about-section-fy6n1">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">About FitqxHub Florist</h2>
            <div class="about-content-wp8k5">
                <div class="about-text-zr4m7">
                    <p>At FitqxHub Florist, we believe that flowers have the power to transform moments into memories. Our passionate team of skilled florists combines traditional techniques with contemporary design to create stunning arrangements that speak to the heart.</p>
                    
                    <p>We source our flowers from trusted local growers and international suppliers, ensuring that every bloom meets our high standards for freshness, quality, and beauty. From intimate gatherings to grand celebrations, we craft each arrangement with meticulous attention to detail.</p>
                    
                    <p>Our commitment extends beyond creating beautiful flowers. We strive to provide exceptional customer service, timely delivery, and personalized attention to make every floral experience memorable and meaningful for our valued clients.</p>
                </div>
                <div class="about-image-container-bx9p3">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Professional florist arranging beautiful flowers" width="400" height="300">
                </div>
            </div>
        </div>
    </section>

    <section id="history-anchor-qw8" class="history-section-jk5w8">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">Our Journey Through Time</h2>
            <div class="timeline-container-mv3x9">
                <div class="timeline-item-qr7k2">
                    <div class="timeline-year-nt8m4">2018</div>
                    <div>
                        <h3>The Beginning</h3>
                        <p>FitqxHub Florist opened its doors as a small neighborhood flower shop with a dream to bring fresh, beautiful flowers to the community. Started with just two employees and a passion for floral artistry.</p>
                    </div>
                </div>
                <div class="timeline-item-qr7k2">
                    <div class="timeline-year-nt8m4">2019</div>
                    <div>
                        <h3>Growing Roots</h3>
                        <p>Expanded our team to include three certified florists and launched our wedding service division. Completed over 50 wedding ceremonies and established partnerships with local event planners.</p>
                    </div>
                </div>
                <div class="timeline-item-qr7k2">
                    <div class="timeline-year-nt8m4">2021</div>
                    <div>
                        <h3>Digital Bloom</h3>
                        <p>Launched our online ordering system and same-day delivery service. Adapted to changing times by offering contactless delivery and virtual floral consultations during challenging periods.</p>
                    </div>
                </div>
                <div class="timeline-item-qr7k2">
                    <div class="timeline-year-nt8m4">2023</div>
                    <div>
                        <h3>Community Focus</h3>
                        <p>Became the preferred florist for three major hotels and numerous local businesses. Introduced our flower care workshop series and established a scholarship program for aspiring florists.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="specialties-anchor-rt5" class="specialties-section-lw9r5">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">Our Floral Specialties</h2>
            <div class="specialties-grid-px4n7">
                <div class="specialty-card-hm6k8">
                    <h3>🌺 Tropical Arrangements</h3>
                    <p>Exotic birds of paradise, orchids, and tropical foliage that bring a taste of paradise to any setting with vibrant colors and unique textures.</p>
                </div>
                <div class="specialty-card-hm6k8">
                    <h3>🌿 Seasonal Collections</h3>
                    <p>Fresh seasonal flowers that celebrate the beauty of each time of year, from spring tulips to autumn chrysanthemums and winter evergreens.</p>
                </div>
                <div class="specialty-card-hm6k8">
                    <h3>🎋 Modern Minimalist</h3>
                    <p>Clean, contemporary designs featuring carefully selected blooms with elegant simplicity and sophisticated color palettes for modern spaces.</p>
                </div>
                <div class="specialty-card-hm6k8">
                    <h3>🌸 Garden Style</h3>
                    <p>Natural, organic arrangements that capture the wild beauty of English gardens with mixed textures, flowing lines, and abundant greenery.</p>
                </div>
                <div class="specialty-card-hm6k8">
                    <h3>🏺 Vintage Romance</h3>
                    <p>Classic romantic designs featuring soft pastels, delicate roses, peonies, and lace-like baby's breath for timeless elegance and charm.</p>
                </div>
                <div class="specialty-card-hm6k8">
                    <h3>🌻 Rustic Country</h3>
                    <p>Charming countryside-inspired arrangements with sunflowers, wildflowers, and natural elements perfect for barn weddings and casual celebrations.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="process-anchor-yu9" class="process-section-dn3w9">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">Our Design Process</h2>
            <div class="process-steps-kv7m2">
                <div class="process-step-ry8x4">
                    <div class="step-number-qj5n6">1</div>
                    <h3>Consultation</h3>
                    <p>We listen to your vision, understand your preferences, and discuss the occasion to create the perfect floral concept tailored to your needs.</p>
                </div>
                <div class="process-step-ry8x4">
                    <div class="step-number-qj5n6">2</div>
                    <h3>Design Planning</h3>
                    <p>Our expert florists sketch initial concepts, select appropriate flowers, and plan the color scheme and style that matches your requirements.</p>
                </div>
                <div class="process-step-ry8x4">
                    <div class="step-number-qj5n6">3</div>
                    <h3>Fresh Selection</h3>
                    <p>We carefully choose the freshest, highest-quality flowers from our trusted suppliers, ensuring each bloom meets our strict standards.</p>
                </div>
                <div class="process-step-ry8x4">
                    <div class="step-number-qj5n6">4</div>
                    <h3>Artistic Creation</h3>
                    <p>Our skilled florists craft your arrangement with precision and artistry, paying attention to every detail from stem placement to final touches.</p>
                </div>
                <div class="process-step-ry8x4">
                    <div class="step-number-qj5n6">5</div>
                    <h3>Quality Check</h3>
                    <p>Each arrangement undergoes thorough quality inspection to ensure it meets our high standards before being prepared for delivery or pickup.</p>
                </div>
                <div class="process-step-ry8x4">
                    <div class="step-number-qj5n6">6</div>
                    <h3>Timely Delivery</h3>
                    <p>We ensure your flowers arrive fresh and beautiful at the perfect time, with careful handling and professional presentation throughout delivery.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="reviews-anchor-io2" class="reviews-section-bt9k7">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">What Our Customers Say</h2>
            <div class="reviews-grid-mw4x8">
                <div class="review-card-fp6n3">
                    <div class="stars-rating-nz7w4">⭐⭐⭐⭐⭐</div>
                    <p>"The wedding bouquet was absolutely stunning! Every detail was perfect, and the flowers stayed fresh throughout the entire day. The team at FitqxHub truly understood our vision."</p>
                    <div class="reviewer-name-kx8m5">- Sarah Mitchell</div>
                </div>
                <div class="review-card-fp6n3">
                    <div class="stars-rating-nz7w4">⭐⭐⭐⭐⭐</div>
                    <p>"I've been ordering from FitqxHub for my office events for two years now. Their arrangements always impress our clients, and the delivery is consistently reliable and professional."</p>
                    <div class="reviewer-name-kx8m5">- Michael Chen</div>
                </div>
                <div class="review-card-fp6n3">
                    <div class="stars-rating-nz7w4">⭐⭐⭐⭐⭐</div>
                    <p>"The sympathy arrangement was beautiful and tasteful. During a difficult time, their compassionate service and gorgeous flowers provided comfort to our family."</p>
                    <div class="reviewer-name-kx8m5">- Jennifer Rodriguez</div>
                </div>
                <div class="review-card-fp6n3">
                    <div class="stars-rating-nz7w4">⭐⭐⭐⭐⭐</div>
                    <p>"Amazing custom design for my mother's 80th birthday! They incorporated her favorite colors and flowers perfectly. The arrangement was the highlight of the celebration."</p>
                    <div class="reviewer-name-kx8m5">- David Thompson</div>
                </div>
                <div class="review-card-fp6n3">
                    <div class="stars-rating-nz7w4">⭐⭐⭐⭐⭐</div>
                    <p>"Same-day delivery saved my anniversary! The roses were fresh and beautiful, and my wife was thrilled. FitqxHub definitely exceeded my expectations with their service."</p>
                    <div class="reviewer-name-kx8m5">- Robert Johnson</div>
                </div>
                <div class="review-card-fp6n3">
                    <div class="stars-rating-nz7w4">⭐⭐⭐⭐⭐</div>
                    <p>"The corporate event arrangements were sophisticated and elegant. They perfectly matched our company's aesthetic and received numerous compliments from attendees."</p>
                    <div class="reviewer-name-kx8m5">- Amanda Foster</div>
                </div>
            </div>
        </div>
    </section>

    <section id="care-anchor-as7" class="care-tips-section-vq5k9">
        <div class="section-container-vb2m9">
            <h2 class="section-title-qz5x7">Flower Care Tips</h2>
            <div class="tips-grid-jr3x7">
                <div class="tip-card-bw8n2">
                    <h3>💧 Proper Hydration</h3>
                    <p>Change the water every 2-3 days and trim stems at an angle under running water. Use clean, room temperature water and add flower food to extend bloom life.</p>
                </div>
                <div class="tip-card-bw8n2">
                    <h3>✂️ Regular Trimming</h3>
                    <p>Cut stems diagonally every few days to improve water absorption. Remove any leaves below the waterline to prevent bacterial growth and keep water clean.</p>
                </div>
                <div class="tip-card-bw8n2">
                    <h3>🌡️ Temperature Control</h3>
                    <p>Keep flowers away from direct sunlight, heating vents, and drafts. Cool temperatures help preserve freshness and extend the life of your arrangements.</p>
                </div>
                <div class="tip-card-bw8n2">
                    <h3>🧹 Clean Environment</h3>
                    <p>Use a clean vase and wash it thoroughly between uses. Remove wilted flowers and leaves promptly to prevent affecting healthy blooms in the arrangement.</p>
                </div>
                <div class="tip-card-bw8n2">
                    <h3>🍯 Natural Preservatives</h3>
                    <p>Add a teaspoon of sugar or a few drops of bleach to the water to nourish flowers and prevent bacterial growth. Commercial flower food works best for longevity.</p>
                </div>
                <div class="tip-card-bw8n2">
                    <h3>📍 Optimal Placement</h3>
                    <p>Display arrangements in areas with good air circulation but away from direct heat sources. A cool, bright location will help maintain flower freshness longer.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-section-hy4m8">
        <div class="footer-content-zk9x5">
            <div class="footer-column-pv7n4">
                <h3>Contact Information</h3>
                <div class="contact-info-qm8k6">
                    <p>📍 1247 Blossom Street, Garden District</p>
                    <p>📧 hello@fitqxhub.com</p>
                    <p>📱 <a href="tel:+15559876543">(555) 987-6543</a></p>
                                        <p>🕒 Mon-Sat: 8:00 AM - 7:00 PM</p>
                    <p>🕒 Sunday: 10:00 AM - 5:00 PM</p>
                </div>
            </div>
            <div class="footer-column-pv7n4">
                <h3>Quick Links</h3>
                <ul style="list-style: none;">
                    <li><a href="#services-anchor-mk7" style="color: white; text-decoration: none;">Our Services</a></li>
                    <li><a href="#about-anchor-nx4" style="color: white; text-decoration: none;">About Us</a></li>
                    <li><a href="#specialties-anchor-rt5" style="color: white; text-decoration: none;">Specialties</a></li>
                    <li><a href="#care-anchor-as7" style="color: white; text-decoration: none;">Care Tips</a></li>
                    <li><a href="#reviews-anchor-io2" style="color: white; text-decoration: none;">Reviews</a></li>
                </ul>
            </div>
            <div class="footer-column-pv7n4">
                <h3>Service Areas</h3>
                <p>We proudly serve the entire metropolitan area including downtown, suburbs, and surrounding communities with reliable flower delivery.</p>
                <p>Emergency and same-day delivery available for urgent floral needs within our service radius.</p>
            </div>
            <div class="footer-column-pv7n4">
                <h3>Follow Our Blooms</h3>
                <p>Stay updated with our latest floral creations, seasonal collections, and special offers through our social media channels.</p>
                <p>Join our community of flower enthusiasts and get inspired by daily floral artistry.</p>
            </div>
        </div>
        <div class="footer-bottom-rx3w7">
            <p>© 2024 FitqxHub Florist. All rights reserved. | <a href="#" onclick="openModal('privacy-modal-zx9k4')" style="color: #f39c12;">Privacy Policy</a> | <a href="#" onclick="openModal('terms-modal-cv8m2')" style="color: #f39c12;">Terms of Service</a></p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacy-modal-zx9k4" class="modal-overlay-kn5m9">
        <div class="modal-content-tw7x4">
            <button class="modal-close-bq8n5" onclick="closeModal('privacy-modal-zx9k4')">×</button>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>At FitqxHub Florist, we collect information you provide directly to us, such as when you place an order, create an account, or contact us for customer service. This may include your name, email address, phone number, delivery address, and payment information.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to process and fulfill your orders, communicate with you about your purchases, provide customer service, send you marketing communications (with your consent), and improve our services.</p>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy. We may share your information with service providers who assist us in operating our business, conducting transactions, or servicing you.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Cookies and Tracking</h3>
            <p>Our website may use cookies and similar tracking technologies to enhance your browsing experience, analyze site traffic, and understand where our visitors are coming from.</p>
            
            <h3>Your Rights</h3>
            <p>You have the right to access, update, or delete your personal information. You may also opt out of receiving marketing communications from us at any time.</p>
            
            <h3>Contact Us</h3>
            <p>If you have any questions about this Privacy Policy, please contact us at hello@fitqxhub.com or call (555) 987-6543.</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="terms-modal-cv8m2" class="modal-overlay-kn5m9">
        <div class="modal-content-tw7x4">
            <button class="modal-close-bq8n5" onclick="closeModal('terms-modal-cv8m2')">×</button>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By accessing and using FitqxHub Florist services, you accept and agree to be bound by the terms and provision of this agreement.</p>
            
            <h3>Services Description</h3>
            <p>FitqxHub Florist provides fresh flower arrangements, bouquets, and floral design services for various occasions including weddings, birthdays, corporate events, and other special celebrations.</p>
            
            <h3>Ordering and Payment</h3>
            <p>All orders are subject to acceptance and availability. Prices are subject to change without notice. Payment is required at the time of order placement. We accept major credit cards and other approved payment methods.</p>
            
            <h3>Delivery Policy</h3>
            <p>We strive to deliver all orders on the requested date and time. However, delivery times are estimates and may be affected by weather conditions, traffic, or other unforeseen circumstances. Same-day delivery is available for orders placed before 2:00 PM.</p>
            
            <h3>Product Quality</h3>
            <p>We guarantee the freshness and quality of our flowers at the time of delivery. Due to the natural nature of flowers, some variation in color and appearance may occur. We reserve the right to make substitutions of equal or greater value when necessary.</p>
            
            <h3>Cancellation and Refunds</h3>
            <p>Orders may be cancelled up to 24 hours before the scheduled delivery date for a full refund. Cancellations made less than 24 hours before delivery may be subject to a cancellation fee.</p>
            
            <h3>Limitation of Liability</h3>
            <p>FitqxHub Florist's liability shall not exceed the purchase price of the product. We are not responsible for any indirect, incidental, or consequential damages.</p>
            
            <h3>Contact Information</h3>
            <p>For questions regarding these terms, please contact us at hello@fitqxhub.com or call (555) 987-6543.</p>
        </div>
    </div>

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.modal-overlay-kn5m9');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add scroll effect to header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header-nav-zx8m4');
            if (window.scrollY > 100) {
                header.style.background = 'linear-gradient(135deg, rgba(39, 174, 96, 0.95), rgba(46, 204, 113, 0.95))';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.background = 'linear-gradient(135deg, #27ae60, #2ecc71)';
                header.style.backdropFilter = 'none';
            }
        });

        // Add animation to service cards on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe service cards and other animated elements
        document.querySelectorAll('.service-card-ht9w3, .review-card-fp6n3, .tip-card-bw8n2').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });

        // Add hover effects to CTA button
        const ctaButton = document.querySelector('.cta-button-rw7n5');
        if (ctaButton) {
            ctaButton.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 10px 25px rgba(243, 156, 18, 0.3)';
            });
            
            ctaButton.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'none';
            });
        }

        // Add counter animation for timeline years
        function animateCounters() {
            const timelineYears = document.querySelectorAll('.timeline-year-nt8m4');
            timelineYears.forEach(year => {
                const targetYear = parseInt(year.textContent);
                let currentYear = targetYear - 5;
                const increment = () => {
                    if (currentYear < targetYear) {
                        currentYear++;
                        year.textContent = currentYear;
                        setTimeout(increment, 50);
                    }
                };
                
                const yearObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            increment();
                            yearObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });
                
                yearObserver.observe(year);
            });
        }

        // Initialize counter animation
        animateCounters();

        // Add parallax effect to hero section
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('.hero-banner-mn8v7');
            if (hero) {
                hero.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });

        // Add typing effect to hero title
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.innerHTML = '';
            function type() {
                if (i < text.length) {
                    element.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }
            type();
        }

        // Initialize typing effect after page load
        window.addEventListener('load', function() {
            setTimeout(() => {
                const heroTitle = document.querySelector('.hero-title-kj9m2');
                if (heroTitle) {
                    const originalText = heroTitle.textContent;
                    typeWriter(heroTitle, originalText, 80);
                }
            }, 500);
        });
    </script>
</body>
</html>

