//theme toogle
document.addEventListener('DOMContentLoaded', () => {
    const themeToggle = document.getElementById('theme-toggle');
    // default theme = light
    const currentTheme = localStorage.getItem('theme') || 'light';

    // Menggaanti tema berdasarkan local storage
    document.documentElement.setAttribute('data-theme', currentTheme);
    themeToggle.checked = currentTheme === 'dark';

    // Toggle theme on checkbox change
    themeToggle.addEventListener('change', () => {
        const newTheme = themeToggle.checked ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    });
});

// custom daisyui carousel agar tidak rollback posisi layar
document.addEventListener('DOMContentLoaded', function() {
    // Only for horizontal carousels (including detail page)
    document.querySelectorAll(
        '.carousel a[href^="#slide"], .carousel a[href^="#review"], .carousel a[href^="#project-img"]'
    ).forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const target = document.getElementById(targetId);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        });
    });
});

//faq tab scroll
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.tabs .tab');
    
    tabLinks.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Hapus tampilan tab aktif dari semua tab
            tabLinks.forEach(t => t.classList.remove('tab-active'));
            
            // Tampilkan tab yang diklik
            this.classList.add('tab-active');
            
            // Scroll otomatis sesuai tab berdasarkan id
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
});

// pengecekan login pada form konsultasi
document.addEventListener('DOMContentLoaded', function() {
    window.checkLogin = function(event) {
        // Get auth status 
        const isAuthenticated = document.querySelector('meta[name="auth-status"]')?.content === 'true';
        
        // permisalan jika user belum login, jika sudah -> lanjutkan ke form, jika belum -> tampilkan modal
        if (!isAuthenticated) {
            event.preventDefault();
            document.getElementById('login-modal').checked = true;
            return false;
        }
        return true;
    }
});

// toggle eye password
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const parent = this.parentElement;
            // cek apakah parent memiliki input type password atau text
            const input = parent.querySelector('input[type="password"], input[type="text"]');

            const eyeIconById = this.querySelector('#eyeIcon');
            const eyeOffIconById = this.querySelector('#eyeOffIcon');

            // jika ada eyeIconById dan eyeOffIconById, gunakan id 
            if (eyeIconById && eyeOffIconById) {
                if (input.type === 'password') {
                    input.type = 'text';
                    eyeIconById.classList.add('hidden');
                    eyeOffIconById.classList.remove('hidden');
                } else {
                    input.type = 'password';
                    eyeIconById.classList.remove('hidden');
                    eyeOffIconById.classList.add('hidden');
                }
            // jika tidak ada eyeIconById dan eyeOffIconById, gunakan class
            } else {
                const eyeIcon = this.querySelector('.eye-icon:not(.hidden)');
                const eyeOffIcon = this.querySelector('.eye-icon.hidden');

                if (input.type === 'password') {
                    input.type = 'text';
                    if (eyeIcon) eyeIcon.classList.add('hidden');
                    if (eyeOffIcon) eyeOffIcon.classList.remove('hidden');
                } else {
                    input.type = 'password';
                    if (eyeIcon) eyeIcon.classList.remove('hidden');
                    if (eyeOffIcon) eyeOffIcon.classList.add('hidden');
                }
            }
        });
    });
});

// toast notification
document.addEventListener('DOMContentLoaded', function () {
    // Cek apakah ada pesan sukses di meta tag,  ada -> tampilkan toast
    const successMessageMeta = document.querySelector('meta[name="success-message"]');
    if (successMessageMeta && successMessageMeta.content) {
        showToast(successMessageMeta.content);
    }

    function showToast(message) {
        const toastContainer = document.getElementById('toast-container');
        if (!toastContainer) return;

        // create notif pada toast container
        const toast = document.createElement('div');
        toast.className = 'alert alert-success shadow-lg';
        toast.innerHTML = `
            <div>
                <span>${message}</span>
            </div>
            <button class="btn btn-sm btn-circle btn-ghost" onclick="this.parentElement.remove()">
                ✕
            </button>
        `;
        toastContainer.appendChild(toast);

        // Notif hilang setelah 3 detik
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});

// thousand sepparator untuk input budget
function formatBudgetInput() {
    // get id 
    const displayInput = document.getElementById('budget_display');
    const hiddenInput = document.getElementById('budget');

    // hanya angka yang boleh dimasukkan, rawValue
    let rawValue = displayInput.value.replace(/\D/g, '');

    // separator ribuan ditambahkan setelah 3 digit angka
    let formattedValue = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    // Update tampilan
    displayInput.value = formattedValue;

    // Update hidden input dengan raw numeric value
    hiddenInput.value = rawValue;
}

// memperbolehkan control keys dan hanya angka pada input budget
document.addEventListener('DOMContentLoaded', function() {
    const budgetInput = document.getElementById('budget_display');
    if (!budgetInput) return;

    budgetInput.addEventListener('keydown', function(e) {
        // Allowed control keys: backspace, delete, tab, escape, enter, arrows, home, end
        const allowedKeys = [
            "Backspace", "Delete", "Tab", "Escape", "Enter",
            "ArrowLeft", "ArrowRight", "Home", "End"
        ];
        if (allowedKeys.includes(e.key)) {
            return;
        }
        // Prevent if not a digit
        if (!e.key.match(/^[0-9]$/)) {
            e.preventDefault();
        }
    });

    // Format input on input event
    budgetInput.addEventListener('input', formatBudgetInput);

    // Format input on blur event
    budgetInput.addEventListener('blur', formatBudgetInput);

    // Initial format on page load
    formatBudgetInput();
});
