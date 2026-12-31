<?php 
$controllermenu = $this->router->fetch_class();
$functionmenu = uri_string();
$functionmenu2 = $this->router->fetch_method();

$menuprivilegearray = $menuaccess;
$permissionallowed = array();
$addcheck = 0;
$editcheck = 0;
$statuscheck = 0;
$deletecheck = 0;
$approvecheck = 0;
$checkstatus = 0;
$accountstatus = 0;

foreach($menuprivilegearray as $row){
    if($row->module==$functionmenu2 || $row->module==$functionmenu){
        if($row->permission_type==1){$addcheck=1;}
        if($row->permission_type==2){$editcheck=1;}
        if($row->permission_type==3){$statuscheck=1;}
        if($row->permission_type==4){$deletecheck=1;}
        if($row->permission_type==5){$approvecheck=1;}
        if($row->permission_type==6){$checkstatus=1;}
        if($row->permission_type==7){$accountstatus=1;}
    }

    array_push($permissionallowed, $row->module);
}

$permissionallowed = array_unique($permissionallowed);
?>
<textarea class="d-none" id="actiontext"><?php if($this->session->flashdata('msg')) {echo $this->session->flashdata('msg');} ?></textarea>

<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">
            <div class="sidenav-menu-heading">Core</div>
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'Welcome/Dashboard'; ?>">
                <div class="nav-link-icon"><i class="fas fa-desktop"></i></div>
                Dashboard
            </a>

            <?php if(in_array("Machinetype", $permissionallowed) || in_array("Machine", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapsemachine" aria-expanded="false" aria-controls="collapsemachine">
                <div class="nav-link-icon"><i class="fa fa-cubes"></i></div>
                Machine Data
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($functionmenu=="Machinetype" || $functionmenu=="Machine"){echo 'show';} ?>" id="collapsemachine" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion">
                    <?php if(in_array("Machinetype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Machinetype'; ?>">Machine Type</a>
                    <?php } if(in_array("Machine", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Machine'; ?>">Machines</a>
                    <?php } ?>
                </nav>
            </div>

            <?php } if(in_array("Machinealloction", $permissionallowed) || in_array("AllocatedMachines", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseMachinealloction" aria-expanded="false" aria-controls="collapseMachinealloction">
                <div class="nav-link-icon"><i class="fa fa-cubes"></i></div>
                Machine Allocation
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($functionmenu=="Machinealloction" || $functionmenu=="AllocatedMachines"){echo 'show';} ?>" id="collapseMachinealloction" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion">
                    <?php if(in_array("Machinealloction", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'Machinealloction'; ?>">Machine Allocation</a>
                    <?php } if(in_array("AllocatedMachines", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'AllocatedMachines'; ?>">Allocated Machines</a>
                    <?php } ?>
                </nav>
            </div>

            <?php } if(in_array("MachineService", $permissionallowed) || in_array("MachineServicesCalendar", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseMachineServices" aria-expanded="false" aria-controls="collapseMachineServices">
                <div class="nav-link-icon"><i class="fas fa-wrench"></i></div>
                Machine Services
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($controllermenu=="MachineService" || $functionmenu=="MachineServicesCalendar"){echo 'show';} ?>" id="collapseMachineServices" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion">
                    <?php if(in_array("MachineService", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'MachineService'; ?>">Machine Service</a>
                    <?php } if(in_array("MachineServicesCalendar", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'MachineServicesCalendar'; ?>">Service Calendar</a>
                    <?php } ?>
                </nav>
            </div>

            <?php } if(in_array("MachineRepairRequests", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 text-dark" href="<?php echo base_url().'MachineRepairRequests'; ?>">
                <div class="nav-link-icon"><i class="fas fa-tools"></i></div>
                Machine Repairs
            </a>

            <?php } if(in_array("Useraccount", $permissionallowed) || in_array("Usertype", $permissionallowed) || in_array("Userprivilege", $permissionallowed) || in_array("Userpermissions", $permissionallowed) || in_array("Userroles", $permissionallowed)){ ?>
            <a class="nav-link p-0 px-3 py-2 collapsed text-dark" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseUser" aria-expanded="false" aria-controls="collapseUser">
                <div class="nav-link-icon"><i class="fas fa-user"></i></div>
                User Account
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse <?php if($functionmenu2=="Useraccount" || $functionmenu2=="Usertype" || $functionmenu2=="Userprivilege" || $functionmenu2=="Userpermissions" || $functionmenu2=="Userroles"){echo 'show';} ?>" id="collapseUser" data-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav accordion">
                    <?php if(in_array("Useraccount", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Useraccount'; ?>">User Account</a>
                    <?php } if(in_array("Usertype", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Usertype'; ?>">Type</a>
                    <!-- <?php } if(in_array("Userprivilege", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userprivilege'; ?>">Privilege</a> -->
                    <?php } if(in_array("Userpermissions", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userpermissions'; ?>">User Permissions</a>
                    <?php } if(in_array("Userroles", $permissionallowed)){ ?>
                    <a class="nav-link p-0 px-3 py-1 text-dark" href="<?php echo base_url().'User/Userroles'; ?>">User Roles</a>
                    <?php } ?>
                </nav>
            </div>
            <?php } ?>
        </div>
    </div>
    <div class="sidenav-footer">
        <?php
        $words = preg_split('/\s+/', trim($_SESSION['name']));
        $initials = strtoupper(substr($words[0], 0, 1) . (count($words) > 1 ? substr(end($words), 0, 1) : ''));
        ?>
        <span class="mo-avatar"><?php echo $initials; ?></span>
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="sidenav-footer-title"><?php echo ucfirst($_SESSION['name']); ?></div>
        </div>
        <a class="mo-logout" href="<?php echo base_url() ?>Welcome/Logout" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
    </div>
</nav>