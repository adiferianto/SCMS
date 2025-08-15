<!-- jQuery -->
<script src="<?= base_url('assets/plugins/jquery/jquery.min.js'); ?>"></script>
<!-- jQuery UI 1.11.4 -->
<script src="<?= base_url('assets/plugins/jquery-ui/jquery-ui.min.js'); ?>"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="<?= base_url('assets/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
<!-- ChartJS -->
<script src="<?= base_url('assets/plugins/chart.js/Chart.min.js'); ?>"></script>
<!-- Sparkline -->
<!-- <script src="<?= base_url('assets/plugins/sparklines/sparkline.js'); ?>"></script> -->
<!-- JQVMap -->
<script src="<?= base_url('assets/plugins/jqvmap/jquery.vmap.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/jqvmap/maps/jquery.vmap.usa.js'); ?>"></script>
<!-- jQuery Knob Chart -->
<script src="<?= base_url('assets/plugins/jquery-knob/jquery.knob.min.js'); ?>"></script>
<!-- daterangepicker -->
<script src="<?= base_url('assets/plugins/moment/moment.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/daterangepicker/daterangepicker.js'); ?>"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?= base_url('assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js'); ?>"></script>
<!-- Summernote -->
<script src="<?= base_url('assets/plugins/summernote/summernote-bs4.min.js'); ?>"></script>
<!-- overlayScrollbars -->
<script src="<?= base_url('assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js'); ?>"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<!-- <script src="<?= base_url('assets/dist/js/pages/dashboard.js'); ?>"></script> -->
<!-- DataTables  & Plugins -->
<script src="<?= base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/dataTables.buttons.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/jszip/jszip.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/pdfmake/pdfmake.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/pdfmake/vfs_fonts.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.html5.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.print.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/datatables-buttons/js/buttons.colVis.min.js'); ?>"></script>
<!-- SweetAlert2 -->
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.all.min.js'); ?>"></script>
<script src="<?= base_url('assets/plugins/sweetalert2/sweetalert2.min.js'); ?>"></script>
<!-- Select -->
<script src="<?= base_url('assets/plugins/select2/js/select2.min.js') ?>"></script>
<!-- bs-custom-file-input -->
<script src="<?= base_url('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js'); ?>"></script>
<!-- AdminLTE App -->
<script src="<?= base_url('assets/dist/js/adminlte.js'); ?>"></script>
<!-- AdminLTE for demo purposes -->
<script src="<?= base_url('assets/dist/js/demo.js'); ?>"></script>
<!-- Script -->
<script src="<?= base_url('assets/dist/js/script.js'); ?>"></script>

<script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            // "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
            "buttons": ["excel", "colvis"],
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
        // ------------EXPORT DATA-----------
        // ------------PEGAWAI-------------
        $('#exp_pegawai').DataTable({
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'csv',
                    title: 'Data Customer',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                'colvis'
            ],
            columnDefs: [{
                targets: [1, 5, 6, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 26, 27],
                visible: false
            }]
        });

        // ------------PEGAWAI-------------
        $('#exp_masa_kerja').DataTable({
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'excel',
                    title: 'Data Masa Kerja',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                'colvis'
            ],
            columnDefs: [{
                targets: [3, 4, 5, 6, 7],
                visible: false
            }]
        });

        // --------------DATA ORDER-----------
        $('#exp_order').DataTable({
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'excel',
                    title: 'Data Order',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                'colvis'
            ],
            columnDefs: [{
                targets: [4, 7, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, , 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39, 40],
                visible: false
            }]
        });

        $('#exp_riwayat').DataTable({
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'excel',
                    title: 'Data Riwayat',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                'colvis'
            ],
            columnDefs: [{
                targets: [4, 7, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, , 25, 26, 27, 28, 29, 30, 31, 32, 33, 34, 35, 36, 37, 38, 39],
                visible: false
            }]
        });

        $('#exp_lab_dip').DataTable({
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'excel',
                    title: 'Data LAB DIP',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                'colvis'
            ],
            columnDefs: [{
                targets: [4, 7, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, , 25, 26, 27, 28, 29, 30, 31, 32, 33, 34],
                visible: false
            }]
        });

        // --------END OF EXPORT----------

        bsCustomFileInput.init();
    });

    // Select Option Jabatan
    $(document).ready(function() {

        $('#id_departemen').change(function() {
            var id_departemen = $(this).val();
            $.ajax({
                url: "<?php echo site_url('jabatan/getDivisi'); ?>",
                method: "POST",
                data: {
                    id_departemen: id_departemen
                },
                async: true,
                dataType: 'json',
                success: function(data) {

                    var html = '<option selected>---Pilih Divisi---<option>';
                    var i;
                    for (i = 0; i < data.length; i++) {
                        html += '<option value=' + data[i].id_divisi + '>' + data[i].nama_divisi + '</option>';
                    }
                    $('#id_divisi').html(html);

                }
            });
            return false;
        });

        $('#id_divisi').change(function() {
            var id_divisi = $(this).val();
            $.ajax({
                url: "<?php echo site_url('jabatan/getJabatan'); ?>",
                method: "POST",
                data: {
                    id_divisi: id_divisi
                },
                async: true,
                dataType: 'json',
                success: function(data) {

                    var html = '<option selected>---Pilih Divisi---<option>';
                    var i;
                    for (i = 0; i < data.length; i++) {
                        html += '<option value=' + data[i].id_jabatan + '>' + data[i].nama_jabatan + '</option>';
                    }
                    $('#id_jabatan').html(html);

                }
            });
            return false;
        });

        $('#periode').change(function() {
            var periode = $(this).val();
            $.ajax({
                url: "<?php echo site_url('cuti/getByPeriode'); ?>",
                method: "POST",
                data: {
                    periode: periode
                },
                async: true,
                dataType: 'json',
                success: function(data) {

                    var html = '<option selected>---Pilih Pegawai---<option>';
                    var i;
                    for (i = 0; i < data.length; i++) {
                        html += '<option value=' + data[i].id_cuti + '>' + data[i].id_cuti + '</option>';
                    }
                    $('#id_cuti').html(html);

                }
            });
            return false;
        });

    });

    // Tambah Data Inventaris
    $("#add").click(function() { //Ketika tombol tambah di klik
        var jumlah = parseInt($("#jumlah-form").val()); //Ambil jumlah data form pada text box jumlah form
        var nextform = jumlah + 1; //Tambah 1 untuk jumlah form nya

        //Kita akan menambahkan form dengan metode append
        //pada sebuah tag div yang kita beri id insert-form
        $("#insert-form").append('<b>Data Inventaris Ke : ' + nextform + '</b>' +
            '<div class="row form-group">' +
            '<div class="col-md-2 col-sm-12">' +
            '<label for="id_pegawai">Nama</label>' +
            '<input type="text" class="form-control" name="id_pegawai[]" id="id_pegawai">' +
            '</div>' +
            '<div class="col-md-2 col-sm-12">' +
            '<label for="nama_item">Nama Item</label>' +
            '<input type="text" class="form-control <?= form_error('nama_item') ? 'is-invalid' : ''; ?>" value="<?= set_value('nama_item'); ?>" name="nama_item[]" id="nama_item">' +
            '<small id="nama_item" class="form-text text-danger"><?= form_error('nama_item'); ?></small>' +
            '</div>' +
            '<div class="col-md-2 col-sm-12">' +
            '<label for="tanggal_terima">Tanggal Terima</label>' +
            '<div class="input-group mb-3">' +
            '<div class="input-group-prepend">' +
            '<span class="input-group-text">' +
            '<i class="far fa-calendar-alt"></i>' +
            '</span>' +
            '</div>' +
            '<input type="date" class="form-control <?= form_error('tanggal_terima') ? 'is-invalid' : ''; ?>" value="<?= set_value('tanggal_terima'); ?>" name="tanggal_terima[]" id="tanggal_terima">' +
            '</div>' +
            '<small id="tanggal_terima" class="form-text text-danger"><?= form_error('tanggal_terima'); ?></small>' +
            '</div>' +
            '<div class="col-md-2 col-sm-12">' +
            '<label for="tanggal_kembali">Tanggal Kembali</label>' +
            '<div class="input-group mb-3">' +
            '<div class="input-group-prepend">' +
            '<span class="input-group-text">' +
            '<i class="far fa-calendar-alt"></i>' +
            '</span>' +
            '</div>' +
            '<input type="date" class="form-control <?= form_error('tanggal_kembali') ? 'is-invalid' : ''; ?>" value="<?= set_value('tanggal_kembali'); ?>" name="tanggal_kembali[]" id="tanggal_kembali">' +
            '</div>' +
            '<small id="tanggal_kembali" class="form-text text-danger"><?= form_error('tanggal_kembali'); ?></small>' +
            '</div>' +
            '<div class="col-md-3 col-sm-12">' +
            '<label for="keterangan">Keterangan</label>' +
            '<input type="text" class="form-control <?= form_error('keterangan') ? 'is-invalid' : ''; ?>" value="<?= set_value('keterangan'); ?>" name="keterangan[]" id="keterangan">' +
            '<small id="keterangan" class="form-text text-danger"><?= form_error('keterangan'); ?></small>' +
            '</div>' +
            '</div>'
        );

        $("jumlah-form").val(nextform);
    });

    //Buat fungsi reset form
    // $("#btn-reset-form").click(function() {
    //     $("#insert-form").html("");
    //     $("#jumlah-form").val("1");
    // });
    $(document).on('click', '.btn-remove', function() {
        var button_id = $(this).attr("id");
        var res = confirm('Apakah Kamu Yakin Mau Menghapus Ini ?');
        if (res == true) {
            $('#row' + button_id + '').remove();
            $('#' + button_id + '').remove();
        }
    });

    // Select search
    $('.theSelect').select2();

    $('.bootstrap-select').select2();

    //<!-- Script Auto Sum Pre & Continous Dyeing -->
    function sum() {
        var qoNumberValue = document.getElementById('quantity_order').value;
        var mcNumberValue = document.getElementById('mtr_ctn').value;

        var jfcResult = parseInt(qoNumberValue) / parseInt(mcNumberValue);
        if (!isNaN(jfcResult)) {
            document.getElementById('jml_full_ctn').value = jfcResult;
        }

        var ecResult = parseInt(qoNumberValue) - (parseInt(mcNumberValue) * parseInt(jfcResult));
        if (!isNaN(ecResult)) {
            document.getElementById('end_ctn').value = ecResult;
        }

        var ptNumberValue = document.getElementById('positif').value;
        var tcNumberValue = parseInt(ecResult) + parseInt(ptNumberValue);
        if (tcNumberValue < 100) {
            document.getElementById('total_ctn').value = jfcResult + 0;
        } else {
            document.getElementById('total_ctn').value = jfcResult + 1;
        }


        var jigNumberValue = document.getElementById('jml_in_gudang').value;
        var inpNumberValur = document.getElementById('inp_total_in_gudang').value;

        var tigResult = parseFloat(jigNumberValue) * parseFloat(inpNumberValur);
        if (!isNaN(tigResult)) {
            document.getElementById('total_in_gudang').value = tigResult;
        }

    }

    function detail(id_pegawai) {

        $.ajax({
            url: "<?= base_url('cuti/detail') ?>",
            type: 'POST',
            data: {
                id_pegawai: id_pegawai
            },
            success: function(getreturn) {
                $('#cuti_tahunan').html(getreturn);
                $('#cuti_khusus').html(getreturn);
                $('#cuti_bersama').html(getreturn);
            }
        })
    }

    // Filter periode cuti
    $(document).ready(function() {
        $("#periode").change(function() {
            cuti();
        });
    });

    function cuti() {
        var periode = $("#periode").val();
        $.ajax({
            url: "<?= base_url('cuti/load_cuti') ?>",
            data: "periode=" + periode,
            success: function(data) {
                $(".cuti tbody").html(data)
            }
        });
    }

    // get Edit Product
    $('.btn-edit').on('click', function() {
        // get data from button edit
        const id_riwayat_cuti = $(this).data('id_riwayat_cuti');
        const id_pegawai = $(this).data('id_pegawai');
        const periode = $(this).data('periode');
        const jenis_cuti = $(this).data('jenis_cuti');
        const lama_cuti = $(this).data('lama_cuti');
        const tgl_mulai = $(this).data('tgl_mulai');
        const tgl_berakhir = $(this).data('tgl_berakhir');
        const alasan = $(this).data('alasan');
        // Set data to Form Edit
        $('.id_riwayat_cuti').val(id_riwayat_cuti);
        $('.id_pegawai').val(id_pegawai);
        $('.periode').val(periode);
        $('.jenis_cuti').val(jenis_cuti);
        $('.lama_cuti').val(lama_cuti);
        $('.tgl_mulai').val(tgl_mulai);
        $('.tgl_berakhir').val(tgl_berakhir);
        $('.alasan').val(alasan);
        // Call Modal Edit
        $('#ubah').modal('show');
    });

    // get Delete Product
    $('.btn-delete').on('click', function() {
        // get data from button edit
        const id = $(this).data('id');
        // Set data to Form Edit
        $('.idRiwayatCuti').val(id);
        // Call Modal Edit
        $('#deleteModal').modal('show');
    });
</script>