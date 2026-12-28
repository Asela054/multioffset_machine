<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Colombo');

class MachineServicesCalendar extends CI_Controller
{
    public function index(){
        $this->load->model('Commeninfo');

		$result['menuaccess']=$this->Commeninfo->Getmenuprivilege();
		$this->load->view('machineServicesCalendar', $result);
	}
public function getCalendarData()
{
    $this->load->model('Model_machine_services_calendar');

    $data = $this->Model_machine_services_calendar->get_calendar_services();

    $events = [];

    foreach ($data as $row) {

        $className = ($row->service_complete == 1) ? 'event-completed' : 'event-pending';

        $events[] = [
            'id'    => $row->idtbl_machine_service,
            'title' => $row->machine . ' - ' . $row->job_type,
            'start' => $row->service_date_from,
            'end'   => $row->sevice_date_to,
            'className' => $className,
            'extendedProps' => [
                'hours' => $row->estimated_sevice_hours,
                'status' => $row->service_complete
            ]
        ];
    }

    echo json_encode($events);
}
}