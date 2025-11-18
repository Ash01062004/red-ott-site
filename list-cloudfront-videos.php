<?php
require 'vendor/autoload.php';
 
use Aws\S3\S3Client;
 
$s3 = new S3Client([
    'version' => 'latest',
    'region'  => 'ap-south-1',
    // Using EC2 IAM role, so no key/secret needed
]);
 
$bucket = 'output-video-bucket-sat'; // Replace with your output bucket
$cloudfrontDomain = 'https://d2j47uqk0wzx7i.cloudfront.net/videos/'; // Replace with your CloudFront URL
 
try {
    $objects = $s3->listObjectsV2([
        'Bucket' => $bucket,
        'Prefix' => '', // If videos are in a folder inside bucket, add folder name
    ]);
 
    if (!empty($objects['Contents'])) {
        foreach ($objects['Contents'] as $obj) {
            $file = basename($obj['Key']);
            if ($file) {
                echo '<video width="480" height="270" controls>';
                echo '<source src="' . $cloudfrontDomain . $file . '" type="video/mp4">';
                echo 'Your browser does not support the video tag.';
                echo '</video><br><br>';
            }
        }
    } else {
        echo '<p>No videos found.</p>';
    }
} catch (Exception $e) {
    echo '<p style="color:red;">Error fetching videos: ' . $e->getMessage() . '</p>';
}
?>
