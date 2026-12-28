<?php
defined('BASEPATH') or exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class Completedorder extends CI_controller
{
    public function index()
    {
        $this->load->model('Commeninfo');
        $this->load->model('Completedorderinfo');

        $result['menuaccess'] = $this->Commeninfo->Getmenuprivilege();
        
        $this->load->view('completedOrder', $result);
    }
    
    
    public function getCompletedOrdersDatatable()
    {
        $this->load->model('Completedorderinfo');
        
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search')['value'];
        $order_column = $this->input->post('order')[0]['column'];
        $order_dir = $this->input->post('order')[0]['dir'];
        
        $dateFrom = $this->input->post('date_from');
        $dateTo = $this->input->post('date_to');
        $customerId = $this->input->post('customer_id');
        $orderId = $this->input->post('order_id');
        
        $data = $this->Completedorderinfo->getCompletedOrdersForDatatable($start, $length, $search, $order_column, $order_dir, $dateFrom, $dateTo, $customerId, $orderId);
        $total_records = $this->Completedorderinfo->countAllCompletedOrders($dateFrom, $dateTo, $customerId, $orderId);
        $filtered_records = $this->Completedorderinfo->countFilteredCompletedOrders($search, $dateFrom, $dateTo, $customerId, $orderId);
        
        $response = [
            'draw' => intval($draw),
            'recordsTotal' => $total_records,
            'recordsFiltered' => $filtered_records,
            'data' => $data
        ];
        
        echo json_encode($response);
    }
    
    public function getCompletedOrderDetails()
    {
        $id = $this->input->post('id');

        $this->load->model('Completedorderinfo');
        $result = $this->Completedorderinfo->getCompletedOrderDetailsById($id);

        echo json_encode($result);
    }
    
    public function getProductionLineDetails()
    {
        $completedOrderId = $this->input->post('completed_order_id');
        
        $this->load->model('Completedorderinfo');
        $result = $this->Completedorderinfo->getProductionLineDetails($completedOrderId);
        
        echo json_encode($result);
    }


    
    public function getLocationsForTransfer()
    {
        $this->load->model('Completedorderinfo');
        $locations = $this->Completedorderinfo->getAllActiveLocations();
        echo json_encode($locations);
    }


    public function getAvailableQtyForTransfer()
    {
        $completedOrderId = $this->input->post('completed_order_id');
        
        $this->load->model('Completedorderinfo');
        
        
        $order = $this->Completedorderinfo->getCompletedOrderDetailsById($completedOrderId);
        
        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Order not found']);
            return;
        }
        
        
        $totalTransferred = $this->Completedorderinfo->getTotalTransferredQty($completedOrderId);
        
        
        $availableQty = floatval($order->total_completed_qty) - $totalTransferred;
        
        echo json_encode([
            'success' => true,
            'completed_qty' => floatval($order->total_completed_qty),
            'total_transferred' => $totalTransferred,
            'available_qty' => $availableQty,
            'product_name' => $order->product_name
        ]);
    }


    public function saveStockTransfer()
    {
        $this->load->model('Completedorderinfo');
        
        $completedOrderId = $this->input->post('completed_order_id');
        $transferQty = floatval($this->input->post('transfer_qty'));
        $locationId = $this->input->post('location_id');
        $remarks = $this->input->post('remarks');
        
        
        $order = $this->Completedorderinfo->getCompletedOrderDetailsById($completedOrderId);
        
        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Order not found']);
            return;
        }
        
        
        $totalTransferred = $this->Completedorderinfo->getTotalTransferredQty($completedOrderId);
        $availableQty = floatval($order->total_completed_qty) - $totalTransferred;
        
        
        if ($transferQty <= 0) {
            echo json_encode(['success' => false, 'message' => 'Transfer quantity must be greater than 0']);
            return;
        }
        
        if ($transferQty > $availableQty) {
            echo json_encode([
                'success' => false, 
                'message' => "Cannot transfer more than available quantity. Available: {$availableQty}"
            ]);
            return;
        }
        
        
        $newTotalTransferred = $totalTransferred + $transferQty;
        
        
        $transferData = [
            'tbl_completed_order_id' => $completedOrderId,
            'tbl_item_id' => $order->product_id,
            'tbl_location_id' => $locationId,
            'transfer_qty' => $transferQty,
            'total_transferred_qty' => $newTotalTransferred,
            'transfer_date' => date('Y-m-d'),
            'transfer_datetime' => date('Y-m-d H:i:s'),
            'transferred_by' => $this->session->userdata('userid'),
            'remarks' => $remarks,
            'status' => 1,
            'insertdatetime' => date('Y-m-d H:i:s')
        ];
        
        
        $result = $this->Completedorderinfo->saveStockTransfer($transferData);
        
        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => 'Stock transferred successfully!',
                'remaining_qty' => ($availableQty - $transferQty)
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save transfer']);
        }
    }


    public function getStockTransferHistory()
    {
        $completedOrderId = $this->input->post('completed_order_id');
        
        $this->load->model('Completedorderinfo');
        $history = $this->Completedorderinfo->getStockTransferHistory($completedOrderId);
        
        echo json_encode($history);
    }
}