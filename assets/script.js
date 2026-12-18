// Pop-up konfirmasi sebelum menghapus data
function konfirmasiHapus(nama) {
  return confirm("Yakin ingin menghapus data \"" + nama + "\"?");
}

// Validasi form tambah / ubah
function validasiForm(form) {
  var nama = form.nama.value.trim();
  var umur = form.umur.value;
  var jenis = form.jenis.value;

  if (nama === "") { alert("Nama tidak boleh kosong!"); form.nama.focus(); return false; }
  if (umur === "" || umur < 0) { alert("Umur harus diisi dengan angka yang valid!"); form.umur.focus(); return false; }
  if (jenis === "") { alert("Pilih jenis hewan!"); form.jenis.focus(); return false; }
  return true;
}
