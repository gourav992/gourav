<?php
// Loop Request Sender
// Sends requests to https://sales-india.shop/mxmail/incoming.php every 6 seconds indefinitely

// Configure target URL and interval
$targetUrl = 'https://sales-india.shop/mxmail/incoming.php';
$intervalSeconds = 6;

// Display start information
echo "Starting request loop to: $targetUrl\n";
echo "Requests will be sent every $intervalSeconds seconds\n";
echo "Press Ctrl+C to stop the script\n\n";

// Infinite loop with error handling
while (true) {
    try {
        // Initialize cURL session
        $ch = curl_init();
        
        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $targetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15); // Request timeout in seconds
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Disable for testing, enable in production
        
        // Execute request and get response
        $startTime = microtime(true);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        $endTime = microtime(true);
        
        // Close cURL session
        curl_close($ch);
        
        // Calculate request duration
        $duration = round(($endTime - $startTime) * 1000, 2); // in milliseconds
        
        // Display result
        $timestamp = date('Y-m-d H:i:s');
        if ($httpCode >= 200 && $httpCode < 300) {
            echo "[$timestamp] Success: HTTP $httpCode ($duration ms)\n";
        } else {
            echo "[$timestamp] ERROR: HTTP $httpCode ($duration ms) - $error\n";
        }
    } catch (Exception $e) {
        // Handle any exceptions
        $timestamp = date('Y-m-d H:i:s');
        echo "[$timestamp] EXCEPTION: " . $e->getMessage() . "\n";
    }
    
    // Sleep for the remaining interval time
    $elapsed = microtime(true) - $startTime;
    $sleepTime = max(0, $intervalSeconds - $elapsed);
    usleep($sleepTime * 1000000); // Convert to microseconds
}
