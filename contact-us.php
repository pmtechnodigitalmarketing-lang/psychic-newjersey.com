<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <title>Contact Us - Jaganath Astrology</title>
    <?php include('header.php'); ?>
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e6e6ff;
        }
        
        .contact-container {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .contact-form {
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 10px;
            background: rgba(30, 30, 60, 0.8);
            box-shadow: 0 0 20px rgba(138, 43, 226, 0.5);
            text-align: left;
            border: 2px solid #8a2be2;
            animation: glow 3s ease-in-out infinite alternate;
        }
        
        @keyframes glow {
            from {
                box-shadow: 0 0 10px rgba(138, 43, 226, 0.5),
                            0 0 20px rgba(138, 43, 226, 0.3);
                border-color: #8a2be2;
            }
            to {
                box-shadow: 0 0 20px rgba(138, 43, 226, 0.8),
                            0 0 30px rgba(138, 43, 226, 0.5);
                border-color: #9370db;
            }
        }
        
        .contact-form h3 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #d8bfd8;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .contact-form form {
            display: grid;
            gap: 15px;
        }
        
        /* Glowing Yellow Placeholder Styles */
        .contact-form input::-webkit-input-placeholder { /* Chrome/Opera/Safari */
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        .contact-form input::-moz-placeholder { /* Firefox 19+ */
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        .contact-form input:-ms-input-placeholder { /* IE 10+ */
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        .contact-form input:-moz-placeholder { /* Firefox 18- */
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        
        .contact-form textarea::-webkit-input-placeholder {
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        .contact-form textarea::-moz-placeholder {
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        .contact-form textarea:-ms-input-placeholder {
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        .contact-form textarea:-moz-placeholder {
            color: #ffff00;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            opacity: 1;
            animation: placeholderPulse 2s infinite alternate;
        }
        
        @keyframes placeholderPulse {
            from {
                text-shadow: 0 0 5px rgba(255, 255, 0, 0.7);
            }
            to {
                text-shadow: 0 0 10px rgba(255, 255, 0, 0.9), 
                            0 0 20px rgba(255, 255, 0, 0.5);
            }
        }
        
        .contact-form input, 
        .contact-form textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #483d8b;
            border-radius: 6px;
            font-size: 16px;
            background: rgba(20, 20, 40, 0.7);
            color: #e6e6ff;
            transition: all 0.3s ease;
        }
        
        .contact-form input:focus, 
        .contact-form textarea:focus {
            outline: none;
            border-color: #9370db;
            box-shadow: 0 0 10px rgba(147, 112, 219, 0.5);
            background: rgba(30, 30, 60, 0.9);
        }
        
        .contact-form button {
            padding: 14px;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            background: linear-gradient(135deg, #8a2be2 0%, #4b0082 100%);
            color: white;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        
        .contact-form button:hover {
            background: linear-gradient(135deg, #9b30ff 0%, #6a0dad 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(138, 43, 226, 0.4);
        }
        
        .info-content {
            width: 100%;
            max-width: 450px;
            font-size: 16px;
            line-height: 1.7;
            color: #d8bfd8;
            padding: 20px;
            background: rgba(30, 30, 60, 0.5);
            border-radius: 10px;
            border-left: 4px solid #8a2be2;
        }
        
        .info-content h3 {
            font-size: 24px;
            color: #ffff00; /* Yellow color */
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.5);
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .info-content h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #ffff00, transparent);
        }
        
        .info-content p {
            margin-bottom: 15px;
            color: white;
        }
        
        .contact-details {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        
        .contact-details p {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            padding: 10px;
            background: rgba(138, 43, 226, 0.1);
            border-radius: 6px;
            transition: all 0.3s ease;
            color: white;
        }
        
        .contact-details p:hover {
            background: rgba(138, 43, 226, 0.2);
            transform: translateX(5px);
        }
        
        .contact-details i {
            color: #ffff00; /* Yellow color */
            font-size: 24px;
            min-width: 30px;
            text-align: center;
            text-shadow: 0 0 5px rgba(255, 255, 0, 0.5);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .contact-form, .info-content {
                max-width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <section style="padding:70px 0px;">
        <div class="container-fluid">
            <div class="container">
                <div class="row contact-container">
                    <div class="col-md-5 col-sm-5 col-xs-12">
                        <div class="contact-form">
                            <h3>Seek Divine Guidance</h3>
                            <form>
                                <input type="text" placeholder="Your Full Name" required>
                                <input type="email" placeholder="Your Email Address" required>
                                <input type="tel" placeholder="Contact Number" required>
                                <input type="date" placeholder="Date of Birth" required>
                                <textarea placeholder="Your Cosmic Inquiry" rows="5" required></textarea>
                                <button type="submit">
                                    <i class="fas fa-star"></i> Send to the Cosmos
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-5 col-sm-5 col-xs-12">
                        <div class="info-content">
                            <h3>Why Choose Jaganath Astrology?</h3>
                            <p>Discover the ancient wisdom of the stars with our master astrologer. Gain profound insights into your destiny and uncover solutions for love, career, and spiritual growth.</p>
                            <p>Our celestial guidance combines Vedic astrology with powerful remedies to align your life with cosmic energies.</p>
                            <div class="contact-details">
                                <p><i class="fas fa-phone"></i> +1 (551) 344-1971</p>
                                <p><i class="fas fa-map-marker-alt"></i> 825 Newark Ave Floor 1, Jersey City, USA</p>
                                <p><i class="fas fa-calendar-alt"></i> Open: Mon-Sun, 9AM-9PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include('footer.php'); ?>
</body>
</html>