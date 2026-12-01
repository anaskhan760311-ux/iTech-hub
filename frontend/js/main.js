document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.getElementById('navToggle');
    const mainNav = document.getElementById('mainNav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });
    }

    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const pw = document.getElementById('regPassword')?.value || '';
            const confirmPw = document.getElementById('regConfirm')?.value || '';
            if (pw !== confirmPw) {
                e.preventDefault();
                showToast('Passwords do not match.', 'error');
            }
        });
    }
});

function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 2800);
}

function formatINR(amount) {
    return '₹' + Math.round(Number(amount || 0)).toLocaleString('en-IN');
}