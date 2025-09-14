<?php

function downloadfacebook($url) {
    try {
        // Simple Facebook video extractor
        $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERAGENT, $userAgent);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $html) {
            // Look for video URLs in the HTML
            preg_match_all('/(?:sd_src|hd_src):"([^"]+)"/', $html, $matches);
            
            if (!empty($matches[1])) {
                $videoUrl = str_replace('\/', '/', $matches[1][0]);
                
                echo '<div class="download-result">
                        <h3>✅ Facebook Video Ready!</h3>
                        <p>Video extracted successfully from Facebook.</p>
                        <div class="download-links">
                            <a href="' . htmlspecialchars($videoUrl) . '" target="_blank" class="download-link">
                                📥 Download Video
                            </a>
                        </div>
                      </div>';
            } else {
                echo '<div style="color: orange; text-align: center;">
                        <h3>⚠️ Facebook Video Processing</h3>
                        <p>Due to Facebook\'s privacy settings and changing structure, some videos may not be directly downloadable.</p>
                        <p>Try:</p>
                        <ul style="text-align: left; display: inline-block;">
                            <li>Making sure the video is public</li>
                            <li>Using the direct video link</li>
                            <li>Checking if the video allows downloads</li>
                        </ul>
                      </div>';
            }
        } else {
            echo '<div style="color: red; text-align: center;">Unable to access Facebook video. Please check the URL and try again.</div>';
        }
    } catch (Exception $e) {
        error_log('Facebook download error: ' . $e->getMessage() . ' for URL: ' . $url);
        echo '<div style="color: red; text-align: center;">
                <h3>⚠️ Processing Error</h3>
                <p>Unable to process this Facebook video. Please try again later.</p>
              </div>';
    }
}

?>