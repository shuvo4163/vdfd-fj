<?php include 'init.php' ?>
<?php include 'includes/SiteHelper.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Video Downloader - YouTube, Instagram, Facebook, TikTok</title>
    
    <meta name="description" content="Download videos from YouTube, Instagram, Facebook, and TikTok easily. Fast, free, and simple video downloader.">
    <meta name="keywords" content="video downloader, youtube downloader, instagram downloader, facebook downloader, tiktok downloader">
    
    <link rel="canonical" href="<?php echo $AppURL ?? ''; ?>">
    <link rel="shortcut icon" href="styles/img/favicon.ico" />
    
    <!-- Modern CSS -->
    <link rel="stylesheet" href="styles/css/modern.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Scripts -->
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-download"></i> VideoGet
            </div>
            <div class="tagline">
                Download videos from your favorite platforms instantly
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="main-content">
            <!-- Download Section -->
            <div class="download-section">
                <div class="form-container">
                    <form id="linkform">
                        <div class="input-group">
                            <input 
                                type="text" 
                                name="URL" 
                                class="url-input" 
                                placeholder="Paste your video URL here (YouTube, Instagram, Facebook, TikTok)..."
                                required
                            >
                            <button type="submit" class="download-btn">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Loading Animation -->
                <div class="loading">
                    <div class="loading-spinner"></div>
                    <p>Processing your video...</p>
                </div>
                
                <!-- Results -->
                <div class="result"></div>
            </div>

            <!-- Supported Platforms -->
            <div class="platforms-section">
                <h2 class="section-title">Supported Platforms</h2>
                <div class="platforms-grid">
                    <div class="platform-card" data-platform="youtube">
                        <div class="platform-icon">
                            <img src="logos/youtube.webp" alt="YouTube">
                        </div>
                        <div class="platform-name">YouTube</div>
                        <div class="platform-desc">Download videos and audio from the world's largest video platform</div>
                    </div>
                    
                    <div class="platform-card" data-platform="instagram">
                        <div class="platform-icon">
                            <img src="logos/instagram.webp" alt="Instagram">
                        </div>
                        <div class="platform-name">Instagram</div>
                        <div class="platform-desc">Save Reels, IGTV videos, and story content</div>
                    </div>
                    
                    <div class="platform-card" data-platform="facebook">
                        <div class="platform-icon">
                            <img src="logos/Facebook.webp" alt="Facebook">
                        </div>
                        <div class="platform-name">Facebook</div>
                        <div class="platform-desc">Download videos from posts and pages</div>
                    </div>
                    
                    <div class="platform-card" data-platform="tiktok">
                        <div class="platform-icon">
                            <img src="logos/Tiktok.webp" alt="TikTok">
                        </div>
                        <div class="platform-name">TikTok</div>
                        <div class="platform-desc">Save your favorite TikTok videos without watermark</div>
                    </div>
                </div>
            </div>

            <!-- How to Use -->
            <div class="howto-section">
                <h2 class="section-title">How to Download</h2>
                <ul class="howto-list">
                    <li>
                        <span class="step-number">1</span>
                        <span>Copy the video URL from YouTube, Instagram, Facebook, or TikTok</span>
                    </li>
                    <li>
                        <span class="step-number">2</span>
                        <span>Paste the link in the input field above and click Download</span>
                    </li>
                    <li>
                        <span class="step-number">3</span>
                        <span>Wait for processing and get your download link</span>
                    </li>
                    <li>
                        <span class="step-number">4</span>
                        <span>Click the download link to save the video to your device</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="container">
            <p>&copy; 2025 VideoGet. All rights reserved. | 
            <a href="terms.html" style="color: white;">Terms</a> | 
            <a href="privacy.html" style="color: white;">Privacy</a></p>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="js/main.js"></script>
    
    <script>
    // Enhanced UI interactions
    $(document).ready(function(){
        // Platform card clicks
        $('.platform-card').click(function(){
            const platform = $(this).data('platform');
            let sampleUrl = '';
            
            switch(platform) {
                case 'youtube':
                    sampleUrl = 'https://www.youtube.com/watch?v=eAo8gnUCWzE';
                    break;
                case 'instagram':
                    sampleUrl = 'https://www.instagram.com/reel/CErRDiWg2lR/';
                    break;
                case 'facebook':
                    sampleUrl = 'https://www.facebook.com/1080471110/videos/10220133218335617/';
                    break;
                case 'tiktok':
                    sampleUrl = 'https://vm.tiktok.com/vYGJYb/';
                    break;
            }
            
            $('.url-input').val(sampleUrl).focus();
        });
        
        // Enhanced form submission
        $('#linkform').submit(function(e){
            e.preventDefault();
            $('.loading').show();
            $('.result').hide();
            
            // Original form submission logic will be here
            const url = $('.url-input').val().trim();
            if (!url) {
                $('.loading').hide();
                alert('Please enter a valid URL');
                return;
            }
            
            // Submit to API
            $.ajax({
                type: "POST",
                url: 'services/downloader_api.php',
                data: {url: url},
                success: function(response){
                    $('.loading').hide();
                    if(response) {
                        $('.result').html(response).addClass('show').show();
                    }
                },
                error: function(){
                    $('.loading').hide();
                    $('.result').html('<div style="color: red; text-align: center;">Sorry, there was an error processing your request. Please try again.</div>').addClass('show').show();
                }
            });
        });
    });
    </script>
</body>
</html>