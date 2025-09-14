<?php


        $AppName="Total Video Downloader";
        $AppHeading="Best Free HD fast video downloader ";
        
        // Dynamic URL generation for any environment
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:5000';
        $AppURL = $protocol . '://' . $host;
        
        $ShowTestLinks=true;

?>