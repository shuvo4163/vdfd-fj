<?php
        // Disable error display to users for security
        ini_set('display_errors', 0);
        error_reporting(E_ALL);
        
        $document_root = $_SERVER['DOCUMENT_ROOT'];
        include ($document_root.'/services/Model/ResultModel.php');
        include ($document_root.'/services/Functions/functions.php');
        
        // Include only the 4 supported platform handlers
        include ('facebook.php');
        include ('instagram.php');
        include ('youtube.php');
        include ('tiktok.php');

        $url = $_POST['url'] ?? '';
        
        // Validate URL
        if (empty($url)) {
            echo '<div style="color: red; text-align: center; padding: 20px;">
                    <h3>⚠️ Missing URL</h3>
                    <p>Please provide a valid video URL to download.</p>
                  </div>';
            exit;
        }
        
        // Clean and normalize URL
        $url = trim($url);
        if (!preg_match('/^https?:\/\//', $url)) {
            $url = 'https://' . $url;
        }
        
        // SSRF Protection - Validate allowed domains
        $parsedUrl = parse_url($url);
        if (!$parsedUrl || !isset($parsedUrl['host'])) {
            error_log('Invalid URL format attempted: ' . $url);
            echo '<div style="color: red; text-align: center; padding: 20px;">
                    <h3>⚠️ Invalid URL</h3>
                    <p>Please provide a valid URL format.</p>
                  </div>';
            exit;
        }
        
        // Define allowed domains for security (SSRF protection)
        $allowedDomains = [
            'youtube.com', 'youtu.be', 'm.youtube.com', 'www.youtube.com',
            'instagram.com', 'www.instagram.com', 'm.instagram.com',
            'facebook.com', 'www.facebook.com', 'm.facebook.com', 'fb.com',
            'tiktok.com', 'www.tiktok.com', 'm.tiktok.com', 'vm.tiktok.com', 'vt.tiktok.com'
        ];
        
        $host = strtolower($parsedUrl['host']);
        $isAllowed = false;
        foreach ($allowedDomains as $domain) {
            if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                $isAllowed = true;
                break;
            }
        }
        
        if (!$isAllowed) {
            error_log('Blocked potentially malicious URL: ' . $url . ' from IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            echo '<div style="color: red; text-align: center; padding: 20px;">
                    <h3>🚫 Blocked URL</h3>
                    <p>For security reasons, we only allow downloads from supported platforms.</p>
                  </div>';
            exit;
        }
        
        // Route to appropriate platform handler based on URL
        if (strpos($url, 'facebook.com') !== false || strpos($url, 'fb.com') !== false) {
            downloadfacebook($url);
        }
        else if (strpos($url, 'instagram.com') !== false) {
            downloadInstagram($url);
        }
        else if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
            downloadyoutube($url);
        }
        else if (strpos($url, 'tiktok.com') !== false || strpos($url, 'vm.tiktok.com') !== false) {
            downloadtiktok($url);
        }
        else {
            // Unsupported platform - log the attempt
            error_log('Unsupported URL attempted: ' . $url . ' from IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            echo '<div style="color: red; text-align: center; padding: 20px;">
                    <h3>⚠️ Unsupported Platform</h3>
                    <p>We currently support only:</p>
                    <ul style="text-align: left; display: inline-block;">
                        <li>YouTube (youtube.com, youtu.be)</li>
                        <li>Instagram (instagram.com)</li>
                        <li>Facebook (facebook.com, fb.com)</li>
                        <li>TikTok (tiktok.com)</li>
                    </ul>
                    <p>Please check your URL and try again.</p>
                  </div>';
        }
        
?>