<style>
/* Giao diện trang nhân viên: dùng chung màu/bo góc/nút với khu quản trị (xem admin_ui.php) */
.nv-page{max-width:1180px;margin:0 auto;color:var(--text,#1c1917)}
.nv-page h2{margin:0 0 8px;font-size:25px;font-weight:750}
.nv-sub{color:var(--text-secondary,#57534e);margin:0 0 24px;font-size:14px}
.nv-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin-bottom:24px}
.nv-card{display:block;background:var(--surface,#fff);border:1px solid var(--border,#e7e5e4);border-radius:14px;padding:16px;text-decoration:none;color:var(--text,#1c1917)}
a.nv-card:hover{border-color:var(--primary,#0f766e)}
.nv-card b{display:block;font-size:28px;color:var(--primary,#0f766e);line-height:1.1}
.nv-card.red b{color:#b91c1c}
.nv-card span{font-size:13px;color:var(--text-secondary,#57534e)}
.nv-box{background:var(--surface,#fff);border:1px solid var(--border,#e7e5e4);border-radius:14px;padding:20px;margin-bottom:20px}
.nv-tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px}
.nv-tabs a{padding:8px 14px;border:1px solid var(--border,#e7e5e4);border-radius:20px;text-decoration:none;color:var(--text-secondary,#57534e);font-size:13px;font-weight:650;background:#fff}
.nv-tabs a:hover{border-color:var(--primary,#0f766e)}
.nv-tabs a.active{background:var(--primary,#0f766e);color:#fff;border-color:var(--primary,#0f766e)}
.nv-table{width:100%;border-collapse:collapse;font-size:13px}
.nv-table th{text-align:left;padding:14px;background:var(--bg-soft,#faf8f4);border-bottom:1px solid var(--border,#e7e5e4);font-size:12px;font-weight:750;color:var(--text-secondary,#57534e);white-space:nowrap}
.nv-table td{padding:14px;border-bottom:1px solid var(--border-soft,#f0eeea);vertical-align:middle}
.nv-table tbody tr:hover{background:var(--bg-soft,#faf8f4)}
.nv-wrap{overflow-x:auto}
.nv-tag{display:inline-flex;align-items:center;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:700;background:#f5f5f4;color:#57534e;white-space:nowrap}
.nv-tag.moi{background:#fef3c7;color:#92400e}.nv-tag.dang_xu_ly{background:#dbeafe;color:#1e40af}.nv-tag.da_dong{background:#e7e5e4;color:#57534e}
.nv-tag.hot{background:#fee2e2;color:#991b1b}
.nv-msg{padding:12px 14px;border-radius:10px;margin-bottom:10px;background:#f5f5f4;max-width:85%;white-space:pre-wrap;overflow-wrap:anywhere}
.nv-msg.minh{background:var(--primary-soft,#ccfbf1);margin-left:auto}
.nv-msg small{display:block;color:var(--text-secondary,#57534e);margin-bottom:4px;font-size:11px}
.nv-form label{display:block;font-weight:700;font-size:12px;color:var(--text-secondary,#57534e);margin:12px 0 6px}
.nv-form input,.nv-form select,.nv-form textarea{width:100%;box-sizing:border-box;padding:9px 12px;border:1px solid var(--border,#e7e5e4);border-radius:8px;font:inherit;background:#fff}
.nv-form input:focus,.nv-form select:focus,.nv-form textarea:focus{outline:2px solid var(--primary-soft,#ccfbf1);border-color:var(--primary,#0f766e)}
.nv-form textarea{min-height:110px;resize:vertical}
.nv-row{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px}
.nv-row form{margin:0}
.nv-two{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:20px}
@media(max-width:800px){.nv-two{grid-template-columns:1fr}}
.nv-info p{margin:0 0 8px;font-size:13px;overflow-wrap:anywhere}
.nv-info b{display:block;font-size:12px;color:var(--text-secondary,#57534e)}
/* nút của trang hỗ trợ: cùng kiểu với nút quản trị */
.nv-page .btn{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 14px;border-radius:8px;font-size:13px;font-weight:650}
.nv-page .btn-outline{background:#fff;border:1px solid var(--border,#e7e5e4);color:var(--text,#1c1917) !important}
.nv-page .btn-outline:hover{border-color:var(--primary,#0f766e)}
</style>
