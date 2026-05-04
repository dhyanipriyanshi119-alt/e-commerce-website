<?php
/**
 * Custom Shop - Product Customization Page
 * Full-featured product customization with PHP session cart
 */

include '../config.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product from database
$product = null;
if ($product_id > 0) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
}

// Default product if not found
if (!$product) {
    $product = [
        'id' => 1,
        'name' => 'Custom T-Shirt',
        'description' => 'High-quality cotton t-shirt that you can customize with your own design',
        'price' => 2000.00,
        'image' => 'printed shirt.png',
        'stock' => 100,
        'category' => 'Summer'
    ];
}

// ============================================
// COMPLETE THE LOOK - OUTFIT BUNDLE SUGGESTIONS
// ============================================

// Define outfit bundles: product_category => [suggested_product_ids]
$outfit_bundles = [
    'Summer' => [1, 29],           // T-Shirts -> Jeans (ID 1) + Casual Shoes (ID 29)
    'Winter' => [17, 36],          // Winter -> Fleece Jacket (ID 17) + Stiletto Heels (ID 36)
    'Cosmetics' => [19, 22],      // Cosmetics -> Matte Lipstick (ID 19) + Lip Gloss (ID 22)
    'Footwear' => [1, 46],        // Footwear -> Classic Jeans (ID 1) + Gold Earrings (ID 46)
    'Jewelry' => [9, 29]           // Jewelry -> Premium Cotton Tee (ID 9) + Casual Shoes (ID 29)
];

// Get suggested products for "Complete the Look"
$suggested_products = [];
$current_category = $product['category'] ?? 'Summer';

if (isset($outfit_bundles[$current_category])) {
    $conn = getDBConnection();
    $suggested_ids = $outfit_bundles[$current_category];
    $placeholders = implode(',', array_fill(0, count($suggested_ids), '?'));
    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $types = str_repeat('i', count($suggested_ids));
    $stmt->bind_param($types, ...$suggested_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $suggested_products[] = $row;
    }
    $stmt->close();
    $conn->close();
}

// Calculate bundle total
$bundle_total = $product['price'];
foreach ($suggested_products as $sugg) {
    $bundle_total += $sugg['price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customize <?php echo htmlspecialchars($product['name']); ?> - Custom Shop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Customization Styles */
        .design-area-wrapper {
            position: relative;
        }
        
        .design-box {
            position: relative;
            width: 300px;
            height: 300px;
            background: linear-gradient(145deg, #ffffff 0%, #f0f2f5 100%);
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .design-box.has-content {
            border-style: solid;
            background: white;
        }
        
        .design-element {
            position: absolute;
            cursor: move;
            user-select: none;
            display: inline-block;
        }
        
        .design-element:hover {
            outline: 1px dashed #667eea;
        }
        
        .design-element.selected {
            outline: 2px solid #667eea;
            outline-offset: 2px;
        }
        
        .design-text {
            font-size: 24px;
            color: #1a1a2e;
            white-space: nowrap;
        }
        
        .design-image {
            max-width: 150px;
            max-height: 150px;
            transform-origin: center center;
        }
        
        .hidden {
            display: none !important;
        }
        
        /* Text Input Panel */
        .text-panel {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            text-align: center;
        }
        
        .text-panel input[type="text"] {
            padding: 0.5rem 0.75rem;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            width: 60%;
            font-size: 0.9rem;
        }
        
        .text-panel input[type="color"] {
            width: 36px;
            height: 36px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            cursor: pointer;
            vertical-align: middle;
        }
        
        .text-panel button {
            padding: 0.5rem 1rem;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 0.5rem;
            font-size: 0.9rem;
        }
        
        .text-panel button:hover {
            background: #5a6cdb;
        }
        
        /* Scale Controls */
        .scale-controls {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-bottom: 1rem;
        }
        
        .scale-btn {
            width: 36px;
            height: 36px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        
        .scale-btn:hover {
            background: #f0f2f5;
            border-color: #667eea;
        }
        
        .scale-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        /* Placeholder */
        .design-placeholder {
            text-align: center;
            color: #9ca3af;
            padding: 2rem;
        }
        
        .design-placeholder span {
            font-size: 2.5rem;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .design-placeholder p {
            font-size: 0.85rem;
        }
        
        /* Success Message */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        /* Hidden file input */
        #imageInput {
            display: none;
        }

        /* ========== COMPLETE THE LOOK SECTION ========== */
        .complete-the-look {
            background: linear-gradient(135deg, #f8f9fa 0%, #e8eaf6 100%);
            padding: 2rem;
            border-radius: 20px;
            margin-top: 2rem;
        }
        .complete-the-look .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 0.25rem;
            text-align: center;
        }
        .complete-the-look .section-subtitle {
            color: #6b7280;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .outfit-bundle-row {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding: 0.5rem;
            -webkit-overflow-scrolling: touch;
        }
        .outfit-bundle-row::-webkit-scrollbar {
            display: none;
        }
        .bundle-item {
            flex: 0 0 auto;
            width: 150px;
        }
        .bundle-main {
            width: 170px;
        }
        .bundle-item-inner {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            position: relative;
            transition: all 0.3s ease;
        }
        .bundle-item-inner:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(79,70,229,0.15);
        }
        .bundle-badge {
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 0.7rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            white-space: nowrap;
        }
        .bundle-item-inner img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 0.75rem;
        }
        .bundle-item-inner h5 {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 0.25rem;
            line-height: 1.3;
        }
        .bundle-price {
            color: #667eea;
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        .btn-bundle-add {
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-bundle-add:hover {
            background: #667eea;
            color: white;
        }
        .bundle-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 2px solid #e5e7eb;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .bundle-total {
            font-size: 1.1rem;
            color: #1a1a2e;
        }
        .bundle-total strong {
            color: #667eea;
            font-size: 1.4rem;
            margin-left: 0.5rem;
        }
        .btn-buy-bundle {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-buy-bundle:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.4);
        }
        @media (max-width: 576px) {
            .bundle-item { width: 130px; }
            .bundle-main { width: 150px; }
            .bundle-item-inner img { height: 100px; }
            .bundle-summary { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
<!-- Header -->
    <header>
        <div class="container">
            <h1>Custom Shop</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="cart.php">Cart</a>
                <a href="../admin/index.php">Admin</a>
            </nav>
        </div>
    </header>

    <main class="customize-page">
        <div class="container">
            <h2 class="page-title">Customize Your Product</h2>
            
            <div class="customize-card">
                <div class="customize-card-body">
                    <!-- Design Section -->
                    <section class="design-section">
                        <h3 class="design-section-title">Design Your Product</h3>
                        
                        <div class="design-area-wrapper">
                            <!-- 300x300 Design Box -->
                            <div class="design-box" id="designBox">
                                <div class="design-placeholder" id="designPlaceholder">
                                    <span>🎨</span>
                                    <p>Your design will appear here</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Scale Controls -->
                        <div class="scale-controls" id="scaleControls">
                            <button type="button" class="scale-btn" id="zoomOut" title="Zoom Out" disabled>−</button>
                            <button type="button" class="scale-btn" id="zoomIn" title="Zoom In" disabled>＋</button>
                        </div>
                        
                        <!-- Text Input Panel -->
                        <div class="text-panel hidden" id="textPanel">
                            <input type="text" id="textInput" placeholder="Enter your text">
                            <input type="color" id="textColor" value="#1a1a2e">
                            <button type="button" id="addTextConfirm">Add Text</button>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="action-buttons" style="margin-top: 1rem;">
                            <button type="button" class="btn-action btn-upload" id="uploadBtn">
                                Upload Image
                            </button>
                            <button type="button" class="btn-action btn-text" id="addTextBtn">
                                Add Text
                            </button>
                            <button type="button" class="btn-action btn-add-cart" id="addToCartBtn">
                                Add to Cart
                            </button>
                        </div>
                        
                        <!-- Hidden file input -->
                        <input type="file" id="imageInput" accept="image/*">
                    </section>
                    
                    <!-- Product Section -->
                    <section class="product-section">
                        <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                             class="product-preview-img">
                        
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="price">₹<?php echo number_format($product['price'], 0); ?></p>
</xai:function_call}


<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/custom_shop/TODO.md
                        <p class="stock">In stock (<?php echo $product['stock']; ?>)</p>
                        
                        <div class="form-group">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        </div>
                        
                        <button type="button" class="btn-action btn-add-cart" id="addToCartBtn2">
                            Add to Cart
                        </button>
                        
                        <a href="../index.php" class="btn-back">
                            Back to Products
                        </a>
                    </section>

                    <?php if (!empty($suggested_products)): ?>
                    <!-- Complete This Look Section -->
                    <section class="complete-the-look mt-5">
                        <h3 class="section-title">✨ Complete This Look</h3>
                        <p class="section-subtitle">Complete your outfit with matching items</p>

                        <div class="outfit-bundle-row">
                            <!-- Current Product (Main Item) -->
                            <div class="bundle-item bundle-main">
                                <div class="bundle-item-inner">
                                    <span class="bundle-badge">Your Pick</span>
                                    <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="bundle-price">₹<?php echo number_format($product['price'], 0); ?></p>
                                </div>
                            </div>

                            <!-- Suggested Products -->
                            <?php foreach ($suggested_products as $sugg): ?>
                            <div class="bundle-item">
                                <div class="bundle-item-inner">
                                    <img src="../<?php echo htmlspecialchars($sugg['image']); ?>" alt="<?php echo htmlspecialchars($sugg['name']); ?>" onerror="this.src='../uploads/no-image.jpg'">
                                    <h5><?php echo htmlspecialchars($sugg['name']); ?></h5>
                                    <p class="bundle-price">₹<?php echo number_format($sugg['price'], 0); ?></p>
                                    <button type="button" class="btn-bundle-add" onclick="addBundleItem(<?php echo $sugg['id']; ?>, '<?php echo htmlspecialchars($sugg['name']); ?>', <?php echo $sugg['price']; ?>, '<?php echo htmlspecialchars($sugg['image']); ?>', '<?php echo htmlspecialchars($sugg['category'] ?? ''); ?>')">+ Add</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Bundle Total & Buy All -->
                        <div class="bundle-summary">
                            <div class="bundle-total">
                                <span>Complete Outfit Total:</span>
                                <strong>₹<?php echo number_format($bundle_total, 0); ?></strong>
                            </div>
                            <button type="button" class="btn-buy-bundle" id="buyBundleBtn">
                                🛒 Buy Complete Outfit
                            </button>
                        </div>
                    </section>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

<!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Custom Shop. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Product Customization JavaScript
        (function() {
            const designBox = document.getElementById('designBox');
            const placeholder = document.getElementById('designPlaceholder');
            const imageInput = document.getElementById('imageInput');
            const uploadBtn = document.getElementById('uploadBtn');
            const addTextBtn = document.getElementById('addTextBtn');
            const textPanel = document.getElementById('textPanel');
            const textInput = document.getElementById('textInput');
            const textColor = document.getElementById('textColor');
            const addTextConfirm = document.getElementById('addTextConfirm');
            const zoomIn = document.getElementById('zoomIn');
            const zoomOut = document.getElementById('zoomOut');
            const addToCartBtn = document.getElementById('addToCartBtn');
            const addToCartBtn2 = document.getElementById('addToCartBtn2');
            
            let elementCounter = 0;
            let selectedElement = null;
            let isDragging = false;
            let dragOffset = { x: 0, y: 0 };
            let scale = 1;
            
            // Product ID from PHP
            const productId = <?php echo $product['id']; ?>;
            const productPrice = <?php echo $product['price']; ?>;
            
            // Update placeholder visibility
            function updatePlaceholder() {
                const hasContent = designBox.querySelectorAll('.design-element').length > 0;
                placeholder.style.display = hasContent ? 'none' : 'block';
                designBox.classList.toggle('has-content', hasContent);
            }
            
            // Upload Image
            uploadBtn.addEventListener('click', function() {
                imageInput.click();
            });
            
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;
                
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'design-element design-image';
                    img.alt = 'Custom design';
                    img.style.left = '75px';
                    img.style.top = '75px';
                    img.style.transform = 'scale(1)';
                    img.dataset.scale = '1';
                    img.id = 'element_' + (++elementCounter);
                    img.draggable = false;
                    
                    designBox.appendChild(img);
                    updatePlaceholder();
                    makeDraggable(img);
                    updateScaleButtons();
                };
                reader.readAsDataURL(file);
            });
            
            // Add Text
            addTextBtn.addEventListener('click', function() {
                textPanel.classList.toggle('hidden');
                if (!textPanel.classList.contains('hidden')) {
                    textInput.focus();
                }
            });
            
            addTextConfirm.addEventListener('click', addText);
            
            textInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') addText();
            });
            
            function addText() {
                const text = textInput.value.trim();
                if (!text) return;
                
                const textEl = document.createElement('div');
                textEl.className = 'design-element design-text';
                textEl.textContent = text;
                textEl.style.color = textColor.value;
                textEl.style.left = '100px';
                textEl.style.top = '120px';
                textEl.style.transform = 'scale(1)';
                textEl.dataset.scale = '1';
                textEl.id = 'element_' + (++elementCounter);
                
                designBox.appendChild(textEl);
                updatePlaceholder();
                makeDraggable(textEl);
                updateScaleButtons();
                
                textInput.value = '';
                textPanel.classList.add('hidden');
            }
            
            // Make element draggable
            function makeDraggable(element) {
                element.addEventListener('mousedown', function(e) {
                    e.preventDefault();
                    
                    // Select element
                    document.querySelectorAll('.design-element').forEach(el => el.classList.remove('selected'));
                    element.classList.add('selected');
                    selectedElement = element;
                    
                    // Get current scale
                    const currentScale = parseFloat(element.dataset.scale) || 1;
                    scale = currentScale;
                    
                    const rect = element.getBoundingClientRect();
                    const boxRect = designBox.getBoundingClientRect();
                    dragOffset.x = (e.clientX - boxRect.left) - (parseFloat(element.style.left) || 0);
                    dragOffset.y = (e.clientY - boxRect.top) - (parseFloat(element.style.top) || 0);
                    
                    isDragging = true;
                    updateScaleButtons();
                });
            }
            
            // Mouse move for dragging
            designBox.addEventListener('mousemove', function(e) {
                if (!isDragging || !selectedElement) return;
                
                const boxRect = designBox.getBoundingClientRect();
                let x = e.clientX - boxRect.left - dragOffset.x;
                let y = e.clientY - boxRect.top - dragOffset.y;
                
                // Clamp to boundaries
                x = Math.max(0, Math.min(x, boxRect.width - selectedElement.offsetWidth * scale));
                y = Math.max(0, Math.min(y, boxRect.height - selectedElement.offsetHeight * scale));
                
                selectedElement.style.left = x + 'px';
                selectedElement.style.top = y + 'px';
            });
            
            designBox.addEventListener('mouseup', function() {
                isDragging = false;
            });
            
            designBox.addEventListener('mouseleave', function() {
                isDragging = false;
            });
            
            // Click to deselect
            designBox.addEventListener('click', function(e) {
                if (e.target === designBox || e.target === placeholder) {
                    document.querySelectorAll('.design-element').forEach(el => el.classList.remove('selected'));
                    selectedElement = null;
                    updateScaleButtons();
                }
            });
            
            // Zoom controls
            function updateScaleButtons() {
                const hasSelection = selectedElement !== null;
                zoomIn.disabled = !hasSelection;
                zoomOut.disabled = !hasSelection;
            }
            
            zoomIn.addEventListener('click', function() {
                if (!selectedElement) return;
                scale = Math.min(scale + 0.1, 2.5);
                applyScale();
            });
            
            zoomOut.addEventListener('click', function() {
                if (!selectedElement) return;
                scale = Math.max(scale - 0.1, 0.3);
                applyScale();
            });
            
            function applyScale() {
                if (!selectedElement) return;
                selectedElement.style.transform = 'scale(' + scale + ')';
                selectedElement.dataset.scale = scale;
            }
            
            // Add to Cart with PHP Session
            function addToCart() {
                // Collect design data
                const elements = [];
                designBox.querySelectorAll('.design-element').forEach(el => {
                    elements.push({
                        type: el.classList.contains('design-text') ? 'text' : 'image',
                        content: el.classList.contains('design-text') ? el.textContent : el.src,
                        color: el.style.color || null,
                        left: el.style.left,
                        top: el.style.top,
                        scale: el.dataset.scale || 1
                    });
                });
                
                const quantity = parseInt(document.getElementById('quantity').value) || 1;
                
                // Save via PHP session using fetch
                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append('quantity', quantity);
                formData.append('design_data', JSON.stringify(elements));
                
                fetch('add_to_cart.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Product added to cart successfully!');
                        window.location.href = 'cart.php';
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error adding to cart');
                });
            }
            
            addToCartBtn.addEventListener('click', addToCart);
            addToCartBtn2.addEventListener('click', addToCart);

            // Buy Bundle Button
            const buyBundleBtn = document.getElementById('buyBundleBtn');
            if (buyBundleBtn) {
                buyBundleBtn.addEventListener('click', function() {
                    // Add main product
                    addToCart();

                    // Add suggested bundle items
                    <?php if (!empty($suggested_products)): ?>
                    <?php foreach ($suggested_products as $sugg): ?>
                    addBundleItem(<?php echo $sugg['id']; ?>, '<?php echo htmlspecialchars($sugg['name']); ?>', <?php echo $sugg['price']; ?>, '<?php echo htmlspecialchars($sugg['image']); ?>', '<?php echo htmlspecialchars($sugg['category'] ?? ''); ?>');
                    <?php endforeach; ?>
                    <?php endif; ?>

                    // Redirect to cart after adding all items
                    setTimeout(function() {
                        window.location.href = 'cart.php';
                    }, 500);
                });
            }
        })();

        // Bundle item add function (outside IIFE to be globally accessible)
        function addBundleItem(productId, name, price, image, category) {
            var formData = new FormData();
            formData.append('product_id', productId);
            formData.append('product_name', name);
            formData.append('product_price', price);
            formData.append('product_image', image);
            formData.append('product_category', category);

            fetch('add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.success) {
                    // Show added indicator
                    var btn = event.target;
                    btn.textContent = '✓ Added';
                    btn.style.background = '#22c55e';
                    btn.style.borderColor = '#22c55e';
                    btn.style.color = 'white';
                    setTimeout(function() {
                        btn.textContent = '+ Add';
                        btn.style.background = '';
                        btn.style.borderColor = '';
                        btn.style.color = '';
                    }, 1500);
                }
            })
            .catch(function(error) {
                console.error('Error:', error);
            });
        }
    </script>
</body>
</html>
