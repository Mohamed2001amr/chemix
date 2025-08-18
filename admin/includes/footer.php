            </div> <!-- Close admin-main -->
        </div> <!-- Close admin-content -->
    </div> <!-- Close admin-container -->

    <script>
        // Toggle sidebar in mobile view
        document.querySelector('.toggle-sidebar').addEventListener('click', function() {
            document.querySelector('.admin-sidebar').classList.toggle('show');
        });
        
        // Confirm delete actions
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Initialize any datepickers if present
        const datePickers = document.querySelectorAll('.date-picker');
        if (datePickers.length > 0) {
            datePickers.forEach(picker => {
                picker.type = 'date';
            });
        }
        
        // Show preview of uploaded images
        const imageUploads = document.querySelectorAll('.image-upload');
        imageUploads.forEach(upload => {
            const input = upload.querySelector('input[type="file"]');
            const preview = upload.querySelector('.image-preview');
            
            if (input && preview) {
                input.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        
                        reader.onload = function(e) {
                            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                            preview.style.display = 'block';
                        };
                        
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
        });
        
        // Toggle model file inputs based on selection
        const hasModelCheckbox = document.getElementById('has_3d_model');
        const modelFileInput = document.querySelector('.model-file-input');
        
        if (hasModelCheckbox && modelFileInput) {
            hasModelCheckbox.addEventListener('change', function() {
                modelFileInput.style.display = this.checked ? 'block' : 'none';
            });
            
            // Initialize on page load
            modelFileInput.style.display = hasModelCheckbox.checked ? 'block' : 'none';
        }
        
        // Initialize any rich text editors
        const richTextEditors = document.querySelectorAll('.rich-text-editor');
        if (richTextEditors.length > 0) {
            richTextEditors.forEach(editor => {
                editor.style.minHeight = '200px';
            });
        }
    </script>
</body>
</html> 