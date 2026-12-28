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
                        <h1 class="page-header-title font-weight-bold text-dark">
                            <div class="page-header-icon"><i class="fas fa-check-circle"></i></div>
                            <span>Completed Orders</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="container-fluid mt-2 p-0 p-2">
                <div class="card">
                    <div class="card-body p-0 p-2">
                        <table class="table table-bordered table-striped table-sm nowrap" id="completedOrdersTable" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Order Id</th>
                                    <th>Product</th>
                                    <th>Customer</th>
                                    <th>Quantity</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modal for Viewing Order Details -->
        <div class="modal fade" id="viewOrderDetailsModal" tabindex="-1" aria-labelledby="viewOrderDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header text-dark">
                        <h5 class="modal-title" id="viewOrderDetailsModalLabel">Completed Order Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs" id="orderDetailTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="order-tab" data-toggle="tab" href="#orderDetails" role="tab" aria-controls="orderDetails" aria-selected="true">Order Information</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="production-tab" data-toggle="tab" href="#productionLineDetails" role="tab" aria-controls="productionLineDetails" aria-selected="false">Production Line Details</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="transfer-tab" data-toggle="tab" href="#transferHistoryDetails" role="tab" aria-controls="transferHistoryDetails" aria-selected="false">Transfer History</a>
                            </li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content mt-3" id="orderDetailContent">
                            <!-- Order Information Tab -->
                            <div class="tab-pane fade show active" id="orderDetails" role="tabpanel" aria-labelledby="order-tab">
                                <div id="orderContent">
                                    <!-- Content will be loaded via AJAX -->
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading order details...</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Production Line Details Tab -->
                            <div class="tab-pane fade" id="productionLineDetails" role="tabpanel" aria-labelledby="production-tab">
                                <div id="productionContent">
                                    <!-- Content will be loaded via AJAX -->
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading production line details...</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Transfer History Tab -->
                            <div class="tab-pane fade" id="transferHistoryDetails" role="tabpanel" aria-labelledby="transfer-tab">
                                <div id="transferContent">
                                    <!-- Content will be loaded via AJAX -->
                                    <div class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Loading...</span>
                                        </div>
                                        <p class="mt-2">Loading transfer history...</p>
                                    </div>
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

        <!-- Modal for Stock Transfer -->
        <div class="modal fade" id="stockTransferModal" tabindex="-1" aria-labelledby="stockTransferModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header text-dark bg-light">
                        <h5 class="modal-title" id="stockTransferModalLabel">Transfer Stock to Warehouse</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="stockTransferForm">
                            <input type="hidden" id="transfer_completed_order_id" name="completed_order_id">
                            
                            <div class="form-group d-none">
                                <label for="product_name" class="small font-weight-bold">Product:</label>
                                <input type="text" class="form-control form-control-sm" id="transfer_product_name" readonly>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group d-none">
                                        <label for="completed_qty" class="small font-weight-bold">Completed Qty:</label>
                                        <input type="text" class="form-control form-control-sm" id="completed_qty" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group d-none">
                                        <label for="available_qty" class="small font-weight-bold">Available for Transfer:</label>
                                        <input type="text" class="form-control form-control-sm bg-success text-white" id="available_qty" readonly>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="location_id" class="small font-weight-bold">Warehouse Location: <span class="text-danger">*</span></label>
                                <select class="form-control form-control-sm" id="location_id" name="location_id" required>
                                    <option value="">Select Warehouse</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="transfer_qty" class="small font-weight-bold">Transfer Quantity: <span class="text-danger">*</span></label>
                                <input type="number" class="form-control form-control-sm" id="transfer_qty" name="transfer_qty" step="0.01" min="0.01" required placeholder="Enter quantity to transfer">
                                <small class="form-text text-muted" id="qty_help">Enter quantity to transfer</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="transfer_remarks" class="small font-weight-bold">Remarks (Optional):</label>
                                <textarea class="form-control form-control-sm" id="transfer_remarks" name="remarks" rows="2" placeholder="Any remarks about this transfer"></textarea>
                            </div>
                            
                            <div class="alert alert-info small mb-0" id="transfer_summary">
                                <i class="fas fa-info-circle"></i> Summary will appear here
                            </div>
                        </form>
                        
                        <!-- Transfer History Section -->
                        <div class="mt-3" id="transferHistorySection" style="display: none;">
                            <h6 class="border-bottom pb-1">Previous Transfers</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered small" id="transferHistoryTable">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Warehouse</th>
                                            <th>Qty</th>
                                            <th>By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- History will be loaded here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success btn-sm" id="btnConfirmTransfer">Confirm Transfer</button>
                    </div>
                </div>
            </div>
        </div>

        <?php include "include/footerbar.php"; ?>
    </div>
</div>
<?php include "include/footerscripts.php"; ?>
<script>
$(document).ready(function() {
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


    var table = $('#completedOrdersTable').DataTable({
        "destroy": true,
        "processing": true,
        "serverSide": true,
        dom: "<'row'<'col-sm-5'B><'col-sm-2'l><'col-sm-5'f>>" + "<'row'<'col-sm-12'tr>>" + "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        responsive: true,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, 'All'],
        ],
        "buttons": [
            { 
                extend: 'csv', 
                className: 'btn btn-success btn-sm', 
                title: 'Completed Orders Information', 
                text: '<i class="fas fa-file-csv mr-2"></i> CSV',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            },
            { 
                extend: 'pdf', 
                className: 'btn btn-danger btn-sm', 
                title: 'Completed Orders Information', 
                text: '<i class="fas fa-file-pdf mr-2"></i> PDF',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            },
            { 
                extend: 'print', 
                title: 'Completed Orders Information',
                className: 'btn btn-primary btn-sm', 
                text: '<i class="fas fa-print mr-2"></i> Print',
                exportOptions: {
                    columns: ':not(:last-child)'
                },
                customize: function (win) {
                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css('font-size', 'inherit');
                }, 
            },
        ],
        ajax: {
            url: "<?php echo base_url('Completedorder/getCompletedOrdersDatatable') ?>",
            type: "POST",
        },
        "order": [[ 0, "desc" ]],
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                },
                "className": "text-center"
            },
            {
                "data": "idtbl_customer_porder",
                "render": function(data) {
                    return 'CPO-' + data;
                },
                "className": "text-center font-weight-bold"
            },
            {
                "data": "product_name",
                "className": "text-center"
            },
            {
                "data": "customer_name",
                "className": "text-center"
            },
            {
                "data": "total_completed_qty",
                "render": function(data, type, row) {
                    // Check if all stock has been transferred
                    var isFullyTransferred = (row.is_fully_transferred == 1);
                    
                    if (isFullyTransferred) {
                        return '<div class="d-flex flex-column align-items-center">' +
                               '<span class="font-weight-bold text-success">' + data + '</span>' +
                               '<small class="badge badge-success mt-1">Transferred to Store</small>' +
                               '</div>';
                    } else {
                        // Show transfer progress if partial transfer exists
                        var transferredQty = row.transferred_qty || 0;
                        var remainingQty = parseFloat(data) - transferredQty;
                        
                        if (transferredQty > 0) {
                            return '<div class="d-flex flex-column align-items-center">' +
                                   '<span class="font-weight-bold text-primary">' + data + '</span>' +
                                   '<small class="text-muted">' + transferredQty + ' transferred</small>' +
                                   '<small class="text-warning">' + remainingQty + ' remaining</small>' +
                                   '</div>';
                        } else {
                            return '<span class="font-weight-bold text-info">' + data + '</span>';
                        }
                    }
                },
                "className": "text-center"
            },
            {
                "targets": -1,
                "className": 'text-right',
                "data": null,
                "render": function(data, type, full) {
                    const completedOrderId = full.idtbl_completed_orders;
                    const isFullyTransferred = (full.is_fully_transferred == 1);
                    
                    var button = '';
                    button += '<button class="btn btn-info btn-sm btn-view-details mr-1" data-id="' + completedOrderId + '" title="View Order Details"><i class="fas fa-eye"></i></button>';
                    
                    if (!isFullyTransferred) {
                        button += '<button class="btn btn-warning btn-sm btn-stock-transfer mr-1" data-id="' + completedOrderId + '" data-product="' + full.product_name + '" title="Stock Transfer"><i class="fas fa-exchange-alt"></i></button>';
                    } else {
                        button += '<span class="badge badge-success mr-1" title="Stock Transfer Complete"><i class="fas fa-check"></i> Transferred</span>';
                    }
                    
                    return button;
                }
            }
        ],
        drawCallback: function(settings) {
            $('[data-toggle="tooltip"]').tooltip();
        }
    });

    $(document).on('click', '.btn-view-details', function () {
        const completedOrderId = $(this).data('id');
        $('#viewOrderDetailsModal').data('order-id', completedOrderId);
        
        $('#orderDetailTabs .nav-link').removeClass('active');
        $('#order-tab').addClass('active');
        $('#orderDetailContent .tab-pane').removeClass('show active');
        $('#orderDetails').addClass('show active');
        
        $('#orderContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading order details...</p>' +
            '</div>'
        );
        
        $('#productionContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading production line details...</p>' +
            '</div>'
        );
        
        $('#transferContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading transfer history...</p>' +
            '</div>'
        );
        
        $('#viewOrderDetailsModal').modal('show');
        
        loadOrderDetails(completedOrderId);
    });

    function loadOrderDetails(completedOrderId) {
        $.ajax({
            url: '<?= base_url('Completedorder/getCompletedOrderDetails') ?>',
            method: 'POST',
            data: {
                id: completedOrderId
            },
            dataType: 'json',
            success: function (response) {
                if (response) {
                    var transferredQty = response.transferred_qty || 0;
                    var remainingQty = parseFloat(response.total_completed_qty) - transferredQty;
                    var isFullyTransferred = transferredQty >= parseFloat(response.total_completed_qty);
                    
                    var html = '<div class="row">' +
                        '<div class="col-md-6">' +
                        '<h6>Order Information</h6>' +
                        '<table class="table table-sm table-bordered small">' +
                        '<tr><th width="40%">Order ID:</th><td>CPO-' + response.idtbl_customer_porder + '</td></tr>' +
                        '<tr><th>Order Date:</th><td>' + formatDate(response.podate) + '</td></tr>' +
                        '<tr><th>Product:</th><td>' + response.product_name + '</td></tr>' +
                        '<tr><th>Order Quantity:</th><td>' + (response.order_total_qty || 0) + '</td></tr>' +
                        '<tr><th>Completed Quantity:</th><td class="font-weight-bold text-success">' + response.total_completed_qty + '</td></tr>' +
                        '<tr><th>Completion Date:</th><td>' + formatDate(response.completion_date) + '</td></tr>' +
                        '<tr><th>Completed By:</th><td>' + (response.completed_by_name || 'N/A') + '</td></tr>' +
                        '<tr><th>Remarks:</th><td>' + (response.remarks || 'No comments') + '</td></tr>' +
                        '</table>' +
                        '</div>';
                    

                    // Customer information section
                    html += '<div class="row mt-3">' +
                        '<div class="col-md-12">' +
                        '<h6>Customer Information</h6>' +
                        '<table class="table table-sm table-bordered small">' +
                        '<tr><th width="20%">Customer Name:</th><td>' + response.customer_name + '</td></tr>';
                    
                    if (response.bus_reg_no) {
                        html += '<tr><th>Business Reg No:</th><td>' + response.bus_reg_no + '</td></tr>';
                    }
                    
                    if (response.nic) {
                        html += '<tr><th>NIC:</th><td>' + response.nic + '</td></tr>';
                    }
                    
                    html += '<tr><th>Telephone:</th><td>' + (response.telephone_no || 'N/A') + '</td></tr>';
                    
                    if (response.address_line1) {
                        html += '<tr><th>Address:</th><td>' + response.address_line1;
                        if (response.address_line2) {
                            html += ', ' + response.address_line2;
                        }
                        if (response.city) {
                            html += ', ' + response.city;
                        }
                        html += '</td></tr>';
                    }
                    
                    html += '</table>' +
                        '</div>' +
                        '</div>';
                    
                    $('#orderContent').html(html);
                } else {
                    $('#orderContent').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fas fa-exclamation-circle"></i> Order details not found' +
                        '</div>'
                    );
                }
            },
            error: function (xhr, status, error) {
                $('#orderContent').html(
                    '<div class="alert alert-danger">' +
                    '<i class="fas fa-exclamation-circle"></i> ' +
                    'Error loading order details: ' + error +
                    '</div>'
                );
            }
        });
    }

    function loadProductionLineDetails(completedOrderId) {
        $.ajax({
            url: '<?= base_url('Completedorder/getProductionLineDetails') ?>',
            method: 'POST',
            data: {
                completed_order_id: completedOrderId
            },
            dataType: 'json',
            success: function (response) {
                if (response && response.length > 0) {
                    var html = '<h6>Production Line Process</h6>' +
                        '<div class="table-responsive">' +
                        '<table class="table table-sm table-bordered small">' +
                        '<thead>' +
                        '<tr>' +
                        '<th>#</th>' +
                        '<th>Machine</th>' +
                        '<th>Type</th>' +
                        '<th>Serial No</th>' +
                        '<th>Allocated Qty</th>' +
                        '<th>Completed Qty</th>' +
                        '<th>Wastage Qty</th>' +
                        '<th>Balance</th>' +
                        '<th>Start Date</th>' +
                        '<th>End Date</th>' +
                        '<th>Status</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>';
                    
                    $.each(response, function(index, allocation) {
                        var isFinishingMachine = allocation.tbl_machine_idtbl_machine == allocation.tbl_machine_idtbl_machine_out;
                        var status = allocation.completed_status == 1 ? 
                            '<span class="badge badge-success">Completed</span>' : 
                            '<span class="badge badge-warning">In Progress</span>';
                        
                        // Highlight finishing machine
                        var rowClass = isFinishingMachine ? 'table-info' : '';
                        var machineType = isFinishingMachine ? 
                            '<span class="badge badge-primary">Finishing</span>' : 
                            '<span class="badge badge-secondary">Processing</span>';
                        
                        var completedQty = parseFloat(allocation.completedqty) || 0;
                        var wastageQty = parseFloat(allocation.wastageqty) || 0;
                        var allocatedQty = parseFloat(allocation.allocatedqty) || 0;
                        var balance = allocatedQty - (completedQty + wastageQty);
                        

                        var balanceClass = '';
                        if (balance > 0) {
                            balanceClass = 'text-warning'; // work remaining
                        } else if (balance < 0) {
                            balanceClass = 'text-danger'; // over-produced
                        } else {
                            balanceClass = 'text-success';
                        }
                        
                        html += '<tr class="' + rowClass + '">' +
                            '<td class="text-center">' + (index + 1) + '</td>' +
                            '<td>' + allocation.machine + '</td>' +
                            '<td class="text-center">' + machineType + '</td>' +
                            '<td class="text-center">' + (allocation.machine_sn || 'N/A') + '</td>' +
                            '<td class="text-center">' + allocatedQty + '</td>' +
                            '<td class="text-center ' + (isFinishingMachine ? 'font-weight-bold text-success' : 'text-success') + '">' + 
                                completedQty + 
                                (isFinishingMachine ? ' <small class="text-primary">(Finished Goods)</small>' : '') +
                            '</td>' +
                            '<td class="text-center text-danger">' + wastageQty + '</td>' +
                            '<td class="text-center ' + balanceClass + ' font-weight-bold">' + balance + '</td>' +
                            '<td class="text-center">' + formatDateTime(allocation.startdatetime) + '</td>' +
                            '<td class="text-center">' + formatDateTime(allocation.enddatetime) + '</td>' +
                            '<td class="text-center">' + status + '</td>' +
                            '</tr>';
                    });
                    
                    html += '</tbody>' +
                        '</table>' +
                        '</div>';
                    
                    $('#productionContent').html(html);
                } else {
                    $('#productionContent').html(
                        '<div class="alert alert-warning">' +
                        '<i class="fas fa-exclamation-triangle"></i> ' +
                        'No production line details found for this order' +
                        '</div>'
                    );
                }
            },
            error: function (xhr, status, error) {
                $('#productionContent').html(
                    '<div class="alert alert-danger">' +
                    '<i class="fas fa-exclamation-circle"></i> ' +
                    'Error loading production line details: ' + error +
                    '</div>'
                );
            }
        });
    }

    function loadTransferHistory(completedOrderId) {
        $.ajax({
            url: '<?= base_url('Completedorder/getStockTransferHistory') ?>',
            method: 'POST',
            data: {
                completed_order_id: completedOrderId
            },
            dataType: 'json',
            success: function (history) {
                if (history && history.length > 0) {
                    var html = '<h6>Stock Transfer History</h6>' +
                        '<div class="table-responsive">' +
                        '<table class="table table-sm table-bordered small">' +
                        '<thead>' +
                        '<tr>' +
                        '<th>#</th>' +
                        '<th>Date</th>' +
                        '<th>Warehouse</th>' +
                        '<th>Quantity</th>' +
                        '<th>Transferred By</th>' +
                        '<th>Remarks</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>';
                    
                    var totalTransferred = 0;
                    
                    $.each(history, function(index, transfer) {
                        totalTransferred += parseFloat(transfer.transfer_qty);
                        
                        html += '<tr>' +
                            '<td class="text-center">' + (index + 1) + '</td>' +
                            '<td>' + formatDate(transfer.transfer_date) + '<br>' +
                            '<small class="text-muted">' + formatDateTime(transfer.transfer_datetime) + '</small></td>' +
                            '<td>' + transfer.warehouse_name + '<br>' +
                            '<small class="text-muted">Code: ' + transfer.warehouse_code + '</small></td>' +
                            '<td class="text-center text-success font-weight-bold">' + parseFloat(transfer.transfer_qty).toFixed(2) + '</td>' +
                            '<td>' + transfer.transferred_by_name + '</td>' +
                            '<td><small>' + (transfer.remarks || '-') + '</small></td>' +
                            '</tr>';
                    });
                    
                    html += '</tbody>' +
                        '</table>' +
                        '<div class="alert alert-info mt-3">' +
                        '<i class="fas fa-chart-bar mr-2"></i>' +
                        '<strong>Total Transferred: ' + totalTransferred.toFixed(2) + ' units</strong>' +
                        '</div>' +
                        '</div>';
                    
                    $('#transferContent').html(html);
                } else {
                    $('#transferContent').html(
                        '<div class="alert alert-warning">' +
                        '<i class="fas fa-exclamation-triangle"></i> ' +
                        'No transfer history found for this order' +
                        '</div>'
                    );
                }
            },
            error: function (xhr, status, error) {
                $('#transferContent').html(
                    '<div class="alert alert-danger">' +
                    '<i class="fas fa-exclamation-circle"></i> ' +
                    'Error loading transfer history: ' + error +
                    '</div>'
                );
            }
        });
    }

    $(document).on('click', '.btn-stock-transfer', function () {
        const completedOrderId = $(this).data('id');
        const productName = $(this).data('product');
        
        $('#transfer_completed_order_id').val(completedOrderId);
        $('#transfer_product_name').val(productName);
        
        $('#stockTransferForm')[0].reset();
        $('#location_id').html('<option value="">Select Warehouse</option>');
        $('#transfer_summary').html('<i class="fas fa-info-circle"></i> Summary will appear here');
        $('#transferHistorySection').hide();
        
        loadLocationsForTransfer();
        
        loadAvailableQtyAndHistory(completedOrderId);
        
        $('#stockTransferModal').modal('show');
    });

    function loadLocationsForTransfer() {
        $.ajax({
            url: '<?= base_url('Completedorder/getLocationsForTransfer') ?>',
            method: 'GET',
            dataType: 'json',
            success: function (response) {
                var options = '<option value="">Select Warehouse</option>';
                $.each(response, function(index, location) {
                    options += '<option value="' + location.idtbl_location + '">' + 
                              location.location + ' (' + location.code + ')</option>';
                });
                $('#location_id').html(options);
            },
            error: function () {
                $('#location_id').html('<option value="">Error loading locations</option>');
            }
        });
    }

function loadAvailableQtyAndHistory(completedOrderId) {
    $.ajax({
        url: '<?= base_url('Completedorder/getAvailableQtyForTransfer') ?>',
        method: 'POST',
        data: {
            completed_order_id: completedOrderId
        },
        dataType: 'json',
        success: function (response) {
            if (response.success) {
                $('#completed_qty').val(response.completed_qty);
                $('#available_qty').val(response.available_qty);
                
                const row = table.row(function(idx, data, node) {
                    return data.idtbl_completed_orders == completedOrderId;
                });
                
                let remainingQty = response.available_qty; 
                
                if (row.length) {
                    const rowData = row.data();
                    const totalCompletedQty = parseFloat(rowData.total_completed_qty) || 0;
                    const transferredQty = parseFloat(rowData.transferred_qty) || 0;
                    remainingQty = totalCompletedQty - transferredQty;
                    
                    if (remainingQty < 0) remainingQty = 0;
                }
                
                $('#transfer_qty').attr('max', remainingQty);
                
                $('#qty_help').text('Remaining available: ' + remainingQty + ' units');
                
                $('#available_qty').val(remainingQty);
                
                loadTransferHistoryForModal(completedOrderId);
            } else {
                showError(response.message);
            }
        },
        error: function () {
            showError('Error loading available quantity');
        }
    });
}


    function loadTransferHistoryForModal(completedOrderId) {
        $.ajax({
            url: '<?= base_url('Completedorder/getStockTransferHistory') ?>',
            method: 'POST',
            data: {
                completed_order_id: completedOrderId
            },
            dataType: 'json',
            success: function (history) {
                if (history.length > 0) {
                    var html = '';
                    $.each(history, function(index, transfer) {
                        html += '<tr>' +
                            '<td>' + formatDate(transfer.transfer_date) + '</td>' +
                            '<td>' + transfer.warehouse_name + '<br><small class="text-muted">' + transfer.warehouse_code + '</small></td>' +
                            '<td class="text-success font-weight-bold">' + transfer.transfer_qty + '</td>' +
                            '<td><small>' + transfer.transferred_by_name + '</small></td>' +
                            '</tr>';
                    });
                    $('#transferHistoryTable tbody').html(html);
                    $('#transferHistorySection').show();
                } else {
                    $('#transferHistorySection').hide();
                }
            },
            error: function () {
                $('#transferHistorySection').hide();
            }
        });
    }

    $('#production-tab').on('click', function() {
        const completedOrderId = $('#viewOrderDetailsModal').data('order-id');
        if (completedOrderId) {
            loadProductionLineDetails(completedOrderId);
        }
    });

    $('#transfer-tab').on('click', function() {
        const completedOrderId = $('#viewOrderDetailsModal').data('order-id');
        if (completedOrderId) {
            loadTransferHistory(completedOrderId);
        }
    });

    $('#transfer_qty').on('input', function() {
        updateTransferSummary();
    });

    $('#location_id').on('change', function() {
        updateTransferSummary();
    });

function updateTransferSummary() {
    const transferQty = parseFloat($('#transfer_qty').val()) || 0;
    const remainingQty = parseFloat($('#available_qty').val()) || 0;
    const locationText = $('#location_id option:selected').text();
    const productName = $('#transfer_product_name').val();
    
    if (transferQty > 0 && locationText !== 'Select Warehouse') {
        if (transferQty > remainingQty) {
            $('#transfer_summary').html(
                '<div class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' +
                'Cannot transfer ' + transferQty + ' units. Only ' + remainingQty + ' remaining!</div>'
            );
        } else {
            const newRemainingQty = remainingQty - transferQty;
            $('#transfer_summary').html(
                '<div><i class="fas fa-sync-alt"></i> ' +
                '<strong>Transfer Summary:</strong><br>' +
                'Transfer ' + transferQty + ' units of "' + productName + '"<br>' +
                'To: ' + locationText + '<br>' +
                'Remaining after transfer: ' + newRemainingQty + ' units</div>'
            );
        }
    } else {
        $('#transfer_summary').html('<i class="fas fa-info-circle"></i> Complete the form to see summary');
    }
}

$('#btnConfirmTransfer').on('click', function() {
    
    if (!$('#stockTransferForm')[0].checkValidity()) {
        $('#stockTransferForm').find(':invalid').first().focus();
        return;
    }
    
    const transferQty = parseFloat($('#transfer_qty').val());
    const remainingQty = parseFloat($('#available_qty').val()); 
    
    if (transferQty > remainingQty) {
        showError('Transfer quantity exceeds remaining quantity');
        return;
    }
    
    
    if (confirm("Are you sure you want to transfer " + transferQty + " units to selected warehouse?")) {
        transferStock();
    }
});

    
    function transferStock() {
        const formData = {
            completed_order_id: $('#transfer_completed_order_id').val(),
            transfer_qty: $('#transfer_qty').val(),
            location_id: $('#location_id').val(),
            remarks: $('#transfer_remarks').val()
        };
        
        $.ajax({
            url: '<?= base_url('Completedorder/saveStockTransfer') ?>',
            method: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    
                    alert('Stock transferred successfully!');
                    
                    
                    $('#stockTransferModal').modal('hide');
                    
                    
                    table.ajax.reload(null, false);
                    
                    
                    if ($('#viewOrderDetailsModal').is(':visible')) {
                        const orderId = $('#viewOrderDetailsModal').data('order-id');
                        loadOrderDetails(orderId);
                        
                        
                        if ($('#transfer-tab').hasClass('active')) {
                            loadTransferHistory(orderId);
                        }
                    }
                } else {
                    showError(response.message);
                }
            },
            error: function (xhr, status, error) {
                showError('Error transferring stock: ' + error);
            }
        });
    }

    
    function showError(message) {
        $('#transfer_summary').html(
            '<div class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' + message + '</div>'
        );
    }

    
    $('#stockTransferModal').on('shown.bs.modal', function () {
        updateTransferSummary();
    });

    
    setInterval(function() {
        table.ajax.reload(null, false);
    }, 60000);

    
    $('#viewOrderDetailsModal').on('hidden.bs.modal', function () {
        $('#orderContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading order details...</p>' +
            '</div>'
        );
        
        $('#productionContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading production line details...</p>' +
            '</div>'
        );
        
        $('#transferContent').html(
            '<div class="text-center">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="sr-only">Loading...</span>' +
            '</div>' +
            '<p class="mt-2">Loading transfer history...</p>' +
            '</div>'
        );
        
        
        $('#orderDetailTabs .nav-link').removeClass('active');
        $('#order-tab').addClass('active');
        $('#orderDetailContent .tab-pane').removeClass('show active');
        $('#orderDetails').addClass('show active');
    });

    
    $('#stockTransferModal').on('hidden.bs.modal', function () {
        $('#stockTransferForm')[0].reset();
        $('#transfer_summary').html('<i class="fas fa-info-circle"></i> Summary will appear here');
        $('#transferHistorySection').hide();
    });
});

function deactive_confirm() {
    return confirm("Are you sure you want to deactive this?");
}

function active_confirm() {
    return confirm("Are you sure you want to active this?");
}

function delete_confirm() {
    return confirm("Are you sure you want to remove this?");
}

function action(data) {
    var obj = JSON.parse(data);
    $.notify({
        icon: obj.icon,
        title: obj.title,
        message: obj.message,
        url: obj.url,
        target: obj.target
    }, {
        element: 'body',
        position: null,
        type: obj.type,
        allow_dismiss: true,
        newest_on_top: false,
        showProgressbar: false,
        placement: {
            from: "top",
            align: "center"
        },
        offset: 100,
        spacing: 10,
        z_index: 1031,
        delay: 5000,
        timer: 1000,
        url_target: '_blank',
        mouse_over: null,
        animate: {
            enter: 'animated fadeInDown',
            exit: 'animated fadeOutUp'
        },
        onShow: null,
        onShown: null,
        onClose: null,
        onClosed: null,
        icon_type: 'class',
        template: '<div data-notify="container" class="col-xs-11 col-sm-3 alert alert-{0}" role="alert">' +
            '<button type="button" aria-hidden="true" class="close" data-notify="dismiss">×</button>' +
            '<span data-notify="icon"></span> ' +
            '<span data-notify="title">{1}</span> ' +
            '<span data-notify="message">{2}</span>' +
            '<div class="progress" data-notify="progressbar">' +
            '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
            '</div>' +
            '<a href="{3}" target="{4}" data-notify="url"></a>' +
            '</div>'
    });
}
</script>