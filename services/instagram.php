<?php

function downloadInstagram($url) {
    try {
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
            // Look for video URLs in Instagram's data
            preg_match('/(?:video_url|video_dash_manifest)":"([^"]+)"/', $html, $matches);
            
            if (!empty($matches[1])) {
                $videoUrl = str_replace('\u0026', '&', $matches[1]);
                $videoUrl = str_replace('\\/', '/', $videoUrl);
                
                echo '<div class="download-result">
                        <h3>✅ Instagram Video Ready!</h3>
                        <p>Reel/Video extracted successfully from Instagram.</p>
                        <div class="download-links">
                            <a href="' . htmlspecialchars($videoUrl) . '" target="_blank" class="download-link">
                                📥 Download Video
                            </a>
                        </div>
                      </div>';
            } else {
                echo '<div style="color: orange; text-align: center;">
                        <h3>⚠️ Instagram Video Processing</h3>
                        <p>Instagram has strict policies for video downloads. Some videos may not be directly downloadable.</p>
                        <p>This could be due to:</p>
                        <ul style="text-align: left; display: inline-block;">
                            <li>Private account content</li>
                            <li>Stories (which expire)</li>
                            <li>Instagram\'s changing structure</li>
                            <li>Copyright protection</li>
                        </ul>
                      </div>';
            }
        } else {
            echo '<div style="color: red; text-align: center;">Unable to access Instagram content. Please check the URL and try again.</div>';
        }
    } catch (Exception $e) {
        error_log('Instagram download error: ' . $e->getMessage() . ' for URL: ' . $url);
        echo '<div style="color: red; text-align: center;">
                <h3>⚠️ Processing Error</h3>
                <p>Unable to process this Instagram video. Please try again later.</p>
              </div>';
    }
}

?>