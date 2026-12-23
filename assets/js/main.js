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

// 表格搜索
document.querySelectorAll('.table-search').forEach(input => {
    input.addEventListener('input', () => {
        const word = input.value.trim().toLowerCase();
        document.querySelectorAll(`${input.dataset.table} tbody tr`).forEach(row => {
            row.hidden = !row.textContent.toLowerCase().includes(word);
        });
    });
});

// 删除确认框：带上要删除的 ID
const deleteModal = document.getElementById('deleteModal');
if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', event => {
        document.getElementById('deleteId').value = event.relatedTarget.dataset.id;
    });
}

// Stock Out 数量不能超过库存
document.querySelectorAll('form[data-stock]').forEach(form => {
    const stock = JSON.parse(form.dataset.stock);
    const check = () => {
        const out = form.elements.transactionType.value === 'OUT';
        const max = stock[form.elements.productID.value];
        const quantity = form.elements.quantity;
        if (out && max !== undefined) quantity.max = max;
        else quantity.removeAttribute('max');
    };
    form.addEventListener('change', check);
    form.addEventListener('input', check);
});
