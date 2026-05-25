/**
 * simpadu.js — Global scripts untuk SIMPADU Laravel
 * Meliputi: modal, toast, filter tabel, sidebar toggle
 */

// ─── Modal ────────────────────────────────────────────────────

/**
 * Buka modal berdasarkan ID overlay-nya.
 * @param {string} id
 */
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('open');
}

/**
 * Tutup modal berdasarkan ID overlay-nya.
 * @param {string} id
 */
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('open');
}

// Tutup modal saat klik area luar (overlay)
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => {
            if (e.target === overlay) overlay.classList.remove('open');
        });
    });

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.open').forEach(el => {
                el.classList.remove('open');
            });
        }
    });
});

// ─── Toast ────────────────────────────────────────────────────

/**
 * Tampilkan toast notification.
 * @param {string} msg   - Pesan yang ditampilkan
 * @param {'success'|'error'} type
 * @param {number} duration - Durasi tampil dalam ms (default 3000)
 */
function showToast(msg, type = 'success', duration = 3000) {
    const wrap = document.getElementById('toast-wrap');
    if (!wrap) return;

    const iconMap = { success: 'circle-check', error: 'alert-circle' };
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<i class="ti ti-${iconMap[type] ?? 'info-circle'}"></i>${msg}`;
    wrap.appendChild(t);

    setTimeout(() => {
        t.style.opacity = '0';
        t.style.transform = 'translateX(20px)';
        t.style.transition = 'all 0.3s ease';
        setTimeout(() => t.remove(), 300);
    }, duration);
}

// ─── Filter Tabel ─────────────────────────────────────────────

/**
 * Filter baris tabel berdasarkan input teks.
 * @param {string} tbodyId - ID elemen <tbody>
 * @param {string} query   - Teks pencarian
 */
function filterTable(tbodyId, query) {
    const tbody = document.getElementById(tbodyId);
    if (!tbody) return;

    const rows = tbody.querySelectorAll('tr');
    const q = query.toLowerCase().trim();

    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

// ─── Sidebar Submenu ──────────────────────────────────────────

/**
 * Toggle submenu pada sidebar.
 * @param {string} subId  - ID elemen submenu
 * @param {Element} item  - Elemen .nav-item induk
 */
function toggleSub(subId, item) {
    if (item) {
        item.classList.toggle('open');
    }
}