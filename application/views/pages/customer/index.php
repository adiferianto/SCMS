    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Customer Data</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-users"></i> Master Customer</a></li>
                        <li class="breadcrumb-item active"> Customer Data</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- <div class="flash-data" data-flashdata="<?= $this->session->flashdata('pesan'); ?>"></div> -->



    <!-- SWEET ALERT -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Main row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title mt-2">Customer Table</h3>                    
                        </div> 
                           <div>
                           <?php if (
                                $this->session->userdata('data_customer') == '1'
                                
                            ) { ?>
                            <a class="btn btn-primary float-right" href="<?= base_url('customer/tambah'); ?>"><i class="fas fa-user-plus"></i> add Customer</a>
                        
                        </div> 
                        <?php } ?>
                        <!-- /.card-header -->
                        <?php if ($this->session->flashdata('pesan')) : ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $this->session->flashdata('pesan'); ?>
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <!-- Super Admin dan Admin Akses -->
                            <?php if (
                                $this->session->userdata('data_customer') == '1' or
                                $this->session->userdata('data_customer') == '2'
                            ) { ?>
                                <div class="table-responsive">
                                <table id="example1" class="table table-bordered table-striped">
                                 <!--   <table id="exp_customer" class="table table-bordered table-striped">-->
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <!--<th>ID</th>-->
                                                <th>Company Name</th>
                                                <!-- <th>Company Number</th> -->
                                                <th>PIC</th>
                                                <th>PIC Number</th>
                                                <th>Email</th>
                                                <th>Office Address</th>
                                                <th>Factory Address</th>
												<th>Kawasan</th>
												<th>Remarks</th>
												
												                                                
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $i = 1;
                                            foreach ($customer as $p) { ?>
                                                <tr>
                              
                                                    <td><?= $i++; ?></td>
                                                    <!--<td><?= $p->id_customer; ?></td>-->
                                                    <td><?= $p->company_name; ?></td>
                                                    <!-- <td><?= $p->company_number; ?></td> -->
                                                    <td><?= $p->pic; ?></td>
                                                    <td><?= $p->pic_number; ?></td>
                                                    <td><?= $p->email; ?></td>
                                                    <td><?= $p->office_address; ?></td>
                                                    <td><?= $p->factory_address; ?></td>
													<td><?= $p->kawasan; ?></td>
													<td><?= $p->remarks; ?></td> 
													
                                                        
                                                    </td>
                                                      
                                                    <td class="text-center">
                                                    <!--    <a href="<?= base_url('customer/detail/' . $p->id_customer);?>" class="btn btn-info btn-sm"><i class="fas fa-info-circle"></i></a> -->
                                                        <?php if ($this->session->userdata('data_customer') == '1') { ?>
                                                            <a href="<?= base_url('customer/ubah/' . $p->id_customer); ?>" class="btn btn-warning btn-sm"><i class="fas fa-pen-square"></i></a>
                                                            <a href="<?= base_url('customer/hapus/' . $p->id_customer); ?>" class="btn btn-danger btn-sm tombol-hapus"><i class="fas fa-trash-alt"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>

                          
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
            <!-- /.row (main row) -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->