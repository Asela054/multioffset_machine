<?php

class Model_machine_services_calendar extends CI_Model
{
public function get_calendar_services()
{
    $this->db->select('
        s.idtbl_machine_service,
        s.job_type,
        s.service_date_from,
        s.sevice_date_to,
        s.estimated_sevice_hours,
        s.service_complete,
        m.machine
    ');
    $this->db->from('tbl_machine_service s');
    $this->db->join('tbl_machine m', 'm.idtbl_machine = s.tbl_machine_idtbl_machine', 'left');
    $this->db->where('s.status', 1);

    return $this->db->get()->result();
}
}