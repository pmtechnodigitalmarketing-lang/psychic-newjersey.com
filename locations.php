<section style="padding: 60px 0; background: linear-gradient(135deg, #2c3e50, #34495e); color: #ecf0f1;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 style="color: #ecf0f1; font-weight: bold;">Frequently Asked Questions</h2>
        </div>
        <div class="row align-items-center">
            <!-- FAQ Section -->
            <div class="col-lg-7 col-md-12">
                <div class="faq-wrapper">
                    <div class="faq-box">
                        <h4 class="faq-question">How do astrologers help?</h4>
                        <p class="faq-answer">Astrologers offer valuable support by providing wisdom and direction to those in search of clarity or guidance...</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="faq-question">How astrology works in human life?</h4>
                        <p class="faq-answer">Astrology is a system of belief that posits a relationship between the positions and movements of celestial bodies...</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="faq-question">Can astrology predict marriage?</h4>
                        <p class="faq-answer">Marriage predictions in astrology involve analyzing a person's birth chart...</p>
                    </div>
                    <div class="faq-box">
                        <h4 class="faq-question">How accurate are Psychic Jaganath's readings?</h4>
                        <p class="faq-answer">The accuracy of any psychic Jaganath's reading can vary based on several factors...</p>
                    </div>
                </div>
            </div>
            <br>
            <!-- Rotating Image Section -->
            <div class="col-lg-5 col-md-12 text-center">
                <div class="rotating-image-container">
                    <img src="./images/pjch.png" alt="Astrology FAQ" class="rotating-image">
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.rotating-image-container {
    display: inline-block;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    overflow: hidden;
    border: 6px solid #e67e22;
    animation: rotate 10s linear infinite;
}

.rotating-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

@media (max-width: 768px) {
    .rotating-image-container {
        width: 300px;
        height: 300px;
    }
}

.faq-wrapper {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.faq-box {
    background: #34495e;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
    position: relative;
    border: 3px solid transparent;
    animation: border-animation 2s infinite alternate;
    color: #ecf0f1;
}

@keyframes border-animation {
    0% { border-color: #e67e22; }
    50% { border-color: #d35400; }
    100% { border-color: #e67e22; }
}

.faq-question {
    font-size: 18px;
    font-weight: bold;
    color: #f39c12;
    margin-bottom: 5px;
}
.faq-answer {
    font-size: 16px;
    color: #ecf0f1;
}
</style>