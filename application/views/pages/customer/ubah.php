    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Data</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-id-card"></i> Customer Data</a></li>
                        <li class="breadcrumb-item active"> Edit Data</li>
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
                            <h3 class="card-title mt-2">Form Edit Data</h3>
                        </div>
                        <!-- /.card-header -->
                        <?= form_open_multipart(); ?>
                        <div class="card-body">
                            <input type="hidden" class="form-control <?= form_error('id_customer') ? 'is-invalid' : ''; ?>" value="<?= (set_value('id_customer')) ? set_value('id_customer') : $customer->id_customer; ?>" name="id_customer" id="id_customer">
                            <div class="row form-group">
                                   <div class="col-md-4 col-sm-12">
                                    <label for="company_name">Company Name </label>
                                    <input type="text" class="form-control <?= form_error('company_name') ? 'is-invalid' : ''; ?>" value="<?= (set_value('company_name')) ? set_value('company_name') : $customer->company_name; ?>" name="company_name" id="company_name">
                                    <small id="company_name" class="form-text text-danger"><?= form_error('company_name'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="company_number">Company Number </label>
                                    <input type="text" class="form-control <?= form_error('company_number') ? 'is-invalid' : ''; ?>" value="<?= (set_value('company_number')) ? set_value('company_number') : $customer->company_number; ?>" name="company_number" id="company_number">
                                    <small id="company_number" class="form-text text-danger"><?= form_error('company_number'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="pic">PIC</label>
                                    <input type="text" class="form-control <?= form_error('pic') ? 'is-invalid' : ''; ?>" value="<?= (set_value('pic')) ? set_value('pic') : $customer->pic; ?>" name="pic" id="pic">
                                    <small id="pic" class="form-text text-danger"><?= form_error('pic'); ?></small>                                  
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="pic_number">PIC Number </label>
                                    <input type="text" class="form-control <?= form_error('pic_number') ? 'is-invalid' : ''; ?>" value="<?= (set_value('pic_number')) ? set_value('pic_number') : $customer->pic_number; ?>" name="pic_number" id="pic_number">
                                    <small id="pic_number" class="form-text text-danger"><?= form_error('pic_number'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" value="<?= (set_value('email')) ? set_value('email') : $customer->email; ?>" name="email" id="email">
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="office_address">Office Address</label>
                                    <input type="text" class="form-control <?= form_error('office_address') ? 'is-invalid' : ''; ?>" value="<?= (set_value('office_address')) ? set_value('office_address') : $customer->office_address; ?>" name="office_address" id="office_address">
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="factory_address">Factory Address</label>
                                    <input type="text" class="form-control<?= form_error('factory_address') ? 'is-invalid' : ''; ?>" value="<?= (set_value('factory_address')) ? set_value('factory_address') : $customer->factory_address; ?>" name="factory_address" id="factory_address">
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
									
								<div class="row form-group">
                                <div class="col-md-12 col-sm-12">
                                    <label for="remarks">Remarks</label>
                                    <input type="text" class="form-control<?= form_error('remarks') ? 'is-invalid' : ''; ?>" value="<?= (set_value('remarks')) ? set_value('remarks') : $customer->remarks; ?>" name="remarks" id="remarks">
                                </div>
                                </div>
								
                                <!-- New Add -->
								<!-- <textarea type="text" class="form-control <?= form_error('remarks') ? 'is-invalid' : ''; ?>" value="<?= set_value('remarks'); ?>" name="remarks" id="remarks"> </textarea>
                                    <label for="remarks">Remarks </label>
                                    <small id="remarks" class="form-text text-danger"><?= form_error('remarks'); ?></small> -->
								<!-- End of New Add -->
								
								</div>
								</div>
                                </div>   
                       
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button class="btn btn-success col-md-2 col-sm-12" type="submit" value="upload">Submit</button>
                            <a href="<?= base_url('customer'); ?>" class="btn btn-warning float-right col-md-2 col-sm-12" type="reset">Back</a>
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