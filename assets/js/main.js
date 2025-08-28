document.addEventListener('DOMContentLoaded', function() {
    // File upload preview
    setupFilePreview();
    
    // Form validation
    setupFormValidation();
    
    // Confirmation dialogs
    setupConfirmationDialogs();
});

function setupFilePreview() {
    const imageInput = document.getElementById('image');
    const videoInput = document.getElementById('video');
    
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            previewFile(this, 'image');
        });
    }
    
    if (videoInput) {
        videoInput.addEventListener('change', function() {
            previewFile(this, 'video');
        });
    }
}

function previewFile(input, type) {
    const file = input.files[0];
    const previewContainer = input.parentNode.nextElementSibling;
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            if (type === 'image') {
                previewContainer.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; margin-top: 10px; border-radius: 5px;">
                `;
            } else if (type === 'video') {
                previewContainer.innerHTML = `
                    <video src="${e.target.result}" controls style="max-width: 200px; max-height: 200px; margin-top: 10px; border-radius: 5px;"></video>
                `;
            }
        };
        
        reader.readAsDataURL(file);
    }
}

function setupFormValidation() {
    const form = document.getElementById('productForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
            }
        });
    }
}

function validateForm() {
    const name = document.getElementById('name');
    const price = document.getElementById('price');
    
    if (!name.value.trim()) {
        showMessage('Product name is required', 'error');
        name.focus();
        return false;
    }
    
    if (!price.value || price.value <= 0) {
        showMessage('Please enter a valid price', 'error');
        price.focus();
        return false;
    }
    
    return true;
}

function setupConfirmationDialogs() {
    const deleteButtons = document.querySelectorAll('.btn-danger');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });
}

function showMessage(message, type) {
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${type}`;
    messageDiv.textContent = message;
    
    const container = document.querySelector('.container');
    container.insertBefore(messageDiv, container.firstChild);
    
    setTimeout(() => {
        messageDiv.remove();
    }, 5000);
}

// Loading indicator
function showLoading(button) {
    button.innerHTML = 'Processing...';
    button.disabled = true;
}

function hideLoading(button, originalText) {
    button.innerHTML = originalText;
    button.disabled = false;
}