# PHP All-in-One Video Downloader

## Overview
A comprehensive video downloader web application built in PHP that supports downloading videos from over 70 popular platforms including YouTube, TikTok, Facebook, Instagram, Twitter, and many more social media and video hosting sites.

## Recent Changes
- **2025-09-14**: Imported GitHub project and set up Replit environment
- **2025-09-14**: Configured PHP 8.2 environment and updated application URL for Replit domain
- **2025-09-14**: Set up workflow to serve application on port 5000

## Project Architecture
- **Frontend**: HTML/CSS/JavaScript with Bootstrap framework
- **Backend**: PHP with modular service architecture
- **Main Entry**: `index.php` - serves the web interface
- **API Endpoint**: `services/downloader_api.php` - handles video download requests
- **Services**: Individual PHP files for each platform (70+ supported sites)
- **Configuration**: `init.php` - contains app settings and URLs

## Key Features
- Support for 70+ video platforms
- Clean web interface with platform logos
- AJAX-based video processing
- Modular architecture for easy platform additions
- Direct download links generation
- Test URLs provided for each platform

## Supported Platforms
YouTube, Facebook, TikTok, Instagram, Twitter, Vimeo, Dailymotion, Reddit, Pinterest, LinkedIn, Bandcamp, Imgur, Flickr, and 50+ more platforms.

## Current State
- ✅ PHP 8.2 environment configured
- ✅ Application running on port 5000
- ✅ All resources loading correctly
- ✅ Frontend interface functional
- ⏳ Deployment configuration pending

## Technical Details
- Uses PHP's built-in server for development
- Implements cURL for video URL extraction
- Bootstrap for responsive design
- jQuery for AJAX functionality
- Composer autoloader for YouTube downloader library