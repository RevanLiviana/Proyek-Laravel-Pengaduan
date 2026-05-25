function openModal(id) { const el = document.getElementById(id); if (el) el.classList.add('open'); }
function closeModal(id) { const el = document.getElementById(id); if (el) el.classList.remove('open'); }
function showToast(msg, type = 'success', duration = 3000) {
    const wrap = document.getElementById('toast-wrap'); if (!wrap) return;
    const iconMap = { success: 'circle-check', error: 'alert-circle' };
    const t = document.createElement('div');
    t.className = `toast ${type}`;
    t.innerHTML = `<i class="ti ti-${iconMap[type] ?? 'info-circle'}"></i>${msg}`;
    wrap.appendChild(t);
    setTimeout(() => { t.style.opacity='0'; t.style.transform='translateX(20px)'; t.style.transition='all 0.3s ease'; setTimeout(() => t.remove(), 300); }, duration);
}
function filterTable(tbodyId, query) {
    const tbody = document.getElementById(tbodyId); if (!tbody) return;
    const q = query.toLowerCase().trim();
    tbody.querySelectorAll('tr').forEach(row => { row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none'; });
}
function toggleSub(subId, item) { if (item) item.classList.toggle('open'); }
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', e => { if (e.target === overlay) overlay.classList.remove('open'); });
    });
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') document.querySelectorAll('.modal-overlay.open').forEach(el => el.classList.remove('open'));
    });
});
