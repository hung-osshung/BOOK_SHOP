<style>
/* =====================================================================
   BOOK SHOP — RICH CLASSIC BOOKSTORE ADMIN & STAFF DESIGN SYSTEM (V4)
   Áp dụng đồng bộ cho TOÀN BỘ 16 trang Admin & 4 trang Nhân viên
   ===================================================================== */

.ad-page {
  color: var(--text, #1c1917);
  width: 100%; max-width: none; margin: 0;
}

/* ---------- Header / Heading ---------- */
.ad-heading {
  position: relative;
  margin-bottom: 22px;
  padding: 18px 22px;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-left: 4px solid var(--primary, #0f766e);
  border-radius: 12px;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
}
.ad-heading h2 {
  margin: 0 0 6px;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 24px;
  font-weight: 700;
  color: var(--primary-deep, #0b3f3c);
  line-height: 1.25;
}
.ad-heading p {
  margin: 0;
  color: var(--text-secondary, #57534e);
  font-size: 13.5px;
}
.ad-back {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  margin-bottom: 12px;
  padding: 6px 12px;
  border-radius: 8px;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  color: var(--primary-dark, #115e59);
  text-decoration: none;
  font-weight: 600;
  font-size: 12.5px;
  transition: all 0.16s ease;
}
.ad-back:hover {
  border-color: var(--primary, #0f766e);
  background: var(--primary-soft, #e3f1ee);
}

/* ---------- Buttons ---------- */
.ad-btn {
  display: inline-flex;
  justify-content: center;
  align-items: center;
  gap: 6px;
  min-height: 38px;
  padding: 0 15px;
  border: 1px solid var(--border-strong, #cfc4b0);
  border-radius: 8px;
  background: var(--surface, #fffdf9);
  color: var(--text, #1c1917);
  text-decoration: none;
  font: inherit;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.16s ease;
}
.ad-btn:hover {
  border-color: var(--primary, #0f766e);
  background: var(--primary-soft, #e3f1ee);
  color: var(--primary-deep, #0b3f3c);
}
.ad-btn-sm { min-height: 33px; padding: 0 12px; font-size: 12px; }
.ad-btn-primary {
  background: var(--primary, #0f766e);
  border-color: var(--primary, #0f766e);
  color: #fffdf9 !important;
}
.ad-btn-primary:hover {
  background: var(--primary-dark, #115e59);
  border-color: var(--primary-dark, #115e59);
  color: #fffdf9 !important;
  box-shadow: 0 6px 14px -6px rgba(15, 118, 110, 0.45);
}
.ad-btn-danger {
  background: #fde8e8;
  border-color: #f5bcbc;
  color: #991b1b;
}
.ad-btn-danger:hover {
  background: #b91c1c;
  border-color: #b91c1c;
  color: #fff;
}
.ad-btn-warning {
  background: #fef3c7;
  border-color: #f5d08a;
  color: #92400e;
}
.ad-btn-warning:hover {
  background: #d97706;
  border-color: #d97706;
  color: #fff;
}
.ad-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
.ad-actions form { margin: 0; }
.btn.btn-danger { background: #fde8e8; color: #991b1b !important; border: 1px solid #f5bcbc; }
.btn.btn-danger:hover { background: #b91c1c; color: #fff !important; border-color: #b91c1c; }

/* ---------- Filter Bar & Forms ---------- */
.ad-filter {
  display: grid;
  grid-template-columns: minmax(220px, 1.5fr) repeat(2, minmax(150px, 1fr)) auto auto;
  gap: 11px;
  align-items: center;
  padding: 15px 18px;
  margin-bottom: 18px;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(28, 25, 23, 0.04);
}
.ad-filter input,
.ad-filter select,
.ad-form input,
.ad-form select,
.ad-form textarea {
  width: 100%;
  min-width: 0;
  box-sizing: border-box;
  padding: 0 12px;
  height: 40px;
  border: 1px solid var(--border-strong, #cfc4b0);
  border-radius: 8px;
  background: var(--bg-soft, #faf8f4);
  color: var(--text, #1c1917);
  font: inherit;
  font-size: 13px;
  transition: border-color 0.16s, box-shadow 0.16s, background 0.16s;
}
.ad-form textarea { height: auto; min-height: 92px; padding: 10px 12px; resize: vertical; }
.ad-filter input:focus,
.ad-filter select:focus,
.ad-form input:focus,
.ad-form select:focus,
.ad-form textarea:focus {
  outline: none;
  background: #fff;
  border-color: var(--primary, #0f766e);
  box-shadow: 0 0 0 3px var(--primary-soft, #e3f1ee);
}
.ad-form label {
  display: block;
  margin: 0 0 6px;
  font-size: 12px;
  font-weight: 700;
  color: var(--primary-deep, #0b3f3c);
  letter-spacing: 0.02em;
}
.ad-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px 16px; }
.ad-form-grid .full { grid-column: 1 / -1; }

/* ---------- Cards, Stats & Info Lists ---------- */
.ad-card {
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-radius: 13px;
  padding: 20px 22px;
  margin-bottom: 18px;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
  transition: border-color 0.18s, box-shadow 0.18s;
}
.ad-card:hover {
  border-color: var(--border-strong, #cfc4b0);
  box-shadow: 0 8px 20px -8px rgba(28, 25, 23, 0.1);
}
.ad-card h3 {
  margin: 0 0 12px;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 17px;
  font-weight: 700;
  color: var(--primary-deep, #0b3f3c);
}
.ad-section-title {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  margin: 0 0 14px;
  padding-bottom: 10px;
  border-bottom: 1px solid var(--border-soft, #ece6d9);
  flex-wrap: wrap;
}
.ad-section-title h3 { margin: 0; font-size: 18px; font-weight: 700; color: var(--primary-deep, #0b3f3c); }
.ad-count {
  padding: 4px 10px;
  border-radius: 999px;
  background: var(--bg-warm, #efe9dc);
  color: var(--text-secondary, #57534e);
  font-size: 12px;
  font-weight: 600;
}

.ad-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
  gap: 13px;
  margin-bottom: 20px;
}
.ad-stat {
  display: block;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-top: 3px solid var(--primary, #0f766e);
  border-radius: 12px;
  padding: 16px 18px;
  text-decoration: none;
  color: var(--text, #1c1917);
  box-shadow: 0 2px 8px rgba(28, 25, 23, 0.04);
  transition: all 0.18s ease;
}
a.ad-stat:hover {
  transform: translateY(-2px);
  border-color: var(--primary, #0f766e);
  box-shadow: 0 10px 22px -10px rgba(15, 118, 110, 0.25);
}
.ad-stat b {
  display: block;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 27px;
  line-height: 1.1;
  color: var(--primary-deep, #0b3f3c);
  margin-bottom: 4px;
}
.ad-stat.red { border-top-color: #b91c1c; }
.ad-stat.red b { color: #b91c1c; }
.ad-stat span { font-size: 12.5px; color: var(--text-secondary, #57534e); font-weight: 500; }

.ad-two { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.4fr); gap: 18px; align-items: start; }
.ad-info {
  margin: 0;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
  gap: 8px 18px;
  padding: 12px 14px;
  background: var(--bg-soft, #faf8f4);
  border: 1px solid var(--border-soft, #ece6d9);
  border-radius: 10px;
}
.ad-info div {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding: 6px 0;
  border-bottom: 1px dashed var(--border, #e2dacb);
  font-size: 13px;
}
.ad-info div:last-child { border-bottom: 0; }
.ad-info dt { color: var(--text-muted, #8c8277); font-weight: 500; }
.ad-info dd { margin: 0; font-weight: 600; color: var(--text, #1c1917); text-align: right; overflow-wrap: anywhere; }

/* ---------- Tables ---------- */
.ad-table-wrap {
  overflow-x: auto;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-radius: 13px;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
}
.ad-card .ad-table-wrap { border: 1px solid var(--border-soft, #ece6d9); border-radius: 10px; box-shadow: none; }
.ad-table { width: 100%; border-collapse: collapse; }
.ad-table th {
  padding: 13px 14px;
  background: var(--bg-warm, #efe9dc);
  color: var(--primary-deep, #0b3f3c);
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  text-align: left;
  white-space: nowrap;
  border-bottom: 1.5px solid var(--border-strong, #cfc4b0);
}
.ad-table td {
  padding: 13px 14px;
  border-bottom: 1px solid var(--border-soft, #ece6d9);
  font-size: 13px;
  vertical-align: middle;
}
.ad-table tbody tr:last-child td { border-bottom: 0; }
.ad-table tbody tr:hover { background: var(--primary-soft, #e3f1ee); }
.ad-table small { color: var(--text-muted, #8c8277); }
.ad-id { color: var(--text-muted, #8c8277); font-weight: 700; font-variant-numeric: tabular-nums; }
.ad-name { font-weight: 700; color: var(--primary-deep, #0b3f3c); }
.ad-name a { color: inherit; text-decoration: none; }
.ad-name a:hover { color: var(--primary, #0f766e); text-decoration: underline; }
.ad-empty { padding: 38px !important; color: var(--text-muted, #8c8277); text-align: center; font-style: italic; }
.ad-self { color: var(--text-muted, #8c8277); font-size: 12px; white-space: nowrap; }

/* ---------- Badges ---------- */
.ad-badge {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 11.5px;
  font-weight: 700;
  white-space: nowrap;
  background: var(--bg-warm, #efe9dc);
  color: var(--text-secondary, #57534e);
  border: 1px solid rgba(28, 25, 23, 0.05);
}
.ad-badge.active, .ad-badge.xong, .ad-badge.hoan_thanh { background: #e3f3e8; color: #166534; }
.ad-badge.locked, .ad-badge.danger, .ad-badge.cao { background: #fde8e8; color: #991b1b; }
.ad-badge.warning, .ad-badge.moi, .ad-badge.trung_binh { background: #fef3c7; color: #92400e; }
.ad-badge.info, .ad-badge.dang_lam { background: var(--primary-soft, #e3f1ee); color: var(--primary-dark, #115e59); }
.ad-badge.role { background: var(--primary-soft, #e3f1ee); color: var(--primary-deep, #0b3f3c); }
.ad-badge.muted, .ad-badge.da_huy, .ad-badge.thap { background: #ece6d9; color: #57534e; }

.ad-avatar {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--primary, #0f766e), var(--primary-deep, #0b3f3c));
  color: #f6e7cb;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 26px;
  font-weight: 700;
  object-fit: cover;
  flex: 0 0 64px;
  box-shadow: 0 6px 14px rgba(11, 63, 60, 0.22);
}
.ad-profile {
  display: flex;
  align-items: center;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 20px;
  padding: 18px 22px;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-radius: 13px;
  box-shadow: 0 2px 10px rgba(28, 25, 23, 0.05);
}
.ad-profile h2 { margin: 0 0 4px; font-family: var(--font-serif, "Lora", Georgia, serif); font-size: 22px; font-weight: 700; color: var(--primary-deep, #0b3f3c); }
.ad-profile .grow { flex: 1; min-width: 200px; }

/* =====================================================================
   GLOBAL POLISH FOR LEGACY ADMIN / STAFF SUB-PAGES
   (Tự động làm đẹp 11 trang Admin cũ dùng inline <style> như
    banner, bao_cao, cau_hinh, danh_gia, danh_muc, duyet_san_pham,
    khieu_nai, san_pham, shop, tai_chinh, thong_ke)
   ===================================================================== */
main.bs-admin-content > h1,
main.bs-admin-content > h2,
main.bs-admin-content > div > h1:not(.ops-hero h1),
main.bs-admin-content > div > h2:not(.ops-hero h2):not(.ad-heading h2):not(.ad-profile h2) {
  font-family: var(--font-serif, "Lora", Georgia, serif);
  color: var(--primary-deep, #0b3f3c);
  font-weight: 700;
  margin: 0 0 14px;
  padding-bottom: 10px;
  border-bottom: 1px solid var(--border, #e2dacb);
  position: relative;
}
main.bs-admin-content > h2::after,
main.bs-admin-content > div > h2:not(.ops-hero h2):not(.ad-heading h2):not(.ad-profile h2)::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -1px;
  width: 64px;
  height: 2px;
  background: var(--primary, #0f766e);
}

main.bs-admin-content table:not(.ad-table):not(.nv-table) {
  width: 100%;
  border-collapse: collapse;
  background: var(--surface, #fffdf9) !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
}
main.bs-admin-content table:not(.ad-table):not(.nv-table) th {
  background: var(--bg-warm, #efe9dc) !important;
  color: var(--primary-deep, #0b3f3c) !important;
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  padding: 12px 14px !important;
  border-bottom: 1.5px solid var(--border-strong, #cfc4b0) !important;
  white-space: nowrap;
}
main.bs-admin-content table:not(.ad-table):not(.nv-table) td {
  padding: 12px 14px !important;
  border-bottom: 1px solid var(--border-soft, #ece6d9) !important;
  font-size: 13px;
  vertical-align: middle;
}
main.bs-admin-content table:not(.ad-table):not(.nv-table) tbody tr:hover {
  background: var(--primary-soft, #e3f1ee) !important;
}
main.bs-admin-content table:not(.ad-table):not(.nv-table) tbody tr:last-child td {
  border-bottom: 0 !important;
}

main.bs-admin-content input[type="text"],
main.bs-admin-content input[type="search"],
main.bs-admin-content input[type="number"],
main.bs-admin-content input[type="email"],
main.bs-admin-content input[type="password"],
main.bs-admin-content input[type="date"],
main.bs-admin-content input[type="datetime-local"],
main.bs-admin-content select,
main.bs-admin-content textarea {
  border: 1px solid var(--border-strong, #cfc4b0);
  border-radius: 8px;
  background: var(--bg-soft, #faf8f4);
  color: var(--text, #1c1917);
  transition: border-color 0.16s, box-shadow 0.16s, background 0.16s;
}
main.bs-admin-content input:focus,
main.bs-admin-content select:focus,
main.bs-admin-content textarea:focus {
  outline: none;
  background: #fff;
  border-color: var(--primary, #0f766e);
  box-shadow: 0 0 0 3px var(--primary-soft, #e3f1ee);
}

main.bs-admin-content .card,
main.bs-admin-content .box,
main.bs-admin-content .panel,
main.bs-admin-content .stat-card,
main.bs-admin-content .summary-card,
main.bs-admin-content .filter-bar,
main.bs-admin-content .filter-box,
main.bs-admin-content .form-card,
main.bs-admin-content .admin-card {
  background: var(--surface, #fffdf9) !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-radius: 12px !important;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
}
main.bs-admin-content .stat-card,
main.bs-admin-content .summary-card {
  border-top: 3px solid var(--primary, #0f766e) !important;
  transition: transform 0.18s ease, box-shadow 0.18s ease;
}
main.bs-admin-content .stat-card:hover,
main.bs-admin-content .summary-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 22px -10px rgba(15, 118, 110, 0.22);
}

main.bs-admin-content button[type="submit"]:not(.btn-danger):not(.ad-btn-danger):not(.btn-outline):not(.ad-btn-warning) {
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.16s ease;
}

@media (max-width: 1000px) {
  .ad-filter { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .ad-filter input[type=text] { grid-column: 1 / -1; }
  .ad-two { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .ad-filter, .ad-form-grid { grid-template-columns: 1fr; }
  .ad-filter input[type=text] { grid-column: auto; }
  .ad-heading { padding: 14px 16px; }
  .ad-heading h2 { font-size: 20px; }
}

/* === V5 UNIFIED FULL-WIDTH & LEGACY bs-*-* ADMIN POLISH === */
.ad-page,
.nv-page,
main.bs-admin-content > div[class^="bs-"][class$="-page"] {
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
  box-sizing: border-box !important;
}

/* Remove stray pseudo underline on headings */
main.bs-admin-content > h2::after,
main.bs-admin-content > div > h2::after {
  display: none !important;
  content: none !important;
}

/* Unified classic bookstore card heading across ALL 16 Admin pages */
main.bs-admin-content [class^="bs-"][class$="-heading"] {
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: center;
  margin: 0 0 20px !important;
  padding: 18px 22px !important;
  background: var(--surface, #fffdf9) !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-left: 4px solid var(--primary, #0f766e) !important;
  border-radius: 12px !important;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06) !important;
}
main.bs-admin-content [class^="bs-"][class$="-heading"] h2 {
  margin: 0 0 5px !important;
  padding: 0 !important;
  border: 0 !important;
  font-family: var(--font-serif, "Lora", Georgia, serif) !important;
  font-size: 24px !important;
  font-weight: 700 !important;
  color: var(--primary-deep, #0b3f3c) !important;
  line-height: 1.25 !important;
}
main.bs-admin-content [class^="bs-"][class$="-heading"] p {
  margin: 0 !important;
  color: var(--text-secondary, #57534e) !important;
  font-size: 13.5px !important;
}
main.bs-admin-content [class^="bs-"][class*="-heading-label"] {
  display: inline-block;
  margin-top: 8px;
  font-size: 12px;
  font-weight: 600;
  color: var(--primary-dark, #115e59);
}

/* Unified Filter Toolbars */
main.bs-admin-content form[class^="bs-"][class$="-filter"] {
  background: var(--surface, #fffdf9) !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-radius: 12px !important;
  padding: 15px 18px !important;
  margin-bottom: 18px !important;
  box-shadow: 0 2px 8px rgba(28, 25, 23, 0.04) !important;
}

/* Unified Table Wraps (no awkward double borders) */
main.bs-admin-content div[class^="bs-"][class$="-table-wrap"] {
  background: var(--surface, #fffdf9) !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-radius: 13px !important;
  overflow-x: auto !important;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06) !important;
}
main.bs-admin-content div[class^="bs-"][class$="-table-wrap"] > table {
  border: 0 !important;
  border-radius: 0 !important;
  box-shadow: none !important;
  margin: 0 !important;
}

/* Unified Stat Cards & Approval Product Cards */
main.bs-admin-content div[class^="bs-"][class$="-stat"],
main.bs-admin-content article[class^="bs-"][class$="-product"] {
  background: var(--surface, #fffdf9) !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-top: 3px solid var(--primary, #0f766e) !important;
  border-radius: 12px !important;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06) !important;
}
main.bs-admin-content [class^="bs-"][class$="-section-title"],
main.bs-admin-content [class^="bs-"][class$="-section-header"] {
  padding-bottom: 10px !important;
  margin-bottom: 14px !important;
  border-bottom: 1px solid var(--border-soft, #ece6d9) !important;
}
main.bs-admin-content [class^="bs-"][class$="-btn-primary"] {
  background: var(--primary, #0f766e) !important;
  border-color: var(--primary, #0f766e) !important;
  color: #fffdf9 !important;
  border-radius: 8px !important;
}
main.bs-admin-content [class^="bs-"][class$="-btn-primary"]:hover {
  background: var(--primary-dark, #115e59) !important;
}

</style>
