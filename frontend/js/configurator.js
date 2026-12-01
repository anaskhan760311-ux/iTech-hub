document.addEventListener('DOMContentLoaded', () => {
    const priceEl = document.getElementById('configuredPrice');
    const emiEl = document.getElementById('emiSummary');
    const finalPriceInput = document.getElementById('finalPriceInput');
    const variantInput = document.getElementById('variantInput');
    const tenureSelect = document.getElementById('emiTenure');
    const form = document.getElementById('configuratorForm');

    if (!priceEl || !form) return;

    const basePrice = Number(priceEl.dataset.basePrice || 0);

    function getSelectedVariant() {
        const parts = [];
        form.querySelectorAll('.option-pills input[type="radio"]:checked').forEach((radio) => {
            const label = radio.closest('.option-pill')?.querySelector('span');
            if (label) {
                parts.push(label.textContent.trim().replace(/ \(\+.*\)$/, ''));
            }
        });
        return parts.join(' + ');
    }

    function updateVariantInput() {
        if (variantInput) {
            variantInput.value = getSelectedVariant();
        }
    }

    function updateActivePills() {
        form.querySelectorAll('.option-pill').forEach((pill) => {
            const radio = pill.querySelector('input[type="radio"]');
            if (radio) {
                pill.classList.toggle('active', radio.checked);
            }
        });
    }

    function calculateTotalAndEmi() {
        updateActivePills();
        updateVariantInput();

        let total = basePrice;
        form.querySelectorAll('.option-pills input[type="radio"]:checked').forEach((radio) => {
            total += Number(radio.dataset.delta || 0);
        });

        priceEl.textContent = formatINR(total);
        if (finalPriceInput) {
            finalPriceInput.value = total;
        }

        const months = Number(tenureSelect?.value || 6);
        const r = 0.12 / 12;
        const monthlyEmi = months === 3
            ? total / 3
            : (total * r * Math.pow(1 + r, months)) / (Math.pow(1 + r, months) - 1);

        if (emiEl) {
            emiEl.textContent = `Estimated EMI: ${formatINR(monthlyEmi)} / month for ${months} months`;
        }
    }

    form.addEventListener('submit', () => {
        updateVariantInput();
        if (finalPriceInput) {
            finalPriceInput.value = priceEl.textContent ? Number(priceEl.textContent.replace(/[^0-9.]/g, '')) || totalCalc() : finalPriceInput.value;
        }
    });

    form.querySelectorAll('.option-pills input[type="radio"]').forEach((radio) => {
        radio.addEventListener('change', calculateTotalAndEmi);
    });

    if (tenureSelect) {
        tenureSelect.addEventListener('change', calculateTotalAndEmi);
    }

    calculateTotalAndEmi();

    function totalCalc() {
        let total = basePrice;
        form.querySelectorAll('.option-pills input[type="radio"]:checked').forEach((radio) => {
            total += Number(radio.dataset.delta || 0);
        });
        return total;
    }
});