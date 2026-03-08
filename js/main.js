// ============================================================
// INVENTORY MANAGEMENT SYSTEM - MAIN JS
// ============================================================

// Modal helpers
function openModal(id) {
    document.getElementById(id).classList.add('active');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('active');
}
// Close modal on overlay click
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        e.target.classList.remove('active');
    }
});

// Auto-dismiss alerts
document.querySelectorAll('.alert').forEach(function(alert) {
    setTimeout(function() {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-8px)';
        alert.style.transition = '0.4s ease';
        setTimeout(function() { alert.remove(); }, 400);
    }, 4000);
});

// Live table search
function liveSearch(inputId, tableId) {
    var input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('keyup', function() {
        var filter = this.value.toLowerCase();
        var rows = document.querySelectorAll('#' + tableId + ' tbody tr');
        rows.forEach(function(row) {
            var text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
}

// Confirm delete
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Populate edit form
function populateForm(formId, data) {
    var form = document.getElementById(formId);
    if (!form) return;
    Object.keys(data).forEach(function(key) {
        var el = form.querySelector('[name="' + key + '"]');
        if (el) el.value = data[key];
    });
}

// Format currency (Indian Rupee)
function formatINR(amount) {
    return '₹' + parseFloat(amount).toLocaleString('en-IN', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });
}

// Highlight low stock cells
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-stock]').forEach(function(el) {
        var stock = parseInt(el.dataset.stock);
        var min   = parseInt(el.dataset.min || 5);
        if (stock <= min) el.classList.add('stock-low');
        else el.classList.add('stock-ok');
    });

    // Init live search if elements exist
    liveSearch('searchInput', 'mainTable');
});
