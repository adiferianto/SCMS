    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Add Customer</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-id-card"></i> Customer Data</a></li>
                        <li class="breadcrumb-item active"> Add New Customer</li>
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
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title mt-2">New Customer Form</h3>
                        </div>
                        <!-- /.card-header -->
                        <?= form_open_multipart('customer/tambah'); ?>
                        <div class="card-body">
                            <div class="row form-group">
                                   <div class="col-md-4 col-sm-12">
                                    <label for="company_name">Company Name </label>
                                    <input type="text" class="form-control <?= form_error('company_name') ? 'is-invalid' : ''; ?>" value="<?= set_value('company_name'); ?>" name="company_name" id="company_name">
                                    <small id="company_name" class="form-text text-danger"><?= form_error('company_name'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="company_number">Company Number </label>
                                    <input type="text" class="form-control <?= form_error('company_number') ? 'is-invalid' : ''; ?>" value="<?= set_value('company_number'); ?>" name="company_number" id="company_number">
                                    <small id="company_number" class="form-text text-danger"><?= form_error('company_number'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="pic">PIC</label>
                                    <input type="text" class="form-control <?= form_error('pic') ? 'is-invalid' : ''; ?>" value="<?= set_value('pic'); ?>" name="pic" id="pic">
                                    <small id="pic" class="form-text text-danger"><?= form_error('pic'); ?></small>                                  
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="pic_number">PIC Number </label>
                                    <input type="text" class="form-control <?= form_error('pic_number') ? 'is-invalid' : ''; ?>" value="<?= set_value('pic_number'); ?>" name="pic_number" id="pic_number">
                                    <small id="pic_number" class="form-text text-danger"><?= form_error('pic_number'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" name="email" id="email">
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="office_address">Office Address</label>
                                    <input type="text" class="form-control" name="office_address" id="office_address">
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="factory_address">Factory Address</label>
                                    <input type="text" class="form-control" name="factory_address" id="factory_address">
                                </div>
                                </div>
								<div class="row form-group">
								<div class="col-md-4 col-sm-12">
                                    <label for="kawasan">Kawasan</label>
                                    <select class="form-control <?= form_error('kawasan') ? 'is-invalid' : ''; ?>" name="kawasan" id="kawasan">
                                        <option selected value="">Pilih...</option>
                                        <option> - </option>
										<option>Kawasan Berikat</option>
                                        <option>Non Kawasan Berikat</option>
                                    </select>
                                    <small id="kawasan" class="form-text text-danger"><?= form_error('kawasan'); ?></small>
                                <!-- New Add -->
								<textarea type="text" class="form-control <?= form_error('remarks') ? 'is-invalid' : ''; ?>" value="<?= set_value('remarks'); ?>" name="remarks" id="remarks"> </textarea>
                                    <label for="remarks">Remarks </label>
                                    <small id="remarks" class="form-text text-danger"><?= form_error('remarks'); ?></small>
								<!-- End of New Add -->							
								</div>
								</div>
                                </div>   
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button class="btn btn-success col-md-2 col-sm-12" type="submit" value="upload">Submit</button>
                            <button class="btn btn-warning col-md-2 col-sm-12" type="reset">Reset</button>
                        </div>
                        <!-- /.card-footer -->
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>
            <!-- /.row (main row) -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->