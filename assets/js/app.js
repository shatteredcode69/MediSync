// MediSync Application JavaScript

(function initTheme() {
    const saved = localStorage.getItem('medisync-theme') || 'light';
    document.documentElement.setAttribute('data-theme', saved);
    updateThemeIcon(saved);
})();

document.querySelectorAll('.theme-toggle').forEach(btn => {
    btn.addEventListener('click', toggleTheme);
});

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('medisync-theme', next);
    updateThemeIcon(next);
}

function updateThemeIcon(theme) {
    document.querySelectorAll('.theme-toggle i').forEach(icon => {
        icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    });
}

function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const bgMap = { success: 'success', danger: 'danger', warning: 'warning', info: 'info' };
    const id = 'toast-' + Date.now();
    const html = `
        <div id="${id}" class="toast align-items-center text-bg-${bgMap[type] || 'info'} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;
    container.insertAdjacentHTML('beforeend', html);
    const el = document.getElementById(id);
    const toast = new bootstrap.Toast(el, { delay: 4000 });
    toast.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
}

function showLoading(show = true) {
    let overlay = document.getElementById('loading-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.className = 'loading-overlay';
        overlay.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
        document.body.appendChild(overlay);
    }
    overlay.classList.toggle('show', show);
}

async function fetchAPI(url, options = {}) {
    showLoading(true);
    try {
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', ...options.headers },
            ...options
        });
        const data = await res.json();
        return data;
    } finally {
        showLoading(false);
    }
}

function initChart(canvasId, config) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return null;
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const textColor = isDark ? '#e8eaed' : '#1a1d21';
    const gridColor = isDark ? 'rgba(255,255,255,.1)' : 'rgba(0,0,0,.08)';
    if (config.options) {
        config.options.plugins = config.options.plugins || {};
        config.options.plugins.legend = config.options.plugins.legend || {};
        config.options.plugins.legend.labels = { color: textColor };
        if (config.options.scales) {
            Object.values(config.options.scales).forEach(scale => {
                if (scale.ticks) scale.ticks.color = textColor;
                if (scale.grid) scale.grid.color = gridColor;
            });
        }
    }
    return new Chart(canvas, config);
}

// Form validation helper
document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', function (e) {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            showToast('Please fill all required fields correctly.', 'warning');
        }
        form.classList.add('was-validated');
    });
});

// Appointment status update via AJAX
document.querySelectorAll('[data-update-status]').forEach(btn => {
    btn.addEventListener('click', async function () {
        const id = this.dataset.appointmentId;
        const status = this.dataset.updateStatus;
        if (!confirm(`Change appointment status to ${status}?`)) return;
        const data = await fetchAPI(`${window.APP_URL || ''}/api/appointments.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'update_status', id, status })
        });
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 800);
        } else {
            showToast(data.message || 'Update failed', 'danger');
        }
    });
});
