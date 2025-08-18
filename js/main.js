document.addEventListener('DOMContentLoaded', function() {
    // Initialize dropdown menus
    initDropdowns();
    
    // Initialize quantity selectors
    initQuantitySelectors();
    
    // Initialize product image gallery
    initProductGallery();
    
    // Initialize 3D model viewer if exists
    init3DModelViewer();
});

// Handle dropdown menus
function initDropdowns() {
    const dropdowns = document.querySelectorAll('.dropdown');
    
    dropdowns.forEach(dropdown => {
        const trigger = dropdown.querySelector('a');
        const content = dropdown.querySelector('.dropdown-content');
        
        if (trigger && content) {
            // Mobile-friendly dropdown toggle
            trigger.addEventListener('click', function(e) {
                if (window.innerWidth < 768) {
                    e.preventDefault();
                    content.style.display = content.style.display === 'block' ? 'none' : 'block';
                }
            });
        }
    });
}

// Handle quantity selector buttons
function initQuantitySelectors() {
    const quantitySelectors = document.querySelectorAll('.quantity-selector');
    
    quantitySelectors.forEach(selector => {
        const input = selector.querySelector('input');
        const minusBtn = selector.querySelector('.quantity-buttons button:first-child');
        const plusBtn = selector.querySelector('.quantity-buttons button:last-child');
        
        if (input && minusBtn && plusBtn) {
            minusBtn.addEventListener('click', function() {
                let value = parseInt(input.value);
                if (value > 1) {
                    input.value = value - 1;
                }
            });
            
            plusBtn.addEventListener('click', function() {
                let value = parseInt(input.value);
                input.value = value + 1;
            });
            
            input.addEventListener('change', function() {
                let value = parseInt(input.value);
                if (isNaN(value) || value < 1) {
                    input.value = 1;
                }
            });
        }
    });
}

// Handle product image gallery
function initProductGallery() {
    const thumbnails = document.querySelectorAll('.product-thumbnail');
    const mainImage = document.querySelector('.main-image img');
    
    if (thumbnails.length > 0 && mainImage) {
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                const imgSrc = this.querySelector('img').getAttribute('src');
                mainImage.setAttribute('src', imgSrc);
                
                // Remove active class from all thumbnails
                thumbnails.forEach(thumb => thumb.classList.remove('active'));
                
                // Add active class to clicked thumbnail
                this.classList.add('active');
            });
        });
    }
}

// Initialize 3D model viewer
function init3DModelViewer() {
    const modelViewerContainer = document.getElementById('model-viewer');
    
    if (modelViewerContainer) {
        const modelUrl = modelViewerContainer.getAttribute('data-model');
        
        if (modelUrl) {
            // Check if Three.js is already loaded
            if (typeof THREE === 'undefined') {
                // Load Three.js library
                const script = document.createElement('script');
                script.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
                script.onload = function() {
                    // Load GLTFLoader after Three.js is loaded
                    const loaderScript = document.createElement('script');
                    loaderScript.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';
                    loaderScript.onload = function() {
                        setupModelViewer(modelViewerContainer, modelUrl);
                    };
                    document.head.appendChild(loaderScript);
                };
                document.head.appendChild(script);
            } else {
                setupModelViewer(modelViewerContainer, modelUrl);
            }
        }
    }
}

// Set up Three.js model viewer
function setupModelViewer(container, modelUrl) {
    // Create scene
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xf0f0f0);
    
    // Create camera
    const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.z = 5;
    
    // Create renderer
    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(container.clientWidth, container.clientHeight);
    container.appendChild(renderer.domElement);
    
    // Add lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);
    
    const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
    directionalLight.position.set(0, 1, 0);
    scene.add(directionalLight);
    
    // Load 3D model
    const loader = new THREE.GLTFLoader();
    loader.load(
        modelUrl,
        function(gltf) {
            const model = gltf.scene;
            
            // Center model
            const box = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            model.position.x = -center.x;
            model.position.y = -center.y;
            model.position.z = -center.z;
            
            // Scale model to fit view
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            const scale = 3 / maxDim;
            model.scale.set(scale, scale, scale);
            
            scene.add(model);
            
            // Add orbit controls
            const controls = new THREE.OrbitControls(camera, renderer.domElement);
            controls.enableDamping = true;
            controls.dampingFactor = 0.25;
            controls.screenSpacePanning = false;
            controls.maxPolarAngle = Math.PI / 2;
            
            // Animation loop
            function animate() {
                requestAnimationFrame(animate);
                controls.update();
                renderer.render(scene, camera);
            }
            animate();
        },
        function(xhr) {
            // Progress callback
            console.log((xhr.loaded / xhr.total * 100) + '% loaded');
        },
        function(error) {
            // Error callback
            console.error('An error happened:', error);
            container.innerHTML = '<div class="error-message">Error loading 3D model</div>';
        }
    );
    
    // Handle window resize
    window.addEventListener('resize', function() {
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });
}

// Add to cart functionality
function addToCart(productId, productName, productPrice, quantity) {
    // Create form data
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('action', 'add');
    
    // Send AJAX request
    fetch('cart_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showNotification(`${productName} added to cart!`, 'success');
            
            // Update cart count
            updateCartCount(data.cart_count);
        } else {
            // Show error message
            showNotification(data.message || 'Error adding product to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error adding product to cart', 'error');
    });
}

// Remove from cart functionality
function removeFromCart(productId) {
    // Create form data
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('action', 'remove');
    
    // Send AJAX request
    fetch('cart_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload page to refresh cart
            location.reload();
        } else {
            // Show error message
            showNotification(data.message || 'Error removing product from cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error removing product from cart', 'error');
    });
}

// Update cart quantity
function updateCartQuantity(productId, quantity) {
    // Create form data
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('action', 'update');
    
    // Send AJAX request
    fetch('cart_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update subtotal and total
            const subtotalElement = document.getElementById(`subtotal-${productId}`);
            if (subtotalElement) {
                subtotalElement.textContent = `$${data.subtotal.toFixed(2)}`;
            }
            
            // Update cart total
            const totalElement = document.getElementById('cart-total');
            if (totalElement && data.total) {
                totalElement.textContent = `$${data.total.toFixed(2)}`;
            }
            
            // Update cart count
            updateCartCount(data.cart_count);
        } else {
            // Show error message
            showNotification(data.message || 'Error updating cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error updating cart', 'error');
    });
}

// Update cart count in header
function updateCartCount(count) {
    const cartCountElement = document.querySelector('.cart-count');
    if (cartCountElement) {
        cartCountElement.textContent = count;
    }
}

// Show notification
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    
    // Add to document
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Hide notification after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
} 