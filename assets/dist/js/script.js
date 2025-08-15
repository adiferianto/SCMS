const flashData = $('.flash-data').data('flashdata');

if (flashData) {
  Swal.fire(
    'Kerja Bagus',
    flashData,
    'success'
  )
}

// tombol hapus
$('.tombol-hapus').on('click', function (e) {
  e.preventDefault();
  const href = $(this).attr('href');

  Swal.fire({
    title: 'Apakah anda yakin?',
    text: "Data Akan Dihapus!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, delete it!'
  }).then((result) => {
    if (result.isConfirmed) {
      Swal.fire(
        'Deleted!',
        'Your file has been deleted.',
        'success'
      )

      document.location.href = href;
    }
  })

});


// Add More Inventaris
// $(document).ready(function () {
  // var i = 1;
  // $('#add').click(function () {
  //   i++;
  //   $('#dynamic_field').append('<div id="row' + i + '">' +
  //     '<div class="row form-group">' +
  //     '<div class="col-md-2 col-sm-12">' +
  //     '<label for="id_pegawai"> Nama</label>' +
  //     '<select class = "form-control theSelect "name="id_pegawai[] "id="id_pegawai">' +
  //     '<option value = "" >--- Pilih Nama Pegawai---</option>' +
  //     '<?php foreach ($pegawai as $p) : ?>' +
  //     '<option value="<?= $p->id_pegawai; ?>" ><?= $p->nip; ?> | <?= $p->nama; ?></option>' +
  //     '<?php endforeach; ?>' +
  //     '</select>' +
  //     '</div>' +

  //     '<div class="col-md-2 col-sm-12">' +
  //     '<label for="nama_item">Nama Item</label>' +
  //     '<input type="text" class="form-control" name="nama_item[]" id="nama_item">' +
  //     '</div>' +

  //     '<div class="col-md-2 col-sm-12">' +
  //     '<label for="tanggal_terima">Tanggal Terima</label>' +
  //     '<div class="input-group mb-3">' +
  //     '<div class="input-group-prepend">' +
  //     '<span class="input-group-text">' +
  //     '<i class="far fa-calendar-alt"></i>' +
  //     '</span>' +
  //     '</div>' +
  //     '<input type="date" class="form-control" name="tanggal_terima[]" id="tanggal_terima">' +
  //     '</div>' +
  //     '</div>' +

  //     '<div class="col-md-2 col-sm-12">' +
  //     '<label for="tanggal_kembali">Tanggal Kembali</label>' +
  //     '<div class="input-group mb-3">' +
  //     '<div class="input-group-prepend">' +
  //     '<span class="input-group-text">' +
  //     '<i class="far fa-calendar-alt"></i>' +
  //     '</span>' +
  //     '</div>' +
  //     '<input type="date" class="form-control" name="tanggal_kembali[]" id="tanggal_kembali">' +
  //     '</div>' +
  //     '</div>' +

  //     '<div class="col-md-3 col-sm-12">' +
  //     '<label for="keterangan">Keterangan</label>' +
  //     '<input type="text" class="form-control" name="keterangan[]" id="keterangan">' +
  //     '</div>' +

  //     '<div class="col-md-1 col-sm-12">' +
  //     '<label for="">Hapus</label>' +
  //     '<button type="button" class="btn btn-danger btn-block btn-remove" name="remove" id="' + i + '"><i class="fas fa-trash"></i></button>' +
  //     '</div>' +
  //     '</div>');
  // });

  // $(document).on('click', '.btn-remove', function () {
  //   var button_id = $(this).attr("id");
  //   var res = confirm('Apakah Kamu Yakin Mau Menghapus Ini ?');
  //   if (res == true) {
  //     $('#row' + button_id + '').remove();
  //     $('#' + button_id + '').remove();
  //   }
  // });
// });