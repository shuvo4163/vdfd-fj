<?php

function downloadtiktok($url) {
    try {
        $userAgent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36';
        
        // Handle short TikTok URLs
        if (strpos($url, 'vm.tiktok.com') !== false || strpos($url, 'vt.tiktok.com') !== false) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_USERAGENT, $userAgent);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            
            curl_exec($ch);
            $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
            curl_close($ch);
            
            if ($finalUrl) {
                $url = $finalUrl;
            }
        }
        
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
            // Look for TikTok video data
            preg_match('/(?:playAddr|downloadAddr)":"([^"]+)"/', $html, $matches);
            
            if (!empty($matches[1])) {
                $videoUrl = str_replace('\\/', '/', $matches[1]);
                
                echo '<div class="download-result">
                        <h3>✅ TikTok Video Ready!</h3>
                        <p>TikTok video extracted successfully (without watermark when possible).</p>
                        <div class="download-links">
                            <a href="' . htmlspecialchars($videoUrl) . '" target="_blank" class="download-link">
                                📥 Download Video
                            </a>
                        </div>
                      </div>';
            } else {
                echo '<div style="color: orange; text-align: center;">
                        <h3>⚠️ TikTok Video Processing</h3>
                        <p>TikTok frequently updates their video protection. Some videos may not be directly downloadable.</p>
                        <p>This could be due to:</p>
                        <ul style="text-align: left; display: inline-block;">
                            <li>Regional restrictions</li>
                            <li>Privacy settings</li>
                            <li>TikTok\'s changing structure</li>
                            <li>Age-restricted content</li>
                        </ul>
                      </div>';
            }
        } else {
            echo '<div style="color: red; text-align: center;">Unable to access TikTok video. Please check the URL and try again.</div>';
        }
    } catch (Exception $e) {
        error_log('TikTok download error: ' . $e->getMessage() . ' for URL: ' . $url);
        echo '<div style="color: red; text-align: center;">
                <h3>⚠️ Processing Error</h3>
                <p>Unable to process this TikTok video. Please try again later.</p>
              </div>';
    }
}

?>