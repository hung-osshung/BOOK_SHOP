<style>
/* =====================================================================
   BOOK SHOP — RICH CLASSIC BOOKSTORE STAFF UI (V4)
   Đồng bộ toàn bộ giao diện Nhân viên (Tổng quan, Việc được giao, Hỗ trợ, Chi tiết yêu cầu)
   ===================================================================== */
.nv-page { width: 100%; max-width: none; margin: 0; color: var(--text, #1c1917); }
.nv-page h2:not(.ops-hero h2) {
  margin: 0 0 6px;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 24px;
  font-weight: 700;
  color: var(--primary-deep, #0b3f3c);
}
.nv-sub { color: var(--text-secondary, #57534e); margin: 0 0 20px; font-size: 13.5px; }

.nv-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
  gap: 13px;
  margin-bottom: 22px;
}
.nv-card {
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
a.nv-card:hover {
  transform: translateY(-2px);
  border-color: var(--primary, #0f766e);
  box-shadow: 0 10px 22px -10px rgba(15, 118, 110, 0.24);
}
.nv-card b {
  display: block;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 28px;
  color: var(--primary-deep, #0b3f3c);
  line-height: 1.1;
  margin-bottom: 4px;
}
.nv-card.red { border-top-color: #b91c1c; }
.nv-card.red b { color: #b91c1c; }
.nv-card span { font-size: 12.5px; color: var(--text-secondary, #57534e); font-weight: 500; }

.nv-box {
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-radius: 13px;
  padding: 20px 22px;
  margin-bottom: 18px;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
}
.nv-box > strong:first-child {
  display: block;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  font-size: 17px;
  color: var(--primary-deep, #0b3f3c);
  padding-bottom: 10px;
  margin-bottom: 12px;
  border-bottom: 1px solid var(--border-soft, #ece6d9);
}

.nv-tabs {
  display: inline-flex;
  gap: 6px;
  flex-wrap: wrap;
  margin-bottom: 18px;
  padding: 6px;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-radius: 11px;
  box-shadow: 0 2px 6px rgba(28, 25, 23, 0.04);
}
.nv-tabs a {
  padding: 7px 14px;
  border: 1px solid transparent;
  border-radius: 8px;
  text-decoration: none;
  color: var(--text-secondary, #57534e);
  font-size: 13px;
  font-weight: 600;
  background: transparent;
  transition: all 0.16s ease;
}
.nv-tabs a:hover { background: var(--bg-warm, #efe9dc); color: var(--primary-deep, #0b3f3c); }
.nv-tabs a.active {
  background: var(--primary, #0f766e);
  color: #fffdf9;
  border-color: var(--primary, #0f766e);
  box-shadow: 0 4px 10px -4px rgba(15, 118, 110, 0.45);
}

.nv-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-table th {
  text-align: left;
  padding: 12px 14px;
  background: var(--bg-warm, #efe9dc);
  border-bottom: 1.5px solid var(--border-strong, #cfc4b0);
  font-size: 11.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--primary-deep, #0b3f3c);
  white-space: nowrap;
}
.nv-table td {
  padding: 13px 14px;
  border-bottom: 1px solid var(--border-soft, #ece6d9);
  vertical-align: middle;
}
.nv-table tbody tr:last-child td { border-bottom: 0; }
.nv-table tbody tr:hover { background: var(--primary-soft, #e3f1ee); }
.nv-table a { color: var(--primary-deep, #0b3f3c); font-weight: 600; }
.nv-table a:hover { color: var(--primary, #0f766e); text-decoration: underline; }
.nv-wrap { overflow-x: auto; border-radius: 10px; border: 1px solid var(--border-soft, #ece6d9); }

.nv-tag {
  display: inline-flex;
  align-items: center;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 11.5px;
  font-weight: 700;
  background: var(--bg-warm, #efe9dc);
  color: var(--text-secondary, #57534e);
  white-space: nowrap;
}
.nv-tag.moi { background: #fef3c7; color: #92400e; }
.nv-tag.dang_xu_ly { background: var(--primary-soft, #e3f1ee); color: var(--primary-dark, #115e59); }
.nv-tag.da_dong { background: #ece6d9; color: #57534e; }
.nv-tag.hot { background: #fde8e8; color: #991b1b; }

/* Chat Bubbles (Hỗ trợ chi tiết) */
.nv-msg {
  padding: 13px 16px;
  border-radius: 12px 12px 12px 3px;
  margin-bottom: 12px;
  background: var(--bg-soft, #faf8f4);
  border: 1px solid var(--border, #e2dacb);
  max-width: 82%;
  white-space: pre-wrap;
  overflow-wrap: anywhere;
  font-size: 13.5px;
  line-height: 1.55;
  box-shadow: 0 2px 6px rgba(28, 25, 23, 0.04);
}
.nv-msg.minh {
  background: var(--primary-soft, #e3f1ee);
  border-color: rgba(15, 118, 110, 0.25);
  border-radius: 12px 12px 3px 12px;
  margin-left: auto;
}
.nv-msg small {
  display: block;
  color: var(--text-muted, #8c8277);
  margin-bottom: 5px;
  font-size: 11px;
  font-weight: 600;
}

.nv-form label {
  display: block;
  font-weight: 700;
  font-size: 12px;
  color: var(--primary-deep, #0b3f3c);
  margin: 12px 0 6px;
}
.nv-form input,
.nv-form select,
.nv-form textarea {
  width: 100%;
  box-sizing: border-box;
  padding: 10px 12px;
  border: 1px solid var(--border-strong, #cfc4b0);
  border-radius: 8px;
  font: inherit;
  font-size: 13px;
  background: var(--bg-soft, #faf8f4);
}
.nv-form input:focus,
.nv-form select:focus,
.nv-form textarea:focus {
  outline: none;
  background: #fff;
  border-color: var(--primary, #0f766e);
  box-shadow: 0 0 0 3px var(--primary-soft, #e3f1ee);
}
.nv-form textarea { min-height: 110px; resize: vertical; }
.nv-row { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
.nv-row form { margin: 0; }

.nv-two { display: grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap: 18px; align-items: start; }
@media (max-width: 850px) { .nv-two { grid-template-columns: 1fr; } }

.nv-info p {
  margin: 0 0 10px;
  padding-bottom: 8px;
  border-bottom: 1px dashed var(--border, #e2dacb);
  font-size: 13px;
  overflow-wrap: anywhere;
}
.nv-info p:last-child { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }
.nv-info b {
  display: block;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  color: var(--text-muted, #8c8277);
  margin-bottom: 2px;
}

.nv-page .btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 36px;
  padding: 0 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
}
.nv-page .btn-outline {
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border-strong, #cfc4b0);
  color: var(--text, #1c1917) !important;
}
.nv-page .btn-outline:hover {
  border-color: var(--primary, #0f766e);
  background: var(--primary-soft, #e3f1ee);
  color: var(--primary-deep, #0b3f3c) !important;
}

/* === V5 FULL-WIDTH & FLUSH TABLE POLISH (NHÂN VIÊN) === */
.nv-page { width: 100% !important; max-width: none !important; margin: 0 !important; }
.nv-page > h2 {
  padding: 16px 20px 4px !important;
  margin: 0 !important;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-left: 4px solid var(--primary, #0f766e);
  border-bottom: 0;
  border-radius: 12px 12px 0 0;
  font-family: var(--font-serif, "Lora", Georgia, serif);
  color: var(--primary-deep, #0b3f3c);
}
.nv-page > h2 + .nv-sub {
  padding: 0 20px 15px !important;
  margin: 0 0 18px !important;
  background: var(--surface, #fffdf9);
  border: 1px solid var(--border, #e2dacb);
  border-left: 4px solid var(--primary, #0f766e);
  border-top: 0;
  border-radius: 0 0 12px 12px;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06);
}
/* Flush table inside .nv-box.nv-wrap (fixes double-border floating header!) */
.nv-box.nv-wrap {
  padding: 0 !important;
  overflow-x: auto !important;
  border: 1px solid var(--border, #e2dacb) !important;
  border-radius: 13px !important;
  background: var(--surface, #fffdf9) !important;
  box-shadow: 0 3px 12px -4px rgba(28, 25, 23, 0.06) !important;
}
.nv-box.nv-wrap .nv-table {
  margin: 0 !important;
  border: 0 !important;
}

</style>
