<?php

function downloadyoutube($url) {
    try {
        include_once(__DIR__ . '/vendor/autoload.php');
        
        $downloader = new \YouTube\YouTubeDownloader();
        $downloadOptions = $downloader->getDownloadLinks($url, 'mp4');
        
        if ($downloadOptions && count($downloadOptions) > 0) {
            $result = new ResultModel();
            $result->Status = "Success";
            
            foreach ($downloadOptions as $option) {
                $videoResult = new stdClass();
                $videoResult->Title = $option['title'] ?? 'YouTube Video';
                $videoResult->Thumbnail = $option['thumbnail'] ?? '';
                $videoResult->Url = $option['url'];
                $videoResult->Quality = $option['quality'] ?? 'Unknown';
                $videoResult->Format = $option['format'] ?? 'mp4';
                $result->VideoResult[] = $videoResult;
            }
            
            echo '<div class="download-result">
                    <h3>✅ YouTube Video Ready!</h3>
                    <p><strong>Title:</strong> ' . htmlspecialchars($result->VideoResult[0]->Title) . '</p>
                    <div class="download-links">';
            
            foreach ($result->VideoResult as $video) {
                echo '<a href="' . htmlspecialchars($video->Url) . '" target="_blank" class="download-link">
                        📥 Download ' . htmlspecialchars($video->Quality) . ' (' . htmlspecialchars($video->Format) . ')
                      </a>';
            }
            
            echo '</div></div>';
        } else {
            echo '<div style="color: red; text-align: center;">Unable to extract download links from this YouTube video. Please try another video.</div>';
        }
    } catch (Exception $e) {
        echo '<div style="color: red; text-align: center;">Error processing YouTube video: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

?>