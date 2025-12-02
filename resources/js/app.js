import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Product favorite and cart functionality
$(document).ready(function() {
    // Handle favorite toggle
    $('.favorite-btn').on('click', function() {
        const button = $(this);
        const productId = button.data('product-id');
        const icon = button.find('i');

        $.ajax({
            url: `/favourite/toggle/${productId}`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.favourited) {
                    icon.removeClass('fa-regular').addClass('fa-solid');
                    button.addClass('text-red-500');
                } else {
                    icon.removeClass('fa-solid').addClass('fa-regular');
                    button.removeClass('text-red-500');
                }
                // Optional: Show success message
                showMessage('Favorite updated successfully!', 'success');
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    // User not authenticated, redirect to login
                    window.location.href = '/login';
                } else {
                    showMessage('Error updating favorite. Please try again.', 'error');
                }
            }
        });
    });

    // Handle add to cart
    $('.cart-btn').on('click', function() {
        const button = $(this);
        const productId = button.data('product-id');

        $.ajax({
            url: `/cart/add/${productId}`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Optional: Update cart count if you have a cart counter
                showMessage('Product added to cart!', 'success');
                button.addClass('animate-pulse');
                setTimeout(() => button.removeClass('animate-pulse'), 500);
            },
            error: function(xhr) {
                if (xhr.status === 401) {
                    // User not authenticated, redirect to login
                    window.location.href = '/login';
                } else {
                    showMessage('Error adding to cart. Please try again.', 'error');
                }
            }
        });
    });

    // Helper function to show messages
    function showMessage(message, type) {
        // Simple alert for now, you can replace with a toast notification library
        alert(message);
        // If you have a toast library, use it here instead
        // e.g., toastr.success(message) for success, toastr.error(message) for error
    }
});
