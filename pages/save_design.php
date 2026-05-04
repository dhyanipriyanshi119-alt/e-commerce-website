<?php
/**
 * Custom Shop - Save Design
 * Save customized product design image to uploads folder
 */

// Get the JSON data from POST
$jsonData = file_get_contents('php://input');
$data = json_decode($jsonData, true);

if (!$data) {
    // Try to get from regular POST
    $imageData = isset($_POST['image_data']) ? $_POST['image_data'] : '';
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
} else {
    $imageData = isset($data['image_data']) ? $data['image_data'] : '';
    $productId = isset($data['product_id']) ? (int)$data['product_id'] : 0;
}

// Validate
if (empty($imageData)) {
    echo json_encode(['success' => false, 'message' => 'No image data received']);
    exit;
}

if ($productId === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

// Remove the data URL prefix (e.g., "data:image/png;base64,")
$imageData = str_replace('data:image/png;base64,', '', $imageData);
$imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
$imageData = str_replace('data:image/jpg;base64,', '', $imageData);

// Decode the base64 data
$decodedImage = base64_decode($imageData);

if ($decodedImage === false) {
    echo json_encode(['success' => false, 'message' => 'Failed to decode image']);
    exit;
}

// Generate unique filename
$filename = 'custom_' . $productId . '_' . time() . '.png';
$uploadPath = __DIR__ . '/../uploads/' . $filename;

// Save the image
if (file_put_contents($uploadPath, $decodedImage) === false) {
    echo json_encode(['success' => false, 'message' => 'Failed to save image']);
    exit;
}

// Return success response
echo json_encode([
    'success' => true, 
    'message' => 'Design saved successfully',
    'filename' => $filename,
    'path' => 'uploads/' . $filename
]);
?>
