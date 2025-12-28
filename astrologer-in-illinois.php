<!DOCTYPE HTML>
<html lang="de">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best Indian Astrologer in New York</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="script.js" defer></script>
    <style>
        body {
            animation: backgroundAnimation 10s infinite alternate ease-in-out;
            text-align: center;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        @keyframes backgroundAnimation {
            0% { background-color: #1a1a2e; }
            50% { background-color: #16213e; }
            100% { background-color: #0f3460; }
        }

        .animate-text {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1.5s ease-in-out forwards;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn.pulse {
            animation: pulseEffect 2.5s infinite;
			font-size: 1.9rem;
			color: #E83F25;
			background-color: #FFA725;

        }

        @keyframes pulseEffect {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .moving-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 10%, transparent 70%);
            animation: moveBackground 10s infinite linear;
        }

        @keyframes moveBackground {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .content-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .booking-section {
            width: 100%;
            text-align: center;
            margin-bottom: 40px;
        }

        .info-section {
            width: 100%;
            margin-bottom: 40px;
        }
        
        .content-wrapper h2 {
            color: #FF6347;
            margin-bottom: 20px;
        }

        .banner-content h1 {
            color: #FFD700;
            font-size: 3.5rem;
            margin-bottom: 20px;
        }

        .banner-content p {
            color: #98FB98;
            font-size: 2.1rem;
            margin-bottom: 30px;
        }

        .contact-section h2 {
            color: #4B0082;
        }
        
        .content-wrapper p {
            color: white;
            line-height: 1.6;
            font-size: 2.1rem;
        }
        
        .moving-text {
            animation: moveText 5s ease-out forwards;
            white-space: normal;
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }

        @keyframes moveText {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(0);
            }
        }

        .btn {
            display: inline-block;
            background: linear-gradient(45deg, #9c27b0, #e91e63);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        section {
            padding: 60px 20px;
            position: relative;
        }
    </style>
</head>
<body>
    <div class="moving-bg"></div>
    <header>
        <?php include('header.php'); ?>
    </header>
    
    <!-- Main Content Section -->
    <section class="content-wrapper">
        <div class="banner-content">
            <h2 class="animate-text">Psychic Jaganath Ji - Your Trusted Astrologer In illinois</h2>
            <h5 class="animate-text" style="color: whitesmoke;">Expert guidance in Horoscope, Numerology, Vashikaran & more</h5>
            <a href="contact-us.php" class="btn pulse">Get a Consultation</a>
        </div>

        <div class="booking-section animate-text">
            <h3 style="color: #98FB98;">Book an Appointment</h3>
            <p>Schedule your session with Psychic Jaganath Ji today and transform your life!</p>
            <a href="contact-us.php" class="btn pulse">Book Now</a>
        </div>
         
        <div class="info-section animate-text">
            <h3 style="color: #FFD700;">Why Consult Psychic Jaganath Ji?</h3>
            <p class="moving-text">
                With decades of Vedic astrology experience, Psychic Jaganath Ji provides profound insights into love, career, business, and spiritual growth. 
                His unique blend of ancient wisdom and modern techniques offers powerful remedies that create real transformations.
            </p>
        </div>
    </section>
    
    <!-- Contact Section -->
    
    
    <!-- Testimonials -->
    
        <?php include('testimonials.php'); ?>
    
    
    <!-- Footer -->
    
        <?php include('footer.php'); ?>
    
</body>
</html>