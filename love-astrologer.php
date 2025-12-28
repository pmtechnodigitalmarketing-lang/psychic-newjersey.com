<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<?php
	include('header.php');
	?>
		
	<!-- service section about matter -->
<section style="padding:30px 0px; background: linear-gradient(135deg, #f9f0ff 0%, #f0e6ff 100%);">
		<div class="container-fluid">
			<div class="container">
				<div class="row">
					<div class="col-md-8 col-sm-8 col-xs-12">
						
						<div class="service-abt-matter" style="background:#fff9ff; padding:25px; border-radius:10px; margin-top:20px; 
                            position: relative;
                            overflow: hidden;
                            box-shadow: 0 4px 15px rgba(156, 39, 176, 0.15);">
                            
                            <!-- Animated Border -->
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; 
                                border-radius: 10px;
                                padding: 5px;
                                background: linear-gradient(90deg, #9c27b0, #ff9800, #e91e63, #9c27b0);
                                background-size: 300% 100%;
                                animation: borderFlow 6s linear infinite;
                                z-index: 0;
                                mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                mask-composite: exclude;
                                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                -webkit-mask-composite: xor;">
                            </div>
                            
                            <!-- Content -->
                            <div style="position: relative; z-index: 1;">
                                <div class="service-abt-heading text-center" style="background:linear-gradient(to right, #7b1fa2, #9c27b0); color:white; padding:20px; border-radius:10px; box-shadow:0px 4px 8px rgba(0, 0, 0, 0.2);">
                                    <h2 style="font-size:36px; font-weight:bold; text-transform:uppercase; letter-spacing:2px; margin:0; text-shadow: 1px 1px 3px rgba(0,0,0,0.3);">Love Astrology</h2>
                                </div>
                                <p align="justify" style="font-size:18px; color:#4a148c; line-height:1.6;">
                                    Love and relationships are deeply connected to the cosmos. Astrologer Jaganath, a renowned love astrologer in the USA, offers guidance through the wisdom of celestial influences. Whether you're facing heartbreak, looking for your soulmate, or seeking harmony in your current relationship, astrology provides insights into your romantic destiny.
                                </p>
                                <div class="text-center" style="margin-top:20px;">
                                    <img src="./images/PJ4.jpg"  alt="Love Astrology" class="astro-image" style="width: 600px; height: 600px; border-radius:10px; box-shadow:0px 4px 15px rgba(156, 39, 176, 0.3); border:3px solid #e1bee7;">
                                </div>
                                <p align="justify" style="font-size:18px; color:#4a148c; margin-top:20px; line-height:1.6;">
                                    Astrologer Jaganath's powerful remedies, mantras, and astrological techniques can help resolve love-related problems, rekindle lost love, and remove obstacles in relationships. Get the clarity and assurance you need to navigate love with confidence!
                                </p>
                            </div>
						</div>
					</div>
                    <br>
					<div class="col-md-4 col-sm-4 col-xs-12">
						<div class="love-astrology-insights" style="background:#f3e5f5; padding:20px; border-radius:10px; 
                            position: relative;
                            overflow: hidden;
                            box-shadow:0px 4px 15px rgba(156, 39, 176, 0.15);">
                            
                            <!-- Animated Border -->
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; 
                                border-radius: 10px;
                                padding: 5px;
                                background: linear-gradient(90deg, #ff9800, #e91e63, #9c27b0, #ff9800);
                                background-size: 300% 100%;
                                animation: borderFlow 6s linear infinite reverse;
                                z-index: 0;
                                mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                mask-composite: exclude;
                                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                                -webkit-mask-composite: xor;">
                            </div>
                            
                            <!-- Content -->
                            <div style="position: relative; z-index: 1;">
                                <h3 style="text-align:center; color:#7b1fa2; font-weight:bold; padding:15px; background:linear-gradient(to right, #e1bee7, #ce93d8); border-radius:10px; text-shadow: 1px 1px 2px rgba(0,0,0,0.1);">Love Astrology Insights</h3>
                                <div style="padding:15px; background:white; border-radius:10px; margin-top:15px; border:1px solid #e1bee7;">
                                    <p style="font-size:16px; color:#4a148c; margin-bottom:10px; line-height:1.5;"><i class="fas fa-heart" style="color:#e91e63; margin-right:8px;"></i><strong>Find Your Soulmate:</strong> Discover the cosmic connections that lead to lasting love.</p>
                                    <p style="font-size:16px; color:#4a148c; margin-bottom:10px; line-height:1.5;"><i class="fas fa-star" style="color:#ff9800; margin-right:8px;"></i><strong>Compatibility Readings:</strong> Learn how your zodiac signs influence your relationship.</p>
                                    <p style="font-size:16px; color:#4a148c; margin-bottom:10px; line-height:1.5;"><i class="fas fa-magic" style="color:#9c27b0; margin-right:8px;"></i><strong>Love Problem Solutions:</strong> Overcome misunderstandings and rekindle lost love.</p>
                                    <p style="font-size:16px; color:#4a148c; line-height:1.5;"><i class="fas fa-moon" style="color:#673ab7; margin-right:8px;"></i><strong>Astrological Remedies:</strong> Unlock powerful mantras and rituals for love success.</p>
                                </div>
                            </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

    <style>
        @media (max-width: 768px) {
            .col-xs-12 {
                margin-bottom: 20px;
            }
        }
        @media (min-width: 769px) {
            .astro-image {
                max-width: 100%;
            }
        }
        
        /* Moving border animation */
        @keyframes borderFlow {
            0% {
                background-position: 0% 50%;
            }
            100% {
                background-position: 300% 50%;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<?php
	include('testimonials.php');
	?>
	
	<?php
	include('footer.php');
	?>
</html>