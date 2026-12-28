<?php
include "include/header.php";
include "include/topnavbar.php";
?>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <?php include "include/menubar.php"; ?>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <div class="page-header page-header-light bg-white shadow">
                <div class="container-fluid">
                    <div class="page-header-content py-3">
                        <h1 class="page-header-title font-weight-light">
                            <div class="page-header-icon"><i class="fas fa-list"></i></div>
                            <span>Allocated Machines</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">

                        <form id="searchform">
                            <div class="form-row align-items-end">
                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Machine</label>
                                    <div class="input-group input-group-sm mb-0">
                                        <select class="form-control form-control-sm" name="machine" id="machine">
                                            <option value="">All Machines</option>
                                            <?php foreach ($machine as $machines): ?>
                                                <option value="<?php echo $machines->idtbl_machine; ?>">
                                                    <?php echo $machines->machine . '-' . $machines->machinecode; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-3">
                                    <label class="small font-weight-bold text-dark">Date</label>
                                    <div class="input-group input-group-sm mb-0">
                                        <input type="date" class="form-control dpd1a rounded-0" id="date" name="date">
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="d-flex" style="gap: 10px;">
                                        <button type="button" id="searchBtn" class="btn btn-primary btn-sm flex-fill">
                                            <i class="fas fa-search mr-1"></i> Search
                                        </button>
                                        <button type="button" id="resetBtn" class="btn btn-secondary btn-sm flex-fill">
                                            <i class="fas fa-redo mr-1"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <hr class="mt-3 mb-3">
                        <div class="row">
                            <div class="col-12">
                                <div class="scrollbar pb-3" id="style-2">
                                    <table class="table table-bordered table-striped table-sm nowrap" id="machineAllocationTable" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Order Id</th>
                                                <th>Product</th>
                                                
                                                <th>Allocated Qty</th>
                                                <th>Machine</th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Status</th>
                                                <th class="text-center">Actions</th>
                                                <th>Complete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be loaded by DataTables -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modal for Viewing Quantities -->
        <div class="modal fade" id="viewQuantitiesModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Quantity Details</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="font-weight-bold">Completed Quantity:</label>
                                    <div class="h4 text-success" id="viewModalCompletedQty">0</div>
                                </div>
                                <div class="mb-3">
                                    <label class="font-weight-bold">Waste Quantity:</label>
                                    <div class="h4 text-danger" id="viewModalWasteQty">0</div>
                                </div>
                                <div class="mb-3">
                                    <label class="font-weight-bold">Balance Quantity:</label>
                                    <div class="h4 text-warning" id="viewModalBalanceQty">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Completed Quantity -->
        <div class="modal fade" id="addCompletedModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Completed Amount</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <form id="completedAmountForm">
                            <input type="hidden" id="allocationId">
                            <input type="hidden" id="allocatedQty">
                            <input type="hidden" id="currentCompletedQty">
                            <div class="form-group">
                                <label for="completedAmount">Amount to Add</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="completedAmount" required min="0" step="1">
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-light">+ Current: <span id="currentCompleted">0</span></span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">New amount will be added to current completed quantity</small>
                            </div>
                            <div class="form-group">
                                <label for="completedDate">Date</label>
                                <input type="date" class="form-control" id="completedDate" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveCompletedAmount">Save</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Rejected Amount -->
        <div class="modal fade" id="addRejectedModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Rejected Amount</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <form id="rejectedAmountForm">
                            <input type="hidden" id="allocationMid">
                            <div class="form-group">
                                <label for="rejectedAmmount">Amount to Add</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="rejectedAmmount" required min="0" step="1">
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-light">+ Current: <span id="currentRejected">0</span></span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">New amount will be added to current rejected quantity</small>
                            </div>

                            <div class="form-group">
                                <label for="damage_type">Damage Type *</label>
                                <select class="form-control" id="damage_type" required>
                                    <option value="">Select Damage Type</option>
                                    <?php foreach ($damage_types as $type): ?>
                                        <option value="<?php echo $type->idtbl_damage_type; ?>">
                                            <?php echo $type->damage_type; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="comment">Comment/Reason</label>
                                <textarea class="form-control" id="comment" rows="3"></textarea>
                                <small class="form-text text-muted">Briefly explain the reason for rejection</small>
                            </div>
                            <div class="form-group">
                                <label for="rejectedDate">Date</label>
                                <input type="date" class="form-control" id="rejectedDate" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveRejectedAmount">Save</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for Complete Allocation -->
        <div class="modal fade" id="completeAllocationModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Mark Allocation as Complete</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="completeAllocationContent">
                            <!-- Content will be loaded via AJAX -->
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-2">Loading allocation details...</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" id="confirmCompleteAllocation">Mark as Complete</button>
                    </div>
                </div>
            </div>
        </div>

        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>

<!-- Add DataTables CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap4.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap4.min.js"></script>

<script>
$(document).ready(function () {
    var addcheck = '<?php echo $addcheck; ?>';
    var editcheck = '<?php echo $editcheck; ?>';
    var statuscheck = '<?php echo $statuscheck; ?>';
    var deletecheck = '<?php echo $deletecheck; ?>';
    

    function formatDate(dateString) {
        if (!dateString) return '';
        var date = new Date(dateString);
        return date.toISOString().split('T')[0];
    }
    
    function formatDateTime(dateTimeString) {
        if (!dateTimeString) return '';
        var date = new Date(dateTimeString);
        return date.toISOString().split('T')[0] + ' ' + date.toTimeString().split(' ')[0].substring(0, 5);
    }

    
    function isOutputMachine(allocationData) {
        return allocationData.tbl_machine_idtbl_machine == allocationData.tbl_machine_idtbl_machine_out;
    }


    function applyRowSpan() {
        var table = $('#machineAllocationTable').DataTable();
        var rows = table.rows({ search: 'applied' }).nodes();
        var rowData = table.rows({ search: 'applied' }).data().toArray();
        
        
        $(rows).find('td').each(function() {
            $(this).removeAttr('rowspan').show().removeClass('merged-cell');
        });
        
        
        var currentOrderId = null;
        var currentProduct = null;
        var currentAllocatedQty = null;
        var startRow = 0;
        var count = 0;
        
        
        for (var i = 0; i < rowData.length; i++) {
            var orderId = 'CPO-' + rowData[i].order_id;
            
            if (currentOrderId !== orderId) {
                if (count > 1) {
        
                    $(rows[startRow]).find('td:eq(1)').attr('rowspan', count).addClass('align-middle merged-cell');
                    for (var j = startRow + 1; j < startRow + count; j++) {
                        $(rows[j]).find('td:eq(1)').hide();
                    }
                }
                currentOrderId = orderId;
                startRow = i;
                count = 1;
            } else {
                count++;
            }
            
            
            if (i === rowData.length - 1 && count > 1) {
                $(rows[startRow]).find('td:eq(1)').attr('rowspan', count).addClass('align-middle merged-cell');
                for (var j = startRow + 1; j < startRow + count; j++) {
                    $(rows[j]).find('td:eq(1)').hide();
                }
            }
        }
        
        
        currentOrderId = null;
        currentProduct = null;
        startRow = 0;
        count = 0;
        
        for (var i = 0; i < rowData.length; i++) {
            var orderId = 'CPO-' + rowData[i].order_id;
            var product = rowData[i].product;
            
            if (currentOrderId !== orderId || currentProduct !== product) {
                if (count > 1) {
                    
                    $(rows[startRow]).find('td:eq(2)').attr('rowspan', count).addClass('align-middle merged-cell');
                    for (var j = startRow + 1; j < startRow + count; j++) {
                        $(rows[j]).find('td:eq(2)').hide();
                    }
                }
                currentOrderId = orderId;
                currentProduct = product;
                startRow = i;
                count = 1;
            } else {
                count++;
            }
            
            
            if (i === rowData.length - 1 && count > 1) {
                $(rows[startRow]).find('td:eq(2)').attr('rowspan', count).addClass('align-middle merged-cell');
                for (var j = startRow + 1; j < startRow + count; j++) {
                    $(rows[j]).find('td:eq(2)').hide();
                }
            }
        }
        
        currentOrderId = null;
        currentProduct = null;
        currentAllocatedQty = null;
        startRow = 0;
        count = 0;
        
        for (var i = 0; i < rowData.length; i++) {
            var orderId = 'CPO-' + rowData[i].order_id;
            var product = rowData[i].product;
            var allocatedQty = rowData[i].allocatedqty;
            
            if (currentOrderId !== orderId || currentProduct !== product || currentAllocatedQty !== allocatedQty) {
                if (count > 1) {
                    
                    $(rows[startRow]).find('td:eq(3)').attr('rowspan', count).addClass('align-middle merged-cell');
                    for (var j = startRow + 1; j < startRow + count; j++) {
                        $(rows[j]).find('td:eq(3)').hide();
                    }
                }
                currentOrderId = orderId;
                currentProduct = product;
                currentAllocatedQty = allocatedQty;
                startRow = i;
                count = 1;
            } else {
                count++;
            }
            
            
            if (i === rowData.length - 1 && count > 1) {
                $(rows[startRow]).find('td:eq(3)').attr('rowspan', count).addClass('align-middle merged-cell');
                for (var j = startRow + 1; j < startRow + count; j++) {
                    $(rows[j]).find('td:eq(3)').hide();
                }
            }
        }
        

    }
    
    var table = $('#machineAllocationTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?= base_url('AllocatedMachines/getAllocationsDatatable') ?>",
            "type": "POST",
            "data": function (d) {
                d.machine_id = $('#machine').val();
                d.date = $('#date').val();
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                "orderable": false,
                "className": "text-center"
            },
            {
                "data": "order_id",
                "render": function(data) {
                    return 'CPO-' + data;
                },
                "className": "text-center font-weight-bold"
            },
            {
                "data": "product",
                "className": "text-center"
            },
            {
                "data": "allocatedqty",
                "render": function(data) {
                    return '<span class="font-weight-bold text-primary">' + data + '</span>';
                },
                "className": "text-center"
            },
            {
                "data": "type",
                "render": function(data, type, row) {
                    var machineText = row.type + '-' + row.machine;
                    if (row.s_no) {
                        machineText += '<br><small class="text-muted">SN: ' + row.s_no + '</small>';
                    }
                    
                    if (isOutputMachine(row)) {
                        machineText += '<br><small class="text-success"><i class="fas fa-check-circle"></i> Output Machine</small>';
                    }
                    
                    return machineText;
                },
                "className": "text-center"
            },
            {
                "data": "startdatetime",
                "render": function(data) {
                    return formatDateTime(data);
                },
                "className": "text-center"
            },
            {
                "data": "enddatetime",
                "render": function(data) {
                    return formatDateTime(data);
                },
                "className": "text-center"
            },
            {
                "data": "completed_status",
                "render": function(data) {
                    if (data == 1) {
                        return '<span class="badge badge-success">Completed</span>';
                    } else {
                        return '<span class="badge badge-warning">In Progress</span>';
                    }
                },
                "className": "text-center"
            },
            {
                "data": null,
                "render": function(data, type, row) {
                    const allocationId = row.idtbl_machine_allocation;
                    const currentCompleted = row.total_completed || 0;
                    const currentRejected = row.total_wastage || 0;
                    const allocatedQty = row.allocatedqty || 0;
                    const completedStatus = row.completed_status || 0;
                    const balance = allocatedQty - (currentCompleted + currentRejected);
                    
                    var html = '<div class="d-flex justify-content-center" style="gap: 3px;">' +
                        '<button class="btn btn-xs btn-info view-quantities-btn" ' +
                            'data-id="' + allocationId + '" ' +
                            'data-completed="' + currentCompleted + '" ' +
                            'data-waste="' + currentRejected + '" ' +
                            'data-allocated="' + allocatedQty + '" ' +
                            'title="View Quantities"><i class="fa fa-eye"></i></button>' +
                        '<button class="btn btn-xs btn-success add-completed-btn" ' +
                            'data-id="' + allocationId + '" ' +
                            'data-current="' + currentCompleted + '" ' +
                            'data-allocated="' + allocatedQty + '" ' +
                            'title="Add Completed"' + (completedStatus == 1 ? ' disabled' : '') + '>' +
                            '<i class="fa fa-plus"></i></button>' +
                        // '<button class="btn btn-xs btn-danger add-rejected-btn" ' +
                        //     'data-id="' + allocationId + '" ' +
                        //     'data-current="' + currentRejected + '" ' +
                        //     'title="Add Rejected"' + (completedStatus == 1 ? ' disabled' : '') + '>' +
                        //     '<i class="fa fa-minus"></i></button>' +
                        '</div>';
                    return html;
                },
                "orderable": false,
                "className": "text-center"
            },
            
            {
                "data": null,
                "render": function(data, type, row) {
                    const allocationId = row.idtbl_machine_allocation;
                    const completedStatus = row.completed_status || 0;
                    
                    if (isOutputMachine(row) && completedStatus == 0) {
                        return '<button class="btn btn-xs btn-success  complete-allocation-btn" ' +
                               'data-id="' + allocationId + '" ' +
                               'title="Mark as Complete">' +
                               '<i class="fas fa-check-circle"></i></button>';
                    } else {
                        return '';
                    }
                },
                "orderable": false,
                "className": "text-center"
            }
        ],
        "order": [[0, 'desc']],
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "responsive": true,
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
               '<"row"<"col-sm-12"tr>>' +
               '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        "language": {
            "emptyTable": "No allocations found",
            "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            "lengthMenu": "Show _MENU_ entries",
            "zeroRecords": "No matching records found",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            "infoFiltered": "(filtered from _MAX_ total entries)",
            "search": "Search:",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            }
        },
        "createdRow": function(row, data, dataIndex) {
            $(row).find('td').css('vertical-align', 'middle');
            // Highlight completed rows
            if (data.completed_status == 1) {
                $(row).addClass('table-success');
            }
        },
        "drawCallback": function(settings) {
            setTimeout(function() {
                applyRowSpan();
            }, 100);
        },
        "initComplete": function(settings, json) {
            setTimeout(function() {
                applyRowSpan();
            }, 100);
        }
    });

    $('#searchBtn').click(function() {
        table.ajax.reload(null, false);
    });

    $('#resetBtn').click(function() {
        $('#machine').val('');
        $('#date').val('');
        table.ajax.reload(null, false);
    });

    table.on('order.dt search.dt', function() {
        setTimeout(function() {
            applyRowSpan();
        }, 100);
    });


    $(document).on('click', '.view-quantities-btn', function () {
        const completedQty = parseFloat($(this).data('completed')) || 0;
        const wasteQty = parseFloat($(this).data('waste')) || 0;
        const allocatedQty = parseFloat($(this).data('allocated')) || 0;
        

        const balanceQty = allocatedQty - (completedQty + wasteQty);
        
        $('#viewModalCompletedQty').text(completedQty);
        $('#viewModalWasteQty').text(wasteQty);
        $('#viewModalBalanceQty').text(balanceQty);
        
        $('#viewQuantitiesModal').modal('show');
    });


    $(document).on('click', '.add-completed-btn', function () {
        const allocationId = $(this).data('id');
        const currentCompleted = $(this).data('current') || 0;
        const allocatedQty = $(this).data('allocated') || 0;
        
        $('#addCompletedModal #allocationId').val(allocationId);
        $('#addCompletedModal #allocatedQty').val(allocatedQty);
        $('#addCompletedModal #currentCompletedQty').val(currentCompleted);
        $('#addCompletedModal #completedAmount').val('');
        $('#addCompletedModal #currentCompleted').text(currentCompleted);
        $('#addCompletedModal #completedDate').val(new Date().toISOString().split('T')[0]);
        
        $('#addCompletedModal').modal('show');
    });


    $(document).on('click', '.add-rejected-btn', function () {
        const allocationId = $(this).data('id');
        const currentRejected = $(this).data('current') || 0;
        
        $('#addRejectedModal #allocationMid').val(allocationId);
        $('#addRejectedModal #rejectedAmmount').val('');
        $('#addRejectedModal #currentRejected').text(currentRejected);
        $('#addRejectedModal #damage_type').val('');
        $('#addRejectedModal #comment').val('');
        $('#addRejectedModal #rejectedDate').val(new Date().toISOString().split('T')[0]);
        $('#addRejectedModal').modal('show');
    });


    $(document).on('click', '.complete-allocation-btn', function () {
        const allocationId = $(this).data('id');
        
        
        $('#completeAllocationContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading allocation details...</p>' +
            '</div>'
        );
        
        $('#completeAllocationModal').modal('show');
        
        
        $.ajax({
            url: '<?= base_url('AllocatedMachines/checkCanComplete') ?>',
            method: 'POST',
            data: {
                allocation_id: allocationId
            },
            dataType: 'json',
            success: function (response) {
                if (response.can_complete) {
                    
                    $.ajax({
                        url: '<?= base_url('AllocatedMachines/getRelatedAllocations') ?>',
                        method: 'POST',
                        data: {
                            allocation_id: allocationId
                        },
                        dataType: 'json',
                        success: function (relatedData) {
                            
                            var html = '<div class="alert alert-success">' +
                                '<i class="fas fa-check-circle"></i> ' + response.message;
                            
                            if (response.warning) {
                                html += '<br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> ' + response.warning + '</small>';
                            }
                            
                            html += '</div>' +
                                '<h6>Production Line Summary (Order: CPO-' + response.allocation.tbl_order_idtbl_order + '):</h6>' +
                                '<div class="table-responsive">' +
                                '<table class="table table-sm table-bordered">' +
                                '<thead>' +
                                '<tr>' +
                                '<th>Machine</th>' +
                                '<th>Type</th>' +
                                '<th>Allocated Qty</th>' +
                                '<th>Completed Qty</th>' +
                                '<th>Wastage Qty</th>' +
                                '<th>Status</th>' +
                                '</tr>' +
                                '</thead>' +
                                '<tbody>';
                            
                            var finishingMachineId = allocationId;
                            var finishingMachineCompleted = 0;
                            
                            $.each(relatedData, function(index, allocation) {
                                var isFinishingMachine = allocation.tbl_machine_idtbl_machine == allocation.tbl_machine_idtbl_machine_out;
                                var status = allocation.completed_status == 1 ? 
                                    '<span class="badge badge-success">Completed</span>' : 
                                    '<span class="badge badge-warning">In Progress</span>';
                                
                                // Highlight finishing machine
                                var rowClass = isFinishingMachine ? 'table-info' : '';
                                var machineType = isFinishingMachine ? 
                                    '<span class="badge badge-primary">Finishing</span>' : 
                                    '<span class="badge badge-secondary">Processing</span>';
                                
                                if (isFinishingMachine && allocation.idtbl_machine_allocation == finishingMachineId) {
                                    finishingMachineCompleted = allocation.completedqty;
                                }
                                
                                html += '<tr class="' + rowClass + '">' +
                                    '<td>' + allocation.machine + '</td>' +
                                    '<td class="text-center">' + machineType + '</td>' +
                                    '<td class="text-center">' + allocation.allocatedqty + '</td>' +
                                    '<td class="text-center ' + (isFinishingMachine ? 'font-weight-bold text-success' : 'text-success') + '">' + 
                                        allocation.completedqty + 
                                        (isFinishingMachine ? ' <small class="text-primary">(Finished Goods)</small>' : '') +
                                    '</td>' +
                                    '<td class="text-center text-danger">' + allocation.wastageqty + '</td>' +
                                    '<td class="text-center">' + status + '</td>' +
                                    '</tr>';
                            });
                            
                            html += '</tbody>' +
                                '</table>' +
                                '</div>' +
                                '<div class="alert alert-info">' +
                                '<i class="fas fa-info-circle"></i> ' +
                                '<strong>Production Line Process:</strong><br>' +
                                '1. Raw material → Processing Machines → Finishing Machine<br>' +
                                '2. Only <strong>Finishing Machine\'s Completed Quantity</strong> is counted as Finished Goods<br>' +
                                '3. Other machines track internal processing quantities<br>' +
                                '<strong>Finished Goods Quantity to be recorded:</strong> <span class="font-weight-bold text-success">' + finishingMachineCompleted + '</span>' +
                                '</div>' +
                                '<div class="form-group">' +
                                '<label for="completionDateModal">Completion Date</label>' +
                                '<input type="date" class="form-control" id="completionDateModal" value="<?php echo date('Y-m-d'); ?>">' +
                                '</div>';
                            
                            $('#completeAllocationContent').html(html);
                            $('#completeAllocationModal').data('allocation-id', allocationId);
                        },
                        error: function (xhr, status, error) {
                            $('#completeAllocationContent').html(
                                '<div class="alert alert-danger">' +
                                '<i class="fas fa-exclamation-circle"></i> ' +
                                'Error loading production line details: ' + error +
                                '</div>'
                            );
                        }
                    });
                } else {
                    $('#completeAllocationContent').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fas fa-exclamation-circle"></i> ' +
                        response.message +
                        '</div>' +
                        '<div class="text-center mt-3">' +
                        '<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>' +
                        '</div>'
                    );
                }
            },
            error: function (xhr, status, error) {
                $('#completeAllocationContent').html(
                    '<div class="alert alert-danger">' +
                    '<i class="fas fa-exclamation-circle"></i> ' +
                    'Error checking allocation: ' + error +
                    '</div>'
                );
            }
        });
    });

    
    $('#confirmCompleteAllocation').click(function () {
        const allocationId = $('#completeAllocationModal').data('allocation-id');
        const completionDate = $('#completionDateModal').val();
        
        if (!allocationId) {
            alert('Allocation ID not found');
            return;
        }
        
        
        $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
        $(this).prop('disabled', true);
        
        $.ajax({
            url: '<?= base_url('AllocatedMachines/markAsCompleted') ?>',
            method: 'POST',
            data: {
                allocation_id: allocationId,
                completion_date: completionDate
            },
            dataType: 'json',
            success: function (response) {
                $('#confirmCompleteAllocation').html('Mark as Complete');
                $('#confirmCompleteAllocation').prop('disabled', false);
                
                if (response.success) {
                    var message = response.message;
                    alert(message);
                    $('#completeAllocationModal').modal('hide');
                    
                    table.ajax.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function (xhr, status, error) {
                $('#confirmCompleteAllocation').html('Mark as Complete');
                $('#confirmCompleteAllocation').prop('disabled', false);
                alert('Error marking as complete: ' + error);
            }
        });
    });

    
    $('#saveCompletedAmount').click(function () {
        const allocationId = $('#allocationId').val();
        const amount = parseFloat($('#completedAmount').val());
        const currentCompleted = parseFloat($('#currentCompletedQty').val()) || 0;
        const allocatedQty = parseFloat($('#allocatedQty').val()) || 0;
        const newTotal = currentCompleted + amount;
        const date = $('#completedDate').val();

        if (isNaN(amount) || amount <= 0) {
            alert('Please enter a valid amount greater than 0');
            return;
        }

        $.ajax({
            url: '<?= base_url('AllocatedMachines/InsertCompletedAmmount') ?>',
            method: 'POST',
            data: {
                allocation_id: allocationId,
                amount: amount,
                date: date
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert(response.message); 
                    
                    $('#addCompletedModal').modal('hide');
                    table.ajax.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('Error saving completed amount: ' + error);
            }
        });
    });
    
    $('#saveRejectedAmount').click(function () {
        const allocationId = $('#allocationMid').val();
        const amount = parseFloat($('#rejectedAmmount').val());
        const comment = $('#comment').val();
        const damageTypeId = $('#damage_type').val();
        const date = $('#rejectedDate').val();

        if (isNaN(amount) || amount <= 0) {
            alert('Please enter a valid amount greater than 0');
            return;
        }

        if (!damageTypeId) {
            alert('Please select a damage type');
            return;
        }

        $.ajax({
            url: '<?= base_url('AllocatedMachines/InsertRejectedAmmount') ?>',
            method: 'POST',
            data: {
                allocationId: allocationId,
                amount: amount,
                comment: comment,
                damage_type_id: damageTypeId,
                date: date
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    alert('Rejected amount added successfully!');
                    $('#addRejectedModal').modal('hide');
                    // Refresh table
                    table.ajax.reload();
                } else {
                    alert(response.message || 'Error saving rejected amount');
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('Error saving rejected amount: ' + error);
            }
        });
    });

    $('#completeAllocationModal').on('hidden.bs.modal', function () {
        $('#completeAllocationContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading allocation details...</p>' +
            '</div>'
        );
        $('#confirmCompleteAllocation').html('Mark as Complete');
        $('#confirmCompleteAllocation').prop('disabled', false);
    });
});
</script>
<?php include "include/footer.php"; ?>