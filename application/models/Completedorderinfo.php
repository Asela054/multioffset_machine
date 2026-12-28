<?php
class Completedorderinfo extends CI_Model
{
    public function getCompletedOrdersForDatatable($start, $length, $search, $order_column, $order_dir, $dateFrom = null, $dateTo = null, $customerId = null, $orderId = null)
    {
        $column_map = [
            0 => 'co.idtbl_completed_orders',
            1 => 'cpo.idtbl_customerinquiry',
            2 => 'mi.itemname',
            3 => 'cust.name',
            4 => 'co.total_completed_qty',
            5 => 'co.completion_date',
            6 => 'co.transfer_status',
            7 => 'usr.username',
            8 => 'cpo.remarks'
        ];
        
        $order_by = isset($column_map[$order_column]) ? $column_map[$order_column] : 'co.completion_date DESC';
        
        $this->db->select('
            co.idtbl_completed_orders,
            co.total_completed_qty,
            co.total_allocated_qty,
            co.total_wastage_qty,
            co.completion_date,
            co.completed_by,
            co.insertdatetime,
            co.tbl_order_idtbl_order,
            co.tbl_cost_items_idtbl_cost_items,
            co.tbl_machine_allocation_idtbl_machine_allocation,
            cpo.idtbl_customerinquiry,
            cpo.podate,
            cpo.remarks,
            mi.itemname as product_name,
            cust.name as customer_name,
            cust.telephone_no,
            cust.address_line1,
            cust.address_line2,
            cust.city,
            usr.username as completed_by_name,
            COALESCE(sf.total_transferred, 0) as transferred_qty,
            CASE 
                WHEN COALESCE(sf.total_transferred, 0) >= co.total_completed_qty THEN 1
                ELSE 0
            END as is_fully_transferred,
            CASE 
                WHEN COALESCE(sf.total_transferred, 0) >= co.total_completed_qty THEN "completed"
                WHEN COALESCE(sf.total_transferred, 0) > 0 THEN "partial"
                ELSE "pending"
            END as transfer_status
        ');
        $this->db->from('tbl_completed_orders as co');
        $this->db->join('tbl_customerinquiry as cpo', 'cpo.idtbl_customerinquiry = co.tbl_order_idtbl_order');
        $this->db->join('tbl_mainitems as mi', 'mi.idtbl_mainitems = co.tbl_cost_items_idtbl_cost_items');
        $this->db->join('tbl_customer as cust', 'cust.idtbl_customer = cpo.tbl_customer_idtbl_customer');
        $this->db->join('tbl_user as usr', 'usr.idtbl_user = co.completed_by', 'left');
        $this->db->join('(SELECT tbl_completed_order_id, SUM(transfer_qty) as total_transferred 
                          FROM tbl_stock_finishgoods 
                          WHERE status = 1 
                          GROUP BY tbl_completed_order_id) as sf', 
                          'sf.tbl_completed_order_id = co.idtbl_completed_orders', 'left');
        $this->db->where('co.status', 1);
        
        // Apply filters
        if (!empty($dateFrom) && !empty($dateTo)) {
            $this->db->where('co.completion_date >=', $dateFrom);
            $this->db->where('co.completion_date <=', $dateTo);
        } elseif (!empty($dateFrom)) {
            $this->db->where('co.completion_date', $dateFrom);
        }
        
        if (!empty($customerId)) {
            $this->db->where('cpo.tbl_customer_idtbl_customer', $customerId);
        }
        
        if (!empty($orderId)) {
            $this->db->like('cpo.idtbl_customerinquiry', $orderId);
        }
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('cpo.idtbl_customerinquiry', $search);
            $this->db->or_like('mi.itemname', $search);
            $this->db->or_like('cust.name', $search);
            $this->db->or_like('cpo.remarks', $search);
            $this->db->or_like('usr.username', $search);
            $this->db->group_end();
        }
        
        $this->db->order_by($order_by, $order_dir);
        $this->db->limit($length, $start);
        
        $query = $this->db->get();
        return $query->result();
    }
    
    // Count all completed orders
    public function countAllCompletedOrders($dateFrom = null, $dateTo = null, $customerId = null, $orderId = null)
    {
        $this->db->from('tbl_completed_orders as co');
        $this->db->join('tbl_customerinquiry as cpo', 'cpo.idtbl_customerinquiry = co.tbl_order_idtbl_order');
        $this->db->where('co.status', 1);
        
        // Apply filters
        if (!empty($dateFrom) && !empty($dateTo)) {
            $this->db->where('co.completion_date >=', $dateFrom);
            $this->db->where('co.completion_date <=', $dateTo);
        } elseif (!empty($dateFrom)) {
            $this->db->where('co.completion_date', $dateFrom);
        }
        
        if (!empty($customerId)) {
            $this->db->where('cpo.tbl_customer_idtbl_customer', $customerId);
        }
        
        if (!empty($orderId)) {
            $this->db->like('cpo.idtbl_customerinquiry', $orderId);
        }
        
        return $this->db->count_all_results();
    }
    
    // Count filtered completed orders
    public function countFilteredCompletedOrders($search, $dateFrom = null, $dateTo = null, $customerId = null, $orderId = null)
    {
        $this->db->from('tbl_completed_orders as co');
        $this->db->join('tbl_customerinquiry as cpo', 'cpo.idtbl_customerinquiry = co.tbl_order_idtbl_order');
        $this->db->join('tbl_mainitems as mi', 'mi.idtbl_mainitems = co.tbl_cost_items_idtbl_cost_items');
        $this->db->join('tbl_customer as cust', 'cust.idtbl_customer = cpo.tbl_customer_idtbl_customer');
        $this->db->join('tbl_user as usr', 'usr.idtbl_user = co.completed_by', 'left');
        $this->db->join('(SELECT tbl_completed_order_id, SUM(transfer_qty) as total_transferred 
                          FROM tbl_stock_finishgoods 
                          WHERE status = 1 
                          GROUP BY tbl_completed_order_id) as sf', 
                          'sf.tbl_completed_order_id = co.idtbl_completed_orders', 'left');
        $this->db->where('co.status', 1);
        
        // Apply filters
        if (!empty($dateFrom) && !empty($dateTo)) {
            $this->db->where('co.completion_date >=', $dateFrom);
            $this->db->where('co.completion_date <=', $dateTo);
        } elseif (!empty($dateFrom)) {
            $this->db->where('co.completion_date', $dateFrom);
        }
        
        if (!empty($customerId)) {
            $this->db->where('cpo.tbl_customer_idtbl_customer', $customerId);
        }
        
        if (!empty($orderId)) {
            $this->db->like('cpo.idtbl_customerinquiry', $orderId);
        }
        
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('cpo.idtbl_customerinquiry', $search);
            $this->db->or_like('mi.itemname', $search);
            $this->db->or_like('cust.name', $search);
            $this->db->or_like('cpo.remarks', $search);
            $this->db->or_like('usr.username', $search);
            $this->db->group_end();
        }
        
        return $this->db->count_all_results();
    }
    
    // Get completed order details by ID
    public function getCompletedOrderDetailsById($id)
    {
        $this->db->select('
            co.idtbl_completed_orders,
            co.total_completed_qty,
            co.total_allocated_qty,
            co.total_wastage_qty,
            co.completion_date,
            co.completed_by,
            co.insertdatetime,
            co.tbl_order_idtbl_order,
            co.tbl_cost_items_idtbl_cost_items,
            co.tbl_machine_allocation_idtbl_machine_allocation,
            cpo.idtbl_customerinquiry,
            cpo.podate,
            cpo.total_qty as order_total_qty,
            cpo.remarks,
            cpo.status as order_status,
            mi.itemname as product_name,
            mi.idtbl_mainitems as product_id,
            cust.name as customer_name,
            cust.telephone_no,
            cust.address_line1,
            cust.address_line2,
            cust.city,
            cust.bus_reg_no,
            cust.nic,
            usr.username as completed_by_name,
            COALESCE(sf.total_transferred, 0) as transferred_qty
        ');
        $this->db->from('tbl_completed_orders as co');
        $this->db->join('tbl_customerinquiry as cpo', 'cpo.idtbl_customerinquiry = co.tbl_order_idtbl_order');
        $this->db->join('tbl_mainitems as mi', 'mi.idtbl_mainitems = co.tbl_cost_items_idtbl_cost_items');
        $this->db->join('tbl_customer as cust', 'cust.idtbl_customer = cpo.tbl_customer_idtbl_customer');
        $this->db->join('tbl_user as usr', 'usr.idtbl_user = co.completed_by', 'left');
        $this->db->join('(SELECT tbl_completed_order_id, SUM(transfer_qty) as total_transferred 
                          FROM tbl_stock_finishgoods 
                          WHERE status = 1 
                          GROUP BY tbl_completed_order_id) as sf', 
                          'sf.tbl_completed_order_id = co.idtbl_completed_orders', 'left');
        $this->db->where('co.idtbl_completed_orders', $id);
        $this->db->where('co.status', 1);
        
        return $this->db->get()->row();
    }
    
    // Get production line details for a completed order
    public function getProductionLineDetails($completedOrderId)
    {
        // First get the completed order to get the allocation ID
        $completedOrder = $this->getCompletedOrderDetailsById($completedOrderId);
        
        if (!$completedOrder) {
            return [];
        }
        
        // Get all allocations for the same order and item
        $this->db->select('
            ma.idtbl_machine_allocation,
            ma.allocatedqty,
            ma.completed_status,
            ma.tbl_machine_idtbl_machine,
            ma.tbl_machine_idtbl_machine_out,
            ma.startdatetime,
            ma.enddatetime,
            m.machine,
            mt.type as machine_type,
            m.s_no as machine_sn,
            COALESCE((SELECT SUM(completedqty) FROM tbl_machine_allocation_details WHERE tbl_machine_allocation_idtbl_machine_allocation = ma.idtbl_machine_allocation AND record_type = "completed" AND status = 1), 0) as completedqty,
            COALESCE((SELECT SUM(wastageqty) FROM tbl_machine_allocation_details WHERE tbl_machine_allocation_idtbl_machine_allocation = ma.idtbl_machine_allocation AND record_type = "rejected" AND status = 1), 0) as wastageqty
        ');
        $this->db->from('tbl_machine_allocation as ma');
        $this->db->join('tbl_machine as m', 'm.idtbl_machine = ma.tbl_machine_idtbl_machine');
        $this->db->join('tbl_machine_type as mt', 'mt.idtbl_machine_type = m.tbl_machine_type_idtbl_machine_type');
        $this->db->where('ma.tbl_order_idtbl_order', $completedOrder->tbl_order_idtbl_order);
        $this->db->where('ma.tbl_cost_items_idtbl_cost_items', $completedOrder->tbl_cost_items_idtbl_cost_items);
        $this->db->where('ma.status', 1);
        $this->db->order_by('ma.startdatetime', 'ASC');
        
        return $this->db->get()->result();
    }
    
    // Get all customers for filter dropdown
    public function getAllCustomers()
    {
        $this->db->select('idtbl_customer, name');
        $this->db->from('tbl_customer');
        $this->db->where('status', 1);
        $this->db->order_by('name', 'ASC');
        return $this->db->get()->result();
    }

    // Get all active locations
    public function getAllActiveLocations()
    {
        $this->db->select('idtbl_location, location, code, address');
        $this->db->from('tbl_location');
        $this->db->where('status', 1);
        $this->db->order_by('location', 'ASC');
        return $this->db->get()->result();
    }

    // Get total transferred quantity for a completed order
    public function getTotalTransferredQty($completedOrderId) {
        $this->db->select('SUM(transfer_qty) as total_transferred');
        $this->db->from('tbl_stock_finishgoods');
        $this->db->where('tbl_completed_order_id', $completedOrderId);
        $this->db->where('status', 1);
        $this->db->where('approval_status', 'approved');
        $result = $this->db->get()->row();
        return $result ? floatval($result->total_transferred) : 0;
    }

    // Save stock transfer
    public function saveStockTransfer($data) {
        $data['status'] = 1;
        $data['approval_status'] = 'pending';
        
        return $this->db->insert('tbl_stock_finishgoods', $data);
    }

    // Get stock transfer history for a completed order
    public function getStockTransferHistory($completedOrderId)
    {
        $this->db->select('
            sf.*,
            loc.location as warehouse_name,
            loc.code as warehouse_code,
            usr.username as transferred_by_name
        ');
        $this->db->from('tbl_stock_finishgoods as sf');
        $this->db->join('tbl_location as loc', 'loc.idtbl_location = sf.tbl_location_id');
        $this->db->join('tbl_user as usr', 'usr.idtbl_user = sf.transferred_by');
        $this->db->where('sf.tbl_completed_order_id', $completedOrderId);
        $this->db->where('sf.status', 1);
        $this->db->order_by('sf.transfer_datetime', 'DESC');
        return $this->db->get()->result();
    }
}