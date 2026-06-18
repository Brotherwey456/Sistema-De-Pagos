/**
 * Sistema de Pagos — Core JavaScript Module
 * Centralized AJAX, toast notifications, and utility functions.
 */
const App = {
    /**
     * API base URL — routes through the centralized dispatcher
     */
    apiUrl: 'api/',

    /**
     * Make an API call through the centralized dispatcher.
     * @param {string} module   - API module (auth, users, employees, concepts, attendance, payroll)
     * @param {object} data     - POST data (must include 'action')
     * @param {function} onSuccess - Callback on success
     * @param {function} onError   - Optional error callback
     */
    api: function(module, data, onSuccess, onError) {
        $.ajax({
            type: 'POST',
            url: this.apiUrl + module,
            data: data,
            dataType: 'json',
            beforeSend: function() {
                // Could add loading indicator here
            },
            success: function(resp) {
                if (resp.success) {
                    if (onSuccess) onSuccess(resp);
                } else {
                    if (onError) {
                        onError(resp);
                    } else {
                        App.toast(resp.message || 'Error en la operación', 'error');
                    }
                }
            },
            error: function(xhr) {
                var msg = 'Error de conexión con el servidor';
                if (xhr.status === 401) {
                    msg = 'Sesión expirada. Redirigiendo...';
                    App.toast(msg, 'error');
                    setTimeout(function() { window.location.href = 'marcacion'; }, 1500);
                    return;
                }
                if (xhr.status === 403) {
                    msg = 'No tiene permisos para esta acción';
                }
                if (onError) {
                    onError({ success: false, message: msg });
                } else {
                    App.toast(msg, 'error');
                }
            },
            complete: function() {
                // Remove loading indicator
            }
        });
    },

    /**
     * Show a toast notification.
     * @param {string} message - Notification text
     * @param {string} type    - 'success' | 'error' | 'warning' | 'info'
     * @param {number} duration - Auto-dismiss in ms (default 4000)
     */
    toast: function(message, type, duration) {
        type = type || 'info';
        duration = duration || 4000;

        var container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            document.body.appendChild(container);
        }

        var icons = {
            success: 'check_circle',
            error: 'error',
            warning: 'warning',
            info: 'info'
        };

        var toast = document.createElement('div');
        toast.className = 'toast toast-' + type;
        toast.innerHTML =
            '<i class="material-icons toast-icon">' + (icons[type] || 'info') + '</i>' +
            '<span>' + message + '</span>' +
            '<button class="toast-close" onclick="App.removeToast(this.parentElement)">&times;</button>';

        container.appendChild(toast);

        // Auto dismiss
        if (duration > 0) {
            setTimeout(function() {
                App.removeToast(toast);
            }, duration);
        }
    },

    /**
     * Remove a toast with animation.
     */
    removeToast: function(el) {
        if (!el || el.classList.contains('toast-removing')) return;
        el.classList.add('toast-removing');
        setTimeout(function() {
            if (el.parentElement) el.parentElement.removeChild(el);
        }, 300);
    },

    /**
     * Confirm dialog replacement (simple for now, could upgrade to modal).
     */
    confirm: function(message, onConfirm) {
        if (confirm(message)) {
            onConfirm();
        }
    },

    /**
     * Format a number as currency.
     */
    formatCurrency: function(value) {
        return '$ ' + parseFloat(value || 0).toFixed(2);
    },

    /**
     * Format a date string for display.
     */
    formatDate: function(dateStr) {
        if (!dateStr) return '-';
        return dateStr;
    },

    /**
     * Get today's date in YYYY-MM-DD format.
     */
    today: function() {
        return new Date().toISOString().split('T')[0];
    },

    /**
     * Get first day of current month in YYYY-MM-DD format.
     */
    firstOfMonth: function() {
        var d = new Date();
        return new Date(d.getFullYear(), d.getMonth(), 1).toISOString().split('T')[0];
    },

    /**
     * Escape HTML to prevent XSS.
     */
    escapeHtml: function(str) {
        if (!str) return '';
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    },

    /**
     * Create a status badge HTML.
     */
    statusBadge: function(status, labels) {
        labels = labels || {
            'active': { text: 'Activo', class: 'label-success' },
            'inactive': { text: 'Inactivo', class: 'label-warning' },
            'draft': { text: 'Borrador', class: 'label-default' },
            'processed': { text: 'Procesada', class: 'label-success' },
            'present': { text: 'Presente', class: 'label-success' },
            'late': { text: 'Tardanza', class: 'label-warning' },
            'absent': { text: 'Ausente', class: 'label-danger' },
            'justified': { text: 'Justificado', class: 'label-info' }
        };
        var info = labels[status] || { text: status, class: 'label-default' };
        return '<span class="label ' + info.class + '">' + info.text + '</span>';
    }
};
