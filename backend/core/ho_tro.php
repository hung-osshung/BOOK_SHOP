<?php
/* ==================== NHÂN VIÊN & HỖ TRỢ: HÀM DÙNG CHUNG ==================== */

const HO_TRO_LOAI = [
    'don_hang'  => 'Đơn hàng',
    'thanh_toan'=> 'Thanh toán',
    'tai_khoan' => 'Tài khoản',
    'shop'      => 'Shop / Người bán',
    'khac'      => 'Khác',
];

const HO_TRO_TRANG_THAI = [
    'moi'        => 'Chờ tiếp nhận',
    'dang_xu_ly' => 'Đang xử lý',
    'da_dong'    => 'Đã đóng',
];

const HO_TRO_TOI_DA_DANG_MO = 5;   // mỗi người dùng tối đa 5 yêu cầu chưa đóng

/** admin hoặc nhân viên */
function la_noi_bo($u): bool {
    return $u && in_array($u['vai_tro'], ['admin', 'nhan_vien'], true);
}

/** Ghi nhật ký công việc (dùng chung bảng lich_su_xu_ly với admin) */
function ghi_lich_su_xu_ly($nguoi_xu_ly_id, $loai, $doi_tuong_id, $hanh_dong, $ly_do = null) {
    q('INSERT INTO lich_su_xu_ly (admin_id, loai_doi_tuong, doi_tuong_id, hanh_dong, ly_do) VALUES (?, ?, ?, ?, ?)',
        [$nguoi_xu_ly_id, $loai, $doi_tuong_id, $hanh_dong, $ly_do !== null ? mb_substr($ly_do, 0, 255) : null]);
}

/** Nhân viên nhận 1 yêu cầu. Atomic: 2 người bấm cùng lúc chỉ 1 người thắng. */
function ho_tro_nhan(int $id, array $nv): bool {
    $n = q("UPDATE ho_tro SET nhan_vien_id = ?, trang_thai = 'dang_xu_ly'
            WHERE id = ? AND trang_thai = 'moi' AND nhan_vien_id IS NULL",
            [$nv['id'], $id])->rowCount();
    if ($n > 0) {
        ghi_lich_su_xu_ly($nv['id'], 'ho_tro', $id, 'nhan');
        $t = q('SELECT nguoi_dung_id, tieu_de FROM ho_tro WHERE id = ?', [$id])->fetch();
        if ($t) tao_thong_bao($t['nguoi_dung_id'], 'Yêu cầu hỗ trợ đã được tiếp nhận',
            '#' . $id . ' ' . $t['tieu_de'] . ' — nhân viên ' . $nv['ho_ten'] . ' đang xử lý.',
            '/tai_khoan/ho_tro_chi_tiet.php?id=' . $id);
    }
    return $n > 0;
}

/** Trả các yêu cầu nhân viên đang giữ về hàng chờ (khi khóa / hạ quyền nhân viên) */
function ho_tro_tra_ve_hang_doi(int $nhan_vien_id): int {
    return q("UPDATE ho_tro SET nhan_vien_id = NULL, trang_thai = 'moi', cho_phan_hoi_tu = 'nhan_vien'
              WHERE nhan_vien_id = ? AND trang_thai = 'dang_xu_ly'", [$nhan_vien_id])->rowCount();
}
