<?php 
include "include/header.php";  
include "include/topnavbar.php"; 
?>
<div id="layoutSidenav">
	<div id="layoutSidenav_nav">
		<?php 
        include "include/menubar.php";
         ?>
	</div>
	<div id="layoutSidenav_content">
		<main>
			<div class="page-header page-header-light bg-white shadow">
				<div class="container-fluid">
					<div class="page-header-content py-3">
						<h1 class="page-header-title font-weight-light">
							<div class="page-header-icon"><i class="fas fa-desktop"></i></div>
							<span>Dashboard</span>
						</h1>
					</div>
				</div>
			</div>
		</main>
		<?php include "include/footerbar.php"; ?>
	</div>
</div>

<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    --warning-gradient: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
    --info-gradient: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);
}

.border-left-warning {
    border-left: 5px solid #f6c23e !important;
}
.border-left-info {
    border-left: 5px solid #36b9cc !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
}
.bg-gradient-success {
    background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
}
.bg-gradient-warning {
    background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
}
.bg-gradient-info {
    background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
}

.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.1);
}

.bg-warning-light {
    background: rgba(246, 194, 62, 0.2);
}

.bg-info-light {
    background: rgba(54, 185, 204, 0.2);
}

.modern-location-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.03);
    margin-bottom: 1rem;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.modern-location-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

.modern-location-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #4e73df, #1cc88a);
}

.location-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 1.25rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.location-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid #f0f2f5;
}

.stat-item {
    text-align: center;
    flex: 1;
}

.stat-label {
    font-size: 0.7rem;
    color: #8898aa;
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.stat-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c3e50;
}

.status-badge {
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    display: inline-block;
}

.status-critical {
    background: #fee2e2;
    color: #dc2626;
}

.status-low {
    background: #ffedd5;
    color: #9a3412;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6b7280;
}

.table td {
    vertical-align: middle;
    padding: 0.75rem;
}

.table-hover tbody tr:hover {
    background-color: #f9fafb !important;
}

.card-footer {
    border-top: 1px solid rgba(0,0,0,0.05);
}

.badge-pill {
    font-weight: 600;
    font-size: 0.75rem;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.4s ease-out;
}

.table-responsive::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.font-weight-500 {
    font-weight: 500;
}

@media (max-width: 768px) {
    .modern-location-card {
        padding: 1.25rem;
    }
    
    .stat-value {
        font-size: 1rem;
    }
}
</style>

<?php include "include/footerscripts.php"; ?>

<script>
// $(document).ready(function() {
//     loadDashboardData();
    
//     setInterval(function() {
//         loadDashboardData();
//     }, 300000);
// });

// function loadDashboardData() {
//     loadLowStockData();
//     loadFinishGoodsStock();
//     loadPendingFinishGoods();
//     loadLocationCards();
// }

// function loadLowStockData() {
//     $.ajax({
//         url: "<?php echo base_url(); ?>dashboard/get_low_stock_materials",
//         type: "GET",
//         dataType: "json",
//         success: function(response) {
//             let tbody = $('#lowStockTable tbody');
//             tbody.empty();
            
//             if (response.data && response.data.length > 0) {
//                 $('#lowStockCount').text(response.data.length);
//                 $('#totalLowStock').text(response.data.length);
                
//                 $.each(response.data.slice(0, 10), function(index, item) {
//                     let qty = parseInt(item.qty);
//                     let statusClass = qty < 5 ? 'status-critical' : 'status-low';
//                     let statusText = qty < 5 ? 'Critical' : 'Low';
                    
//                     let row = '<tr>' +
//                         '<td class="pl-3"><span class="font-weight-500">' + (item.material_name || 'N/A') + '</span></td>' +
//                         '<td>' + (item.location || 'N/A') + '</td>' +
//                         '<td class="text-right font-weight-bold">' + qty + '</td>' +
//                         '<td class="text-center pr-3"><span class="status-badge ' + statusClass + '">' + statusText + '</span></td>' +
//                         '</tr>';
//                     tbody.append(row);
//                 });
//             } else {
//                 $('#lowStockCount').text('0');
//                 $('#totalLowStock').text('0');
//                 tbody.html('<tr><td colspan="4" class="text-center py-5 text-success">' +
//                     '<i class="fas fa-check-circle mr-2"></i>All stock levels are healthy</td></tr>');
//             }
//         },
//         error: function() {
//             $('#lowStockTable tbody').html('<tr><td colspan="4" class="text-center py-5 text-danger">Error loading data</td></tr>');
//         }
//     });
// }

// function loadFinishGoodsStock() {
//     $.ajax({
//         url: "<?php echo base_url(); ?>dashboard/get_finish_goods_stock",
//         type: "GET",
//         dataType: "json",
//         success: function(response) {
//             let tbody = $('#finishGoodsTable tbody');
//             tbody.empty();
            
//             if (response.data && response.data.length > 0) {
//                 $('#finishGoodsCount').text(response.data.length);
                
//                 $.each(response.data.slice(0, 10), function(index, item) {
//                     let row = '<tr>' +
//                         '<td class="pl-3"><span class="font-weight-500">' + (item.product || 'N/A') + '</span></td>' +
//                         '<td>' + (item.location_name || 'N/A') + ' <small class="text-muted">(' + (item.location_code || '') + ')</small></td>' +
//                         '<td class="text-right pr-3 font-weight-bold text-success">' + parseFloat(item.total_quantity || 0).toFixed(2) + '</td>' +
//                         '</tr>';
//                     tbody.append(row);
//                 });
//             } else {
//                 $('#finishGoodsCount').text('0');
//                 tbody.html('<tr><td colspan="3" class="text-center py-5">No finish goods available</td></tr>');
//             }
//         },
//         error: function() {
//             $('#finishGoodsTable tbody').html('<tr><td colspan="3" class="text-center py-5 text-danger">Error loading data</td></tr>');
//         }
//     });
// }

// function loadPendingFinishGoods() {
//     $.ajax({
//         url: "<?php echo base_url(); ?>dashboard/get_pending_finish_goods",
//         type: "GET",
//         dataType: "json",
//         success: function(response) {
//             let tbody = $('#pendingTable tbody');
//             tbody.empty();
            
//             if (response.data && response.data.length > 0) {
//                 $('#pendingCount').text(response.total || response.data.length);
//                 $('#totalPendingApprovals').text(response.total || response.data.length);
                
//                 $.each(response.data.slice(0, 5), function(index, item) {
//                     let row = '<tr>' +
//                         '<td class="pl-3"><span class="font-weight-500">' + (item.product_name || 'N/A') + '</span></td>' +
//                         '<td>' + (item.location_name || 'N/A') + '</td>' +
//                         '<td class="text-right">' + parseFloat(item.transfer_qty || 0).toFixed(2) + '</td>' +
//                         '<td>' + (item.transfer_date || 'N/A') + '</td>' +
//                         '<td>' + (item.transferred_by_name || 'N/A') + '</td>' +
//                         '</tr>';
//                     tbody.append(row);
//                 });
//             } else {
//                 $('#pendingCount').text('0');
//                 $('#totalPendingApprovals').text('0');
//                 tbody.html('<tr><td colspan="5" class="text-center py-5 text-success">' +
//                     '<i class="fas fa-check-circle mr-2"></i>No pending approvals</td></tr>');
//             }
//         },
//         error: function() {
//             $('#pendingTable tbody').html('<tr><td colspan="5" class="text-center py-5 text-danger">Error loading data</td></tr>');
//         }
//     });
// }

// function loadLocationCards() {
//     $.ajax({
//         url: "<?php echo base_url(); ?>dashboard/get_finish_goods_stock",
//         type: "GET",
//         dataType: "json",
//         success: function(response) {
//             let container = $('#modernLocationCards');
//             container.empty();
            
//             if (response.location_summary && response.location_summary.length > 0) {
//                 let colors = ['primary', 'success', 'info', 'warning', 'danger'];
                
//                 $.each(response.location_summary, function(index, location) {
//                     let color = colors[index % colors.length];
//                     let bgGradient = 'bg-gradient-' + color;
                    
//                     let card = '<div class="col-xl-3 col-md-6 mb-4 d-flex align-items-stretch">' +
//                         '<div class="modern-location-card w-100">' +
//                         '<div class="location-icon ' + bgGradient + ' text-white">' +
//                         '<i class="fas fa-map-marker-alt"></i>' +
//                         '</div>' +
//                         '<h6 class="font-weight-bold mb-1">' + (location.location_name || 'Unknown') + '</h6>' +
//                         '<small class="text-muted d-block mb-3">Code: ' + (location.location_code || 'N/A') + '</small>' +
//                         '<div class="location-stats">' +
//                         '<div class="stat-item">' +
//                         '<div class="stat-label">Total</div>' +
//                         '<div class="stat-value">' + parseFloat(location.total_qty || 0).toFixed(2) + '</div>' +
//                         '</div>' +
//                         '<div class="stat-item">' +
//                         '<div class="stat-label">Items</div>' +
//                         '<div class="stat-value">' + (location.total_items || 0) + '</div>' +
//                         '</div>' +
//                         '<div class="stat-item">' +
//                         '<div class="stat-label">Avg</div>' +
//                         '<div class="stat-value">' + 
//                         (location.total_items > 0 ? (location.total_qty / location.total_items).toFixed(1) : '0') + 
//                         '</div>' +
//                         '</div>' +
//                         '</div>' +
//                         '</div>' +
//                         '</div>';
                    
//                     container.append(card);
//                 });
//             } else {
//                 container.html('<div class="col-12 text-center py-5">No location data available</div>');
//             }
//         },
//         error: function() {
//             $('#modernLocationCards').html('<div class="col-12 text-center py-5 text-danger">Error loading location data</div>');
//         }
//     });
// }

// function refreshLocationCards() {
//     $('#modernLocationCards').html('<div class="col-12 text-center py-5"><div class="spinner-border text-primary"></div></div>');
//     loadLocationCards();
// }
</script>

<?php include "include/footer.php"; ?>