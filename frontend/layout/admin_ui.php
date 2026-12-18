<style>
/* ===== GIAO DIỆN QUẢN TRỊ DÙNG CHUNG (admin + nhân viên) ===== */
.ad-page{color:var(--text,#1c1917);max-width:1180px}
.ad-heading{margin-bottom:24px}
.ad-heading h2{margin:0 0 8px;font-size:25px;font-weight:750}
.ad-heading p{margin:0;color:var(--text-secondary,#57534e)}
.ad-back{display:inline-block;margin-bottom:14px;color:var(--primary,#0f766e);text-decoration:none;font-weight:650;font-size:13px}
.ad-back:hover{text-decoration:underline}

/* nút */
.ad-btn{display:inline-flex;justify-content:center;align-items:center;min-height:40px;padding:0 16px;border:1px solid var(--border,#e7e5e4);border-radius:8px;background:#fff;color:var(--text,#1c1917);text-decoration:none;font:inherit;font-size:13px;font-weight:650;cursor:pointer;white-space:nowrap}
.ad-btn:hover{border-color:var(--primary,#0f766e)}
.ad-btn-sm{min-height:34px;padding:0 12px;font-size:12px}
.ad-btn-primary{background:var(--primary,#0f766e);border-color:var(--primary,#0f766e);color:#fff}
.ad-btn-primary:hover{background:var(--primary-hover,#0d9488);color:#fff}
.ad-btn-danger{background:#fee2e2;border-color:#fecaca;color:#991b1b}
.ad-btn-danger:hover{background:#dc2626;border-color:#dc2626;color:#fff}
.ad-btn-warning{background:#fef3c7;border-color:#fde68a;color:#92400e}
.ad-btn-warning:hover{border-color:#d97706}
.ad-actions{display:flex;align-items:center;flex-wrap:wrap;gap:8px}
.ad-actions form{margin:0}
/* nút đỏ cho các trang hỗ trợ cũ dùng .btn */
.btn.btn-danger{background:#fee2e2;color:#991b1b !important;border:1px solid #fecaca}
.btn.btn-danger:hover{background:#dc2626;color:#fff !important;border-color:#dc2626}

/* bộ lọc & form */
.ad-filter{display:grid;grid-template-columns:minmax(220px,1.5fr) repeat(2,minmax(150px,1fr)) auto auto;gap:12px;align-items:center;padding:18px;margin-bottom:24px;background:var(--surface,#fff);border:1px solid var(--border,#e7e5e4);border-radius:14px}
.ad-filter input,.ad-filter select,.ad-form input,.ad-form select,.ad-form textarea{width:100%;min-width:0;box-sizing:border-box;padding:0 12px;height:42px;border:1px solid var(--border,#e7e5e4);border-radius:8px;background:#fff;color:var(--text,#1c1917);font:inherit}
.ad-form textarea{height:auto;min-height:96px;padding:10px 12px;resize:vertical}
.ad-filter input:focus,.ad-filter select:focus,.ad-form input:focus,.ad-form select:focus,.ad-form textarea:focus{outline:2px solid var(--primary-soft,#ccfbf1);border-color:var(--primary,#0f766e)}
.ad-form label{display:block;margin:0 0 6px;font-size:12px;font-weight:700;color:var(--text-secondary,#57534e)}
.ad-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 16px}
.ad-form-grid .full{grid-column:1/-1}

/* khối / thẻ */
.ad-card{background:var(--surface,#fff);border:1px solid var(--border,#e7e5e4);border-radius:14px;padding:20px;margin-bottom:20px}
.ad-card h3{margin:0 0 14px;font-size:17px;font-weight:750}
.ad-section-title{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:0 0 14px}
.ad-section-title h3{margin:0;font-size:19px;font-weight:750}
.ad-count{color:var(--text-secondary,#57534e);font-size:13px}
.ad-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:24px}
.ad-stat{display:block;background:var(--surface,#fff);border:1px solid var(--border,#e7e5e4);border-radius:14px;padding:16px;text-decoration:none;color:var(--text,#1c1917)}
a.ad-stat:hover{border-color:var(--primary,#0f766e)}
.ad-stat b{display:block;font-size:28px;line-height:1.1;color:var(--primary,#0f766e)}
.ad-stat.red b{color:#b91c1c}
.ad-stat span{font-size:13px;color:var(--text-secondary,#57534e)}
.ad-two{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.4fr);gap:20px;align-items:start}
.ad-info{margin:0}
.ad-info div{display:flex;justify-content:space-between;gap:16px;padding:9px 0;border-bottom:1px solid var(--border-soft,#f0eeea);font-size:13px}
.ad-info div:last-child{border-bottom:0}
.ad-info dt{color:var(--text-secondary,#57534e)}
.ad-info dd{margin:0;font-weight:650;text-align:right;overflow-wrap:anywhere}

/* bảng */
.ad-table-wrap{overflow-x:auto;background:var(--surface,#fff);border:1px solid var(--border,#e7e5e4);border-radius:14px}
.ad-card .ad-table-wrap{border:0;border-radius:0}
.ad-table{width:100%;border-collapse:collapse}
.ad-table th{padding:15px 14px;background:var(--bg-soft,#faf8f4);color:var(--text-secondary,#57534e);font-size:12px;font-weight:750;text-align:left;white-space:nowrap;border-bottom:1px solid var(--border,#e7e5e4)}
.ad-table td{padding:14px;border-bottom:1px solid var(--border-soft,#f0eeea);font-size:13px;vertical-align:middle}
.ad-table tbody tr:last-child td{border-bottom:0}
.ad-table tbody tr:hover{background:var(--bg-soft,#faf8f4)}
.ad-table small{color:var(--text-secondary,#57534e)}
.ad-id{color:var(--text-muted,#a8a29e);font-weight:700}
.ad-name{font-weight:700}
.ad-name a{color:inherit;text-decoration:none}
.ad-name a:hover{color:var(--primary,#0f766e);text-decoration:underline}
.ad-empty{padding:36px !important;color:var(--text-secondary,#57534e);text-align:center}
.ad-self{color:var(--text-muted,#a8a29e);font-size:12px;white-space:nowrap}

/* nhãn trạng thái */
.ad-badge{display:inline-flex;align-items:center;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:700;white-space:nowrap;background:#f5f5f4;color:#57534e}
.ad-badge.active,.ad-badge.xong{background:#dcfce7;color:#166534}
.ad-badge.locked,.ad-badge.danger,.ad-badge.cao{background:#fee2e2;color:#991b1b}
.ad-badge.warning,.ad-badge.moi,.ad-badge.trung_binh{background:#fef3c7;color:#92400e}
.ad-badge.info,.ad-badge.dang_lam{background:#dbeafe;color:#1e40af}
.ad-badge.role{background:var(--primary-soft,#ccfbf1);color:var(--primary-dark,#115e59)}
.ad-badge.muted,.ad-badge.da_huy,.ad-badge.thap{background:#e7e5e4;color:#57534e}

.ad-avatar{display:inline-flex;align-items:center;justify-content:center;width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,var(--primary,#0f766e),var(--primary-dark,#115e59));color:#fff;font-size:26px;font-weight:800;object-fit:cover;flex:0 0 64px}
.ad-profile{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:22px}
.ad-profile h2{margin:0 0 6px;font-size:24px;font-weight:750}
.ad-profile .grow{flex:1;min-width:200px}

@media (max-width:1000px){.ad-filter{grid-template-columns:repeat(2,minmax(0,1fr))}.ad-filter input[type=text]{grid-column:1/-1}.ad-two{grid-template-columns:1fr}}
@media (max-width:600px){.ad-filter,.ad-form-grid{grid-template-columns:1fr}.ad-filter input[type=text]{grid-column:auto}.ad-heading h2{font-size:21px}}
</style>
