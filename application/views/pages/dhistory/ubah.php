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
						
                            <!-- <input type="hidden" class="form-control <?= form_error('id_customer') ? 'is-invalid' : ''; ?>" value="<?= (set_value('id_customer')) ? set_value('id_customer') : $customer->id_customer; ?>" name="id_customer" id="id_customer"> -->
                            
							<div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="id_customer">Company Name </label>
                                    <select class="form-control theSelect" name="id_customer" id="id_customer">
                                     <option value="">--- Select Company ---</option>
                                     <?php foreach ($customer as $p) : ?>
                                         <option value="<?= $p->id_customer; ?>"><?= $p->id_customer; ?> |<?= $p->company_name; ?></option>
                                     <?php endforeach; ?>
                                 </select>
                             </div>
							</div>
						 
                                <div class="row form-group">
                                <div class="col-md-3 col-sm-12">
                                    <label for="date">Date *</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="date" class="form-control <?= form_error('date') ? 'is-invalid' : ''; ?>" value="<?= set_value('date'); ?>" name="date" id="date">
                                 </div>
                                    <small id="date" class="form-text text-danger"><?= form_error('date'); ?></small>
                                </div>
								</div>
							  
                                <textarea type="text" class="form-control <?= form_error('remarks') ? 'is-invalid' : ''; ?>" value="<?= set_value('remarks'); ?>" name="remarks" id="remarks"> </textarea>
                                    <label for="remarks">Remarks </label>
                                    <small id="remarks" class="form-text text-danger"><?= form_error('remarks'); ?></small>
                                </div>
								</div>
                                </div>   
                       
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button class="btn btn-success col-md-12 col-sm-12" type="submit" value="upload">Submit</button>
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