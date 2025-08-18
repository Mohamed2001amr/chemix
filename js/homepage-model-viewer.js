// Homepage 3D Model Viewer
document.addEventListener('DOMContentLoaded', function() {
    const modelContainer = document.getElementById('homepage-model-viewer');
    
    if (!modelContainer) return;
    
    // Check if THREE.js is available
    if (typeof THREE === 'undefined') {
        console.error('THREE.js is not loaded. Displaying fallback content instead.');
        displayFallbackContent(modelContainer);
        return;
    }
    
    // DEBUGGING: Add a console log to confirm script execution
    console.log('Homepage model viewer script initialized');
    
    // Set up the scene, camera, and renderer
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xf8f9fa);
    
    // Enhanced lighting setup for better visibility
    // Add ambient light with increased intensity
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.9);
    scene.add(ambientLight);
    
    // Add directional light with increased intensity
    const directionalLight = new THREE.DirectionalLight(0xffffff, 1.0);
    directionalLight.position.set(1, 1, 1);
    scene.add(directionalLight);
    
    // Add point lights at different positions for better illumination with increased intensity
    const pointLight1 = new THREE.PointLight(0xffffff, 0.7);
    pointLight1.position.set(2, 2, 2);
    scene.add(pointLight1);
    
    const pointLight2 = new THREE.PointLight(0xffffff, 0.7);
    pointLight2.position.set(-2, -2, -2);
    scene.add(pointLight2);
    
    // Add additional point light from the bottom
    const pointLight3 = new THREE.PointLight(0xffffff, 0.5);
    pointLight3.position.set(0, -3, 0);
    scene.add(pointLight3);
    
    // Set up camera with improved default position
    const camera = new THREE.PerspectiveCamera(75, modelContainer.clientWidth / modelContainer.clientHeight, 0.1, 1000);
    camera.position.z = 5;
    camera.position.y = 2; // Move camera slightly upward
    
    // Set up renderer with antialiasing for smoother edges
    try {
        var renderer = new THREE.WebGLRenderer({ 
            antialias: true,
            powerPreference: "high-performance" 
        });
    } catch (e) {
        console.error('WebGL not supported:', e);
        displayFallbackContent(modelContainer);
        return;
    }
    
    renderer.setSize(modelContainer.clientWidth, modelContainer.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio); // For high-DPI displays
    try {
        renderer.outputEncoding = THREE.sRGBEncoding; // Improved color rendering
    } catch (e) {
        console.warn('sRGBEncoding not supported:', e);
    }
    modelContainer.appendChild(renderer.domElement);
    
    // Add OrbitControls for interaction
    const controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.25;
    controls.enableZoom = true;
    controls.autoRotate = true; // Start with auto-rotation
    controls.autoRotateSpeed = 3; // Rotation speed
    
    // Add loading message/spinner with improved styling
    const loadingElement = document.createElement('div');
    loadingElement.style.position = 'absolute';
    loadingElement.style.top = '50%';
    loadingElement.style.left = '50%';
    loadingElement.style.transform = 'translate(-50%, -50%)';
    loadingElement.style.color = '#333';
    loadingElement.style.fontSize = '16px';
    loadingElement.style.backgroundColor = 'rgba(255, 255, 255, 0.7)';
    loadingElement.style.padding = '10px 20px';
    loadingElement.style.borderRadius = '5px';
    loadingElement.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading 3D model...';
    modelContainer.appendChild(loadingElement);
    
    // Create a variable to track user interaction
    let userInteracted = false;
    controls.addEventListener('start', function() {
        userInteracted = true;
    });
    
    // Reset auto-rotation after period of inactivity (10 seconds)
    setInterval(function() {
        if (!userInteracted) {
            controls.autoRotate = true;
        }
    }, 10000);
    
    // Add interaction listener to stop auto-rotation when user interacts
    modelContainer.addEventListener('mousedown', function() {
        controls.autoRotate = false;
        userInteracted = true;
        
        // Reset interaction flag after 10 seconds of inactivity
        clearTimeout(window.interactionTimeout);
        window.interactionTimeout = setTimeout(function() {
            userInteracted = false;
        }, 10000);
    });
    
    // Set a timeout to check if model loads within reasonable time
    let modelLoadTimeout = setTimeout(function() {
        console.warn('Model loading timeout - displaying fallback content');
        if (modelContainer.contains(loadingElement)) {
            displayFallbackContent(modelContainer);
        }
    }, 10000); // 10 second timeout
    
    // Load the 3D model with debugging
    const loader = new THREE.GLTFLoader();
    console.log('Loading model from: uploads/models/scene.gltf');
    
    loader.load(
        'uploads/models/scene.gltf',
        function(gltf) {
            // Clear the timeout since model loaded successfully
            clearTimeout(modelLoadTimeout);
            
            console.log('Model loaded successfully:', gltf);
            
            // Remove loading message
            if (modelContainer.contains(loadingElement)) {
                modelContainer.removeChild(loadingElement);
            }
            
            // Add the model to the scene
            const model = gltf.scene;
            scene.add(model);
            
            // Center the model
            const box = new THREE.Box3().setFromObject(model);
            const center = box.getCenter(new THREE.Vector3());
            model.position.x = -center.x;
            model.position.y = -center.y;
            model.position.z = -center.z;
            
            // Get model size for better scaling
            const size = box.getSize(new THREE.Vector3());
            const maxDim = Math.max(size.x, size.y, size.z);
            console.log('Model dimensions:', size, 'Max dimension:', maxDim);
            
            // Scale the model to make it more visible (increased scale factor)
            if (maxDim > 0) {
                const scaleFactor = 4.0 / maxDim; // Use a larger scale factor
                model.scale.set(scaleFactor, scaleFactor, scaleFactor);
            }
            
            // Adjust camera position based on model size
            const fov = camera.fov * (Math.PI / 180);
            const distance = maxDim / (2 * Math.tan(fov / 2));
            camera.position.z = distance * 1.5;
            
            // Update controls
            controls.update();
            
            // Add control buttons
            addModelControls(controls);
        },
        function(xhr) {
            // Progress callback
            const percentComplete = Math.round((xhr.loaded / xhr.total) * 100);
            loadingElement.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading 3D model... ${percentComplete}%`;
            console.log('Loading progress:', percentComplete + '%');
        },
        function(error) {
            // Error callback - clear timeout and display fallback
            clearTimeout(modelLoadTimeout);
            console.error('Error loading 3D model:', error);
            displayFallbackContent(modelContainer);
        }
    );
    
    // Add model control buttons
    function addModelControls(controls) {
        const controlsDiv = document.createElement('div');
        controlsDiv.className = 'homepage-model-controls';
        
        // Reset view button
        const resetBtn = document.createElement('button');
        resetBtn.innerHTML = '<i class="fas fa-redo"></i> Reset View';
        resetBtn.addEventListener('click', function() {
            controls.reset();
        });
        
        // Rotate button
        const rotateBtn = document.createElement('button');
        rotateBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Stop Rotation';
        rotateBtn.dataset.rotating = 'true';
        rotateBtn.addEventListener('click', function() {
            if (rotateBtn.dataset.rotating === 'true') {
                controls.autoRotate = false;
                rotateBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Auto Rotate';
                rotateBtn.dataset.rotating = 'false';
            } else {
                controls.autoRotate = true;
                rotateBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Stop Rotation';
                rotateBtn.dataset.rotating = 'true';
            }
        });
        
        // Fullscreen button
        const fullscreenBtn = document.createElement('button');
        fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i> Fullscreen';
        fullscreenBtn.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                modelContainer.requestFullscreen().catch(err => {
                    console.error(`Error attempting to enable full-screen mode: ${err.message}`);
                });
                fullscreenBtn.innerHTML = '<i class="fas fa-compress"></i> Exit Fullscreen';
            } else {
                document.exitFullscreen();
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i> Fullscreen';
            }
        });
        
        document.addEventListener('fullscreenchange', function() {
            if (!document.fullscreenElement) {
                fullscreenBtn.innerHTML = '<i class="fas fa-expand"></i> Fullscreen';
            }
        });
        
        // Add buttons to controls div
        controlsDiv.appendChild(resetBtn);
        controlsDiv.appendChild(rotateBtn);
        controlsDiv.appendChild(fullscreenBtn);
        
        // Add controls div after the model viewer
        modelContainer.after(controlsDiv);
    }
    
    // Animation loop with callback for continuous updates
    function animate() {
        requestAnimationFrame(animate);
        controls.update(); // Required for damping and auto-rotation
        renderer.render(scene, camera);
    }
    
    animate();
    
    // Handle window resize with improved handler
    window.addEventListener('resize', function() {
        // Update camera
        camera.aspect = modelContainer.clientWidth / modelContainer.clientHeight;
        camera.updateProjectionMatrix();
        
        // Update renderer
        renderer.setSize(modelContainer.clientWidth, modelContainer.clientHeight);
    });
    
    // Function to display fallback content when 3D model can't be loaded
    function displayFallbackContent(container) {
        // Clear any existing content
        while (container.firstChild) {
            container.removeChild(container.firstChild);
        }
        
        // Create fallback content - molecular image carousel
        container.innerHTML = `
            <div class="fallback-content">
                <div class="fallback-images">
                    <img src="img/lab-image.jpg" alt="Laboratory image" class="active-fallback-img">
                </div>
                <p class="fallback-message">Interactive 3D models showcase our molecular structures.</p>
            </div>
        `;
        
        // Style the fallback content
        const style = document.createElement('style');
        style.textContent = `
            .fallback-content {
                width: 100%;
                height: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 20px;
            }
            .fallback-images {
                width: 100%;
                max-width: 600px;
                height: 300px;
                margin-bottom: 20px;
                border-radius: 8px;
                overflow: hidden;
            }
            .active-fallback-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: opacity 0.5s;
            }
            .fallback-message {
                font-size: 18px;
                color: #333;
                max-width: 600px;
            }
        `;
        document.head.appendChild(style);
        
        // Remove original model controls if they exist
        const existingControls = document.querySelector('.homepage-model-controls');
        if (existingControls) {
            existingControls.remove();
        }
    }
});

// Global function to display fallback content when 3D viewer fails
function displayFallbackContent(container) {
    // Clear any existing content
    while (container.firstChild) {
        container.removeChild(container.firstChild);
    }
    
    // Create fallback content - molecular image
    container.innerHTML = `
        <div class="fallback-content">
            <div class="fallback-images">
                <img src="img/lab-image.jpg" alt="Laboratory image" class="active-fallback-img">
            </div>
            <p class="fallback-message">Interactive 3D models showcase our molecular structures.</p>
        </div>
    `;
    
    // Style the fallback content
    const style = document.createElement('style');
    style.textContent = `
        .fallback-content {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }
        .fallback-images {
            width: 100%;
            max-width: 600px;
            height: 300px;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
        }
        .active-fallback-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.5s;
        }
        .fallback-message {
            font-size: 18px;
            color: #333;
            max-width: 600px;
        }
    `;
    document.head.appendChild(style);
    
    // Remove original model controls if they exist
    const existingControls = document.querySelector('.homepage-model-controls');
    if (existingControls) {
        existingControls.remove();
    }
} 