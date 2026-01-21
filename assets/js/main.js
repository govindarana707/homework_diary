// Main JavaScript for Online Homework Diary System

$(document).ready(function() {
    
    // Modal functionality
    $('.modal-trigger').on('click', function() {
        const target = $(this).data('target');
        $(target).addClass('active');
    });

    $('.modal-close, .modal').on('click', function(e) {
        if (e.target === this) {
            $('.modal').removeClass('active');
        }
    });

    // Close modal on ESC key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('.modal').removeClass('active');
        }
    });

    // Form validation
    $('form').on('submit', function(e) {
        const requiredFields = $(this).find('[required]');
        let isValid = true;

        requiredFields.each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        });

        if (!isValid) {
            e.preventDefault();
            showAlert('Please fill in all required fields', 'danger');
        }
    });

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);

    // Sidebar toggle for mobile
    $('.sidebar-toggle').on('click', function() {
        $('.sidebar').toggleClass('active');
    });

    // Confirm delete actions
    $('.delete-btn').on('click', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });

    // File input preview
    $('input[type="file"]').on('change', function() {
        const fileName = $(this).val().split('\\').pop();
        $(this).next('.file-name').text(fileName || 'No file chosen');
    });

    // Table search
    $('#tableSearch').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('table tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Mark notifications as read
    $('.notification-item').on('click', function() {
        const notificationId = $(this).data('id');
        $.ajax({
            url: '/homework/ajax/mark_notification_read.php',
            method: 'POST',
            data: { notification_id: notificationId },
            success: function() {
                $(this).removeClass('unread');
            }
        });
    });
});

// Show alert message
function showAlert(message, type = 'info') {
    const alertHtml = `
        <div class="alert alert-${type}" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'}"></i>
            ${message}
        </div>
    `;
    $('body').append(alertHtml);
    setTimeout(function() {
        $('.alert').fadeOut(function() { $(this).remove(); });
    }, 3000);
}

// Format date
function formatDate(date) {
    const d = new Date(date);
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return d.toLocaleDateString('en-US', options);
}

// Validate file size
function validateFileSize(input, maxSize = 5242880) { // 5MB default
    if (input.files && input.files[0]) {
        if (input.files[0].size > maxSize) {
            showAlert('File size must be less than ' + (maxSize / 1048576) + 'MB', 'danger');
            input.value = '';
            return false;
        }
    }
    return true;
}

// Validate file type
function validateFileType(input, allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']) {
    if (input.files && input.files[0]) {
        const fileName = input.files[0].name;
        const fileExt = fileName.split('.').pop().toLowerCase();
        if (!allowedTypes.includes(fileExt)) {
            showAlert('File type not allowed. Allowed types: ' + allowedTypes.join(', '), 'danger');
            input.value = '';
            return false;
        }
    }
    return true;
}
