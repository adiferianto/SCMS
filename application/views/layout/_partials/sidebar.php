<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link text-center">
        <i class="fab fa-staylinked" style="color: #F1872F"></i>
        <span class="brand-text font-weight-light"><strong>S C M S</strong></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/dist/img/Icon.png'); ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= $_SESSION['username'] ?></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="<?= base_url('beranda'); ?>" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Home Page
                        </p>
                    </a>
                </li>

                <li class="nav-header">DATA BASE CUSTOMER</li>

                <?php if (
                    $this->session->userdata('administrator') == 1
                   or $this->session->userdata('administrator') == 2
                ) { ?>
                    
                <?php } ?>

                <!-- Master Customer -->
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Master Customer
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item ml-4">
                            <a href="<?= base_url('customer'); ?>" class="nav-link">
                                <i class="fas fa-id-card nav-icon"></i>
                                <p>Customer Data</p>
                            </a>
                        </li>
                            <?php if (
                                $this->session->userdata('administrator') == 1
                                or$this->session->userdata('administrator') == 2
                                or $this->session->userdata('data_customer') == 2
                                
                            ) { ?>
                            <li class="nav-item ml-4">
                                <a href="<?= base_url('history'); ?>" class="nav-link">
                                    <i class="fas fa-list-ol nav-icon"></i>
                                    <p>Customer History</p>
                                </a>
                            </li>
                            <?php } ?>
                    </ul>
                </li>
				<?php if (
                                $this->session->userdata('administrator') == 1
                                or$this->session->userdata('administrator') == 2
                                or $this->session->userdata('data_customer') == 2
                                
                            ) { ?>
                            <li class="nav-item ml-4">
                                <a href="<?= base_url('dhistory'); ?>" class="nav-link">
                                    <i class="fas fa-list-ol nav-icon"></i>
                                    <p>Daily History</p>
                                </a>
                            </li>
                            <?php } ?>
                    </ul>
                </li>

                <!-- User Akses -->
                <?php
                if ($this->session->userdata('administrator') == '1'
                  ){
                ?>
                    <li class="nav-header">ADMINISTRATOR</li>

                    <!-- Master User -->
                    <li class="nav-item">
                        <a href="<?= base_url('user'); ?>" class="nav-link">
                            <i class="fas fa-user nav-icon"></i>
                            <p>User</p>
                        </a>
                    </li>
                <?php } ?>
                
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>