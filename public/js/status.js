/**
 * Auto-fill catatan tanggapan Guru BK berdasarkan status yang dipilih.
 */
$(function () {
  var STATUS_TEMPLATES = {
    diterima: 'Laporan telah diterima oleh Guru BK dan masuk antrean pemeriksaan.',
    diverifikasi: 'Laporan dan bukti pendukung telah diverifikasi oleh Guru BK.',
    diproses: 'Laporan valid dan sedang dalam proses tindak lanjut / konseling.',
    selesai: 'Kasus telah selesai ditangani. Silakan berikan evaluasi keamanan.',
    ditolak: 'Laporan ditolak karena bukti belum mencukupi. (Lengkapi alasan)'
  };

  $(document).on('change', 'select[name="status"]', function () {
    var $select = $(this);
    var $input = $select.closest('form').find('input[name="catatan"]');
    var current = $.trim($input.val());
    var isAuto = $input.data('auto-filled') === true || current === '';
    var val = $select.val();

    if (isAuto && STATUS_TEMPLATES[val]) {
      $input.val(STATUS_TEMPLATES[val]).data('auto-filled', true);
      if (val === 'ditolak') {
        $input.trigger('focus');
      }
    }
  });

  $(document).on('input', 'input[name="catatan"]', function () {
    $(this).data('auto-filled', false);
  });
});
