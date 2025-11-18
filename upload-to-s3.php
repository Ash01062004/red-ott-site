<?php
require 'vendor/autoload.php';
 
use Aws\S3\S3Client;
 
$bucket = 'input-video-bucket-sat';  // replace with your bucket name
$region = 'ap-south-1';    // replace with your region
 
// AWS SDK automatically uses IAM role attached to EC2
$s3 = new S3Client([
    'version' => 'latest',
    'region'  => $region
]);
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['video'])) {
 
    $file = $_FILES['video'];
    $fileName = time() . '-' . basename($file['name']);
 
    try {
    // Upload to S3
    $result = $s3->putObject([
        'Bucket' => $bucket,
        'Key' => $fileName,
        'SourceFile' => $file['tmp_name'],
        'ACL' => 'bucket-owner-full-control',
        'ContentType' => 'video/mp4'
    ]);
 
    // Show message
    echo "<h2 style='text-align:center;color:green;'>Upload Successful!</h2>";
 
    // Redirect after 2 seconds
    echo "<script>
            setTimeout(function() {
                window.location.href = '/';   // change to your page if needed
            }, 2000);
</script>";
 
} catch (Exception $e) {
    echo "<h2 style='color:red;'>❌ Upload Failed</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
 
}
?>
 
