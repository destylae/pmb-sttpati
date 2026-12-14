// Call the dataTables jQuery plugin
// Dijalankan hanya jika elemen #dataTable benar-benar ada di halaman,
// supaya tidak memunculkan error di halaman yang tidak punya tabel.
$(document).ready(function () {
  var tabel = $('#dataTable');
  if (tabel.length) {
    tabel.DataTable();
  }
});
