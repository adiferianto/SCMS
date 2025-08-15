<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Data Cuti</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#"><i class="fas fa-file"></i> Data Cuti Pegawai</a></li>
                    <li class="breadcrumb-item active"> Detail Data Cuti</li>
                </ol>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Main -->
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <a href="<?= base_url('cuti'); ?>" class="btn btn-secondary btn-sm float-sm-left"><i class="fas fa-chevron-left"></i> Kembali</a>

                    </div>
                <div class="card-body">
                            <div class="table-responsive">
                                <?php if (
                                    $this->session->userdata('data_pegawai') == '1' or
                                    $this->session->userdata('data_pegawai') == '2'
                                ) { ?>
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <<th>#</th>
                                                <th>Date</th>
                                                <th>Product</th>
                                                <th>Brand</th>
                                                <th>Catalogue</th>
                                                <th>Receive Sample</th>
                                                <th>Sample Typ</th>
                                                <th>Send Sample</th>
                                                <th>Sample Typ</th>
												<th>Keterangan</th>
                                                <th>Visit Date </th>
                                                <th>Status</th>
                                                <th>PO Number</th>
                                                <th>PO Date</th>
                                                <th>QTy</th>
                                                <th>Amount</th>
                                                <th>Currency</th>
                                                <th>Remarks</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                            <tbody>
                             <?php
                                   $i = 1;
                                   foreach ($cuti as $row) 
                                     if($row['id_pegawai']== 'id_pegawai') {?>
                                       <tr>
                                           <td><?= $i++; ?></td>
                                           <td><?= $row->date; ?></td>
                                           <td><?= $row->product; ?></td>
                                           <td><?= $row->brand; ?></td>
                                           <td><?= $row->catalogue; ?></td>
                                           <td><?= $row->receive_sample; ?></td>
                                           <td><?= $row->sample_typ; ?></td>
                                           <td><?= $row->send_sample; ?></td>
                                           <td><?= $row->sample_typ1; ?></td>
										   <td><?= $row->keterangan; ?></td>
                                           <td><?= $row->visit_date; ?></td>
                                           <td><?= $row->status; ?></td>
                                           <td><?= $row->po_number; ?></td>
                                           <td><?= $row->po_date; ?></td>
                                           <td><?= $row->qty; ?></td>
                                           <td><?= $row->amount; ?></td>
                                           <td><?= $row->currency; ?></td>
                                           <td><?= $row->remarks; ?></td>
                                           <td>         
                                           <a href="<?= base_url('cuti/ubah/' . $row->id_cuti); ?>" class="btn btn-success btn-sm"><i class="fa fa-pen"></i></a>
                                                        <a href="<?= base_url('cuti/detail/' . $row->id_pegawai); ?>" class="btn btn-info btn-sm"><i class="fas fa-info-circle"></i></a>
                                                    </td>
                                                </tr>
                                            <?php }
                                            }?>
                                        </tbody>
                                    </table>
                                    </div>
                       
                 

                 <!--   <h3 class="card-title mt-2">Cuti Bersama</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Priode</th>
                                    <th>Lama Cuti</th>
                                    <th>Mulai</th>
                                    <th>Sampai</th>
                                    <th>Alasan</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($rct as $row) {
                                    if ($row['jenis_cuti'] == 'Cuti_Bersama') { ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $row['periode']; ?></td>
                                            <td><?= $row['lama_cuti']; ?> Hari</td>
                                            <td><?= $row['tgl_mulai']; ?></td>
                                            <td><?= $row['tgl_berakhir']; ?></td>
                                            <td><?= $row['alasan']; ?></td>
                                            <td>
                                                <a href="#" class="btn btn-secondary btn-sm btn-edit" data-id_riwayat_cuti="<?= $row['id_riwayat_cuti']; ?>" data-id_pegawai="<?= $row['id_pegawai']; ?>" data-periode="<?= $row['periode']; ?>" data-lama_cuti="<?= $row['lama_cuti']; ?>" data-jenis_cuti="<?= $row['jenis_cuti']; ?>" data-tgl_mulai="<?= $row['tgl_mulai']; ?>" data-tgl_berakhir="<?= $row['tgl_berakhir']; ?>" data-alasan="<?= $row['alasan']; ?>"><i class="fas fa-edit"></i></a>
                                                <a href="<?= base_url('cuti/hapus/' . $row['id_riwayat_cuti']); ?>" class="btn btn-danger btn-sm tombol-hapus"><i class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
                    </div>

                    <h3 class="card-title mt-2">Cuti Khusus</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Priode</th>
                                    <th>Lama Cuti</th>
                                    <th>Mulai</th>
                                    <th>Sampai</th>
                                    <th>Alasan</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 1;
                                foreach ($rct as $row) {
                                    if ($row['jenis_cuti'] != 'Cuti_Tahunan' && $row['jenis_cuti'] != 'Cuti_Bersama') { ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $row['periode']; ?></td>
                                            <td><?= $row['lama_cuti']; ?> Hari</td>
                                            <td><?= $row['tgl_mulai']; ?></td>
                                            <td><?= $row['tgl_berakhir']; ?></td>
                                            <td><?= $row['alasan']; ?></td>
                                            <td>
                                                <a href="#" class="btn btn-secondary btn-sm btn-edit" data-id_riwayat_cuti="<?= $row['id_riwayat_cuti']; ?>" data-id_pegawai="<?= $row['id_pegawai']; ?>" data-periode="<?= $row['periode']; ?>" data-lama_cuti="<?= $row['lama_cuti']; ?>" data-jenis_cuti="<?= $row['jenis_cuti']; ?>" data-tgl_mulai="<?= $row['tgl_mulai']; ?>" data-tgl_berakhir="<?= $row['tgl_berakhir']; ?>" data-alasan="<?= $row['alasan']; ?>"><i class="fas fa-edit"></i></a>
                                                <a href="<?= base_url('cuti/hapus/' . $row['id_riwayat_cuti']); ?>" class="btn btn-danger btn-sm tombol-hapus"><i class="fas fa-trash-alt"></i></a>
                                            </td>
                                        </tr>
                                <?php }
                                } ?>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="card-footer">
                    <!-- <button class="btn btn-success col-md-2 col-sm-12" type="submit">Simpan Data</button> -->
                </div>

                <!-- /.card-header -->
                <!-- End Main -->
            </div>
        </div>
    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->

<!-- Ubah Data Cuti 
<div class="modal fade" id="ubah">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ubah Data Cuti Pegawai</h4>
                <button type="btn" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?= form_open('cuti/ubah'); ?>
            <div class="modal-body">
                <div class="form-group row" hidden>
                    <label class="col-md-3" for="id_pegawai">Nama Pegawai</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control id_riwayat_cuti" name="id_riwayat_cuti" id="id_riwayat_cuti" required>
                        <input type="text" class="form-control id_pegawai" name="id_pegawai" id="id_pegawai" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="jenis_cuti" class="col-md-3 col-form-label float-right">Jenis Cuti</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control jenis_cuti" name="jenis_cuti" id="jenis_cuti" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="periode" class="col-md-3 col-form-label float-right">Periode</label>
                    <div class="col-md-9">
                        <input type="text" class="form-control periode" name="periode" id="periode">
                        <small id="periode" class="form-text text-danger"><?= form_error('periode'); ?></small>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="lama_cuti" class="col-md-3 col-form-label float-right">Lama Cuti</label>
                    <div class="col-md-2">
                        <input type="text" class="form-control lama_cuti ?>" name="lama_cuti" id="lama_cuti">
                        <small id="lama_cuti" class="form-text text-danger"><?= form_error('lama_cuti'); ?></small>
                    </div>
                    <label>Hari</label>
                </div>
                <div class="form-group row">
                    <label for="tgl_cuti" class="col-md-3 col-form-label float-right">Tanggal Cuti</label>
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control tgl_mulai" name="tgl_mulai" id="tgl_mulai">
                                </div>
                                <small id="tgl_mulai" class="form-text text-danger"><?= form_error('tgl_mulai'); ?></small>
                            </div>
                            <div class="col-md-2 text-center mt-2">
                                <p>S/D</p>
                            </div>
                            <div class="col-md-5">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <i class="far fa-calendar-alt"></i>
                                        </span>
                                    </div>
                                    <input type="date" class="form-control tgl_berakhir" name="tgl_berakhir" id="tgl_berakhir">
                                </div>
                                <small id="tgl_berakhir" class="form-text text-danger"><?= form_error('tgl_berakhir'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label for="alasan" class="col-md-3 col-form-label float-right">Alasan Cuti</label>
                    <div class="col-md-9">
                        <textarea class="form-control alasan" rows="3" name="alasan" id="alasan"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success col-md-2 col-sm-12" type="submit">Simpan Data</button>
            </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>