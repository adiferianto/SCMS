    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Add History</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#"><i class="fas fa-id-card"></i> History Data</a></li>
                        <li class="breadcrumb-item active"> Add History</li>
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
                            <h3 class="card-title mt-2">New History Form</h3>
                        </div>
                        <!-- /.card-header -->
                        <?= form_open_multipart('history/tambah'); ?>
                        <div class="card-body">
                        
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
                                <div class="col-md-3 col-sm-12">
                                    <label for="product">Product *</label>
                                    <input type="text" class="form-control <?= form_error('product') ? 'is-invalid' : ''; ?>" value="<?= set_value('product'); ?>" name="product" id="product">
                                    <small id="product" class="form-text text-danger"><?= form_error('product'); ?></small>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <label for="brand">Brand *</label>
                                    <input type="text" class="form-control <?= form_error('brand') ? 'is-invalid' : ''; ?>" value="<?= set_value('brand'); ?>" name="brand" id="brand">
                                    <small id="brand" class="form-text text-danger"><?= form_error('brand'); ?></small>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <label for="catalogue">Catalogue </label>
                                    <input type="text" class="form-control <?= form_error('catalogue') ? 'is-invalid' : ''; ?>" value="<?= set_value('catalogue'); ?>" name="catalogue" id="catalogue">
                                    <small id="catalogue" class="form-text text-danger"><?= form_error('catalogue'); ?></small>
                                </div>
                                </div>  
                                <div class="row form-group">
                                <div class="col-md-3 col-sm-12">
                                    <label for="receive_sample">Receive Sample *</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="date" class="form-control <?= form_error('receive_sample') ? 'is-invalid' : ''; ?>" value="<?= set_value('receive_sample'); ?>" name="receive_sample" id="receive_sample">
                                        </div>
                                        <small id="receive_sample" class="form-text text-danger"><?= form_error('receive_sample'); ?></small>
                                </div>
                                        <div class="col-md-3 col-sm-12">
                                        <label for="sample_typ">Sample Type *</label>
                                        <select class="form-control <?= form_error('sample_typ') ? 'is-invalid' : ''; ?>" name="sample_typ" id="sample_typ">
                                        <option selected value="">Pilih...</option>
                                        <option>Fabric</option>
                                        <option>Elastic</option>
                                        <option>Grepper</option>
                                        <option>Waistband</option>
                                        <option>Strap</option>
										<option>N/A</option>
                                    </select>
                                    <small id="sample_typ" class="form-text text-danger"><?= form_error('sample_typ'); ?></small>
                            </div>
                            <div class="col-md-3 col-sm-12">
                                    <label for="send_sample">Send Sample *</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="date" class="form-control <?= form_error('send_sample') ? 'is-invalid' : ''; ?>" value="<?= set_value('send_sample'); ?>" name="send_sample" id="send_sample">
                                        </div>
                                        <small id="send_sample" class="form-text text-danger"><?= form_error('send_sample'); ?></small>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                        <label for="sample_typ1">Sample Type *</label>
                                        <select class="form-control <?= form_error('sample_typ1') ? 'is-invalid' : ''; ?>" name="sample_typ1" id="sample_typ1">
                                        <option selected value="">Pilih...</option>
                                        <option>Fabric</option>
                                        <option>Elastic</option>
                                        <option>Grepper</option>
                                        <option>Waistband</option>
                                        <option>Strap</option>
										<option>N/A</option>
                                    </select>
                                    <small id="sample_typ1" class="form-text text-danger"><?= form_error('sample_typ1'); ?></small>
                                </div>
								<!-- add keterangan -->
								<div class="col-md-3 col-sm-12">
                                        <label for="kerangan">Keterangan *</label>
                                        <select class="form-control <?= form_error('keterangan') ? 'is-invalid' : ''; ?>" name="keterangan" id="keterangan">
                                        <option selected value="">Pilih...</option>
                                        <option>N/A</option>
                                        <option>Bulk</option>
                                        <option>Sample</option>
                                        <option>Development</option>
                                    </select>
                                    <small id="keterangan" class="form-text text-danger"><?= form_error('keterangan'); ?></small>
                                </div>
								<!-- end of add keterangan -->
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="visit_date">Visit Date *</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="date" class="form-control <?= form_error('visit_date') ? 'is-invalid' : ''; ?>" value="<?= set_value('visit_date'); ?>" name="visit_date" id="visit_date">
                                        </div>
                                        <small id="visit_date" class="form-text text-danger"><?= form_error('visit_date'); ?></small>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                    <label for="progress">Status *</label>
                                    <input type="text" class="form-control <?= form_error('progress') ? 'is-invalid' : ''; ?>" value="<?= set_value('progress'); ?>" name="progress" id="progress">
                                    <small id="progress" class="form-text text-danger"><?= form_error('progress'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-4 col-sm-12">
                                    <label for="po_number">PO Number</label>
                                    <input type="text" class="form-control <?= form_error('po_number') ? 'is-invalid' : ''; ?>" value="<?= set_value('po_number'); ?>" name="po_number" id="po_number">
                                    <small id="po_number" class="form-text text-danger"><?= form_error('po_number'); ?></small>
                                </div>
                                <div class="col-md-4 col-sm-12">
                                    <label for="po_date">PO Date *</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="date" class="form-control <?= form_error('po_date') ? 'is-invalid' : ''; ?>" value="<?= set_value('po_date'); ?>" name="po_date" id="po_date">
                                        </div>
                                        <small id="po_date" class="form-text text-danger"><?= form_error('po_date'); ?></small>
                                </div>
                                </div>
                                <div class="row form-group">
                                <div class="col-md-3 col-sm-12">
                                    <label for="qty">Qty </label>
                                    <input type="text" class="form-control <?= form_error('qty') ? 'is-invalid' : ''; ?>" value="<?= set_value('qty'); ?>" name="qty" id="qty">
                                    <small id="qty" class="form-text text-danger"><?= form_error('qty'); ?></small>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <label for="amount">Amount </label>
                                    <input type="text" class="form-control <?= form_error('amount') ? 'is-invalid' : ''; ?>" value="<?= set_value('amount'); ?>" name="amount" id="amount">
                                    <small id="amount" class="form-text text-danger"><?= form_error('amount'); ?></small>
                                </div>
                                <div class="col-md-2 col-sm-12">
                                        <label for="currency">Currency *</label>
                                        <select class="form-control <?= form_error('currency') ? 'is-invalid' : ''; ?>" name="currency" id="currency">
                                        <option selected value="">Pilih...</option>
                                        <option>USD</option>
                                        <option>IDR</option>
                                    </select>
                                    <small id="currency" class="form-text text-danger"><?= form_error('currency'); ?></small>
                                </div>    
                                <div class="col-md-8 col-sm-12">
                                    <label for="remarks">Remarks </label>
                                    <input type="text" class="form-control <?= form_error('remarks') ? 'is-invalid' : ''; ?>" value="<?= set_value('remarks'); ?>" name="remarks" id="remarks">
                                    <small id="remarks" class="form-text text-danger"><?= form_error('remarks'); ?></small>
                                </div>
                                </div>
                                </div>   
                        <!-- /.card-body -->
                        <div class="card-footer">
                            <button class="btn btn-success col-md-2 col-sm-12" type="submit" value="upload">Submit</button>
                           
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