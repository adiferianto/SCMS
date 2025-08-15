    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Customer History</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-users"></i> Master Customer</a></li>
                        <li class="breadcrumb-item active"> History</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Main row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                                    <h3 class="card-title mt-2">History Table</h3>
                                </div>
                                <div>
                           <?php if (
                                $this->session->userdata('data_customer') == '1'
                                
                            ) { ?>
                            <a class="btn btn-primary float-right" href="<?= base_url('history/tambah'); ?>"><i class="fas fa-user-plus"></i> History Update</a>
                        
                        </div> 
                        <?php } ?>
                        <!-- /.card-header -->
                        <?php if ($this->session->flashdata('pesan')) : ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $this->session->flashdata('pesan'); ?>
                            </div>
                        <?php endif; ?>
                             <!--   <div class="col-md-3">
                                    <button type="button" class="btn btn-primary float-right" data-toggle="modal" data-target="#tambah"><i class="fas fa-plus-square mr-2"></i> History Update</button><br />
                                </div>
                                <div class="col-md-3">
                                    <form method="post" action="<?php echo base_url('history/import'); ?>" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="upload_file" id="customFile">
                                                    <label class="custom-file-label" for="exampleInputFile">Pilih File</label>
                                                </div>
                                                <div class="input-group-append">
                                                    <input type="submit" name="submit" value="Upload" class="btn btn-secondary">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>-->
                        <div class="card-body">
                            <div class="table-responsive">
                                <?php if (
                                    $this->session->userdata('data_customer') == '1' or
                                    $this->session->userdata('data_customer') == '0'
                                ) { ?>
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Company Name</th>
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
                                              <!--  <th>Opsi</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            foreach ($history as $p) : ?>
                                                <tr>
                                                    <td><?= $i++; ?></td>
                                                    <td><?= $p->company_name; ?>
                                                    <td><?= $p->date; ?></td>
                                                    <td><?= $p->product; ?></td>
                                                    <td><?= $p->brand; ?></td>
                                                    <td><?= $p->catalogue; ?></td>
                                                    <td><?= $p->receive_sample; ?></td>
                                                    <td><?= $p->sample_typ; ?></td>
                                                    <td><?= $p->send_sample; ?></td>
                                                    <td><?= $p->sample_typ1; ?></td>
													<td><?= $p->keterangan; ?></td>
                                                    <td><?= $p->visit_date; ?></td>
                                                    <td><?= $p->progress; ?></td>
                                                    <td><?= $p->po_number; ?></td>
                                                    <td><?= $p->po_date; ?></td>
                                                    <td><?= $p->qty; ?></td>
                                                    <td><?= $p->amount; ?></td>
                                                    <td><?= $p->currency; ?></td>
                                                    <td><?= $p->remarks; ?></td>
                                                
                                            </td>
                                      <!--         <td class="text-center">
                                                    <a href="<?= base_url('history/ubah/' . $p->id_history); ?>" class="btn btn-success btn-sm"><i class="fa fa-pen"></i></a> 
                                                        <a href="<?= base_url('history/detail/' . $p->id_customer); ?>" class="btn btn-info btn-sm"><i class="fas fa-info-circle"></i></a> -->
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php } ?>

                               
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
            <!-- /.row (main row) -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
