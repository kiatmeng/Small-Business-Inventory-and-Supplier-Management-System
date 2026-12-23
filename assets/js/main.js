// 显示 / 隐藏密码
const toggle = document.getElementById('togglePassword');
if (toggle) {
    toggle.addEventListener('click', () => {
        const input = document.getElementById('password');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.innerHTML = `<i class="bi ${show ? 'bi-eye-slash' : 'bi-eye'}"></i>`;
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
}

// Bootstrap 表单验证：其他 CRUD 表单加上 class="needs-validation" novalidate 就能用
document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
