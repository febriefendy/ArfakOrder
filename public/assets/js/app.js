/**
 * ArfakOrder - Frontend JavaScript Application (Audited & Enhanced)
 * Dynamic multi-item order forms, calculations, sidebar toggle, backdrop, modal validation
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Sidebar & Backdrop Toggle
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebar-toggle-btn');
    const backdrop = document.getElementById('sidebar-backdrop');

    function openSidebar() {
        if (sidebar) sidebar.classList.add('show');
        if (backdrop) backdrop.classList.add('show');
    }

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('show');
        if (backdrop) backdrop.classList.remove('show');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (sidebar && sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    // Close sidebar on link click on mobile
    if (sidebar) {
        sidebar.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    closeSidebar();
                }
            });
        });
    }

    // 2. Dynamic Order Items Form (in Orders Create/Edit)
    const itemsTable = document.getElementById('order-items-table');
    const addItemBtn = document.getElementById('btn-add-item');
    const grandTotalEl = document.getElementById('grand-total-display');
    const grandTotalInput = document.getElementById('total-amount-input');
    const paidAmountInput = document.getElementById('paid-amount-input');
    const paymentStatusSelect = document.getElementById('payment-status-select');

    if (itemsTable && addItemBtn) {
        function calculateRow(row) {
            const productSelect = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const subtotalInput = row.querySelector('.subtotal-input');
            const subtotalDisplay = row.querySelector('.subtotal-display');

            const selectedOption = productSelect.options[productSelect.selectedIndex];
            if (selectedOption && selectedOption.dataset.price && (!priceInput.value || priceInput.dataset.manual !== 'true')) {
                priceInput.value = parseFloat(selectedOption.dataset.price) || 0;
            }

            const qty = Math.max(1, parseInt(qtyInput.value) || 0);
            const price = Math.max(0, parseFloat(priceInput.value) || 0);
            const subtotal = qty * price;

            if (subtotalInput) subtotalInput.value = subtotal;
            if (subtotalDisplay) subtotalDisplay.innerText = formatRupiahJs(subtotal);

            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let total = 0;
            const subtotalInputs = itemsTable.querySelectorAll('.subtotal-input');
            subtotalInputs.forEach(input => {
                total += parseFloat(input.value) || 0;
            });

            if (grandTotalEl) grandTotalEl.innerText = formatRupiahJs(total);
            if (grandTotalInput) grandTotalInput.value = total;

            // Sync payment status
            if (paidAmountInput && paymentStatusSelect) {
                const paid = parseFloat(paidAmountInput.value) || 0;
                if (paid <= 0) {
                    paymentStatusSelect.value = 'Belum Bayar';
                } else if (paid >= total && total > 0) {
                    paymentStatusSelect.value = 'Lunas';
                } else {
                    paymentStatusSelect.value = 'DP';
                }
            }
        }

        function attachRowEvents(row) {
            const productSelect = row.querySelector('.product-select');
            const qtyInput = row.querySelector('.qty-input');
            const priceInput = row.querySelector('.price-input');
            const removeBtn = row.querySelector('.btn-remove-row');

            if (productSelect) {
                productSelect.addEventListener('change', function () {
                    delete priceInput.dataset.manual;
                    calculateRow(row);
                });
            }
            if (qtyInput) {
                qtyInput.addEventListener('input', function () {
                    if (parseInt(this.value) < 1) this.value = 1;
                    calculateRow(row);
                });
            }
            if (priceInput) {
                priceInput.addEventListener('input', function () {
                    priceInput.dataset.manual = 'true';
                    calculateRow(row);
                });
            }
            if (removeBtn) {
                removeBtn.addEventListener('click', function () {
                    const tbody = itemsTable.querySelector('tbody');
                    if (tbody.querySelectorAll('tr').length > 1) {
                        row.remove();
                        calculateGrandTotal();
                    } else {
                        alert('Pesanan harus memiliki minimal 1 item produk.');
                    }
                });
            }
        }

        // Initialize existing rows
        itemsTable.querySelectorAll('tbody tr').forEach(attachRowEvents);

        // Add new item row
        addItemBtn.addEventListener('click', function () {
            const tbody = itemsTable.querySelector('tbody');
            const firstRow = tbody.querySelector('tr');
            if (!firstRow) return;

            const newRow = firstRow.cloneNode(true);
            newRow.querySelectorAll('input').forEach(input => {
                if (input.classList.contains('qty-input')) {
                    input.value = 1;
                } else {
                    input.value = '';
                }
                delete input.dataset.manual;
            });

            const productSelect = newRow.querySelector('.product-select');
            if (productSelect) {
                productSelect.selectedIndex = 0;
            }

            const subtotalDisplay = newRow.querySelector('.subtotal-display');
            if (subtotalDisplay) {
                subtotalDisplay.innerText = 'Rp 0';
            }

            tbody.appendChild(newRow);
            attachRowEvents(newRow);
            calculateRow(newRow);
        });

        if (paidAmountInput) {
            paidAmountInput.addEventListener('input', function () {
                const total = parseFloat(grandTotalInput ? grandTotalInput.value : 0) || 0;
                const paid = parseFloat(paidAmountInput.value) || 0;
                if (paid <= 0) {
                    paymentStatusSelect.value = 'Belum Bayar';
                } else if (paid >= total && total > 0) {
                    paymentStatusSelect.value = 'Lunas';
                } else {
                    paymentStatusSelect.value = 'DP';
                }
            });
        }
    }

    // 3. Production Quantity Validation (Ensure completed never exceeds target)
    document.querySelectorAll('input[name="quantity_completed"]').forEach(input => {
        const maxAttr = parseInt(input.getAttribute('max')) || 0;
        input.addEventListener('input', function () {
            let val = parseInt(this.value) || 0;
            if (val < 0) {
                this.value = 0;
            } else if (maxAttr > 0 && val > maxAttr) {
                this.value = maxAttr;
                alert('Jumlah selesai tidak boleh melebihi target produksi (' + maxAttr + ' pcs).');
            }
        });
    });

    // Helper for formatting IDR in JS
    function formatRupiahJs(number) {
        return 'Rp ' + Number(number).toLocaleString('id-ID');
    }
});
