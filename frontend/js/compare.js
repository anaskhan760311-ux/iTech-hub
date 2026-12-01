const COMPARE_STORAGE_KEY = 'itech_hub_compare_ids';
const MAX_COMPARE_ITEMS = 3;

function getCompareIds() {
    try {
        const raw = localStorage.getItem(COMPARE_STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed.map(Number).filter(Boolean) : [];
    } catch {
        return [];
    }
}

function saveCompareIds(ids) {
    localStorage.setItem(COMPARE_STORAGE_KEY, JSON.stringify(ids.slice(0, MAX_COMPARE_ITEMS)));
    updateCompareBadges();
}

function toggleCompareId(id) {
    const numId = Number(id);
    if (!numId) return;

    let ids = getCompareIds();
    if (ids.includes(numId)) {
        ids = ids.filter((x) => x !== numId);
        saveCompareIds(ids);
        if (typeof showToast === 'function') showToast('Removed from comparison list.');
    } else {
        if (ids.length >= MAX_COMPARE_ITEMS) {
            if (typeof showToast === 'function') {
                showToast(`You can compare up to ${MAX_COMPARE_ITEMS} devices at once.`, 'error');
            }
            return;
        }
        ids.push(numId);
        saveCompareIds(ids);
        if (typeof showToast === 'function') showToast('Added to comparison list.');
    }
    renderCompareTable();
}

function updateCompareBadges() {
    const count = getCompareIds().length;
    const badge = document.getElementById('headerCompareCount');
    if (badge) badge.textContent = String(count);
}

function renderCompareTable() {
    const container = document.getElementById('compareTableContainer');
    const jsonScript = document.getElementById('catalogJsonData');
    if (!container || !jsonScript) return;

    let catalog = {};
    try {
        catalog = JSON.parse(jsonScript.textContent || '{}');
    } catch {
        catalog = {};
    }

    const ids = getCompareIds().filter((id) => Boolean(catalog[id]));

    if (ids.length === 0) {
        container.innerHTML = `
            <div class="empty-state card">
                <h3>No devices selected for comparison</h3>
                <p class="muted-text">Pick up to 3 devices above or click "Compare" on any product card.</p>
            </div>
        `;
        return;
    }

    const rows = [
        { key: 'brand', label: 'Brand' },
        { key: 'price', label: 'Starting Price', isPrice: true },
        { key: 'processor', label: 'Processor / Chip' },
        { key: 'memory', label: 'Memory / RAM' },
        { key: 'storage', label: 'Storage' },
        { key: 'display', label: 'Display' },
        { key: 'warranty', label: 'Warranty' }
    ];

    let html = '<table class="compare-table card"><thead><tr><th>Specification</th>';
    ids.forEach((id) => {
        const item = catalog[id];
        html += `
            <th>
                <div>${escapeHtml(item.name)}</div>
                <div class="compare-head-actions">
                    <a href="product-details.php?id=${id}" class="btn btn-primary btn-sm">Configure</a>
                    <button type="button" class="btn btn-ghost btn-sm" onclick="toggleCompareId(${id})">Remove</button>
                </div>
            </th>
        `;
    });
    html += '</tr></thead><tbody>';

    rows.forEach((row) => {
        html += `<tr><th>${escapeHtml(row.label)}</th>`;
        ids.forEach((id) => {
            const val = catalog[id][row.key] ?? '—';
            const displayVal = row.isPrice ? formatINR(val) : escapeHtml(String(val));
            html += `<td>${displayVal}</td>`;
        });
        html += '</tr>';
    });

    html += '</tbody></table>';
    container.innerHTML = html;
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

document.addEventListener('DOMContentLoaded', () => {
    updateCompareBadges();
    renderCompareTable();

    document.querySelectorAll('.compare-toggle-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            toggleCompareId(btn.dataset.productId);
        });
    });

    const addBtn = document.getElementById('addSelectedCompareBtn');
    const selectEl = document.getElementById('compareAddSelect');
    if (addBtn && selectEl) {
        addBtn.addEventListener('click', () => {
            if (selectEl.value) toggleCompareId(selectEl.value);
        });
    }

    const clearBtn = document.getElementById('clearCompareBtn');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            saveCompareIds([]);
            renderCompareTable();
        });
    }
});