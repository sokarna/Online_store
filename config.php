<?php
// config.php — put in project root (OnlineStore/config.php)

// Absolute filesystem folder where images are stored:
define('IMAGE_DIR', __DIR__ . '/Public/assets/images/');

// Public URL path for images (used in <img src="...">).
// Adjust '/ONLINESTORE' if your site is served from a different folder name.
define('IMAGE_URL', '/ONLINESTORE/Public/assets/images/');

// Helpers (optional)
function image_url($filename){
    return IMAGE_URL . $filename;
}
function image_path($filename){
    return IMAGE_DIR . $filename;
}
