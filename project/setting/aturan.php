<?php
/**
 * Aturan bisnis sistem SIMAMPAR-BB.
 * Aturan bertanda [ASUMSI] belum dikonfirmasi Perumda dan dapat disesuaikan di sini.
 */

// [ASUMSI] Nilai kondisi_barang yang dianggap rusak dan boleh diajukan pemusnahan
// Nilai di DB saat ini: 'B' (Baik), 'KB' (Kurang Baik), 'RB' (Rusak Berat)
define('KONDISI_BARANG_RUSAK', ['RB']);

// [ASUMSI] Batas maksimal ukuran file foto lampiran (2 MB)
define('MAX_FOTO_BYTES', 2 * 1024 * 1024);

// [ASUMSI] Format awalan nomor Berita Acara Pemusnahan: BA-PMS/{urut}/{bulan}/{tahun}
define('PREFIX_NO_BA_PEMUSNAHAN', 'BA-PMS');
