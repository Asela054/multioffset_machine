# erav_web
 
1. tbl_reeladd Table

CREATE TABLE `tbl_reeladd` (
    `idtbl_reeladd` INT AUTO_INCREMENT PRIMARY KEY,
    `tbl_grn_idtbl_grn` INT NOT NULL,
    `tbl_grndetail_idtbl_grndetail` INT NOT NULL,
    `tbl_row_material_idtbl_row_material` INT NOT NULL,
    `total_qty` DECIMAL(10,2) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

2. tbl_reeladd_details Table

CREATE TABLE `tbl_reeladd_details` (
    `idtbl_reeladd_details` INT AUTO_INCREMENT PRIMARY KEY,
    `tbl_reeladd_idtbl_reeladd` INT NOT NULL,
    `reel_no` VARCHAR(100) NOT NULL,
    `qty` DECIMAL(10,2) NOT NULL,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`tbl_reeladd_idtbl_reeladd`) REFERENCES `tbl_reeladd`(`idtbl_reeladd`)
);

menu updated
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('25', 'reelgrn', '1');

cerate item price table
CREATE TABLE `tbl_item_prices` (
  `idtbl_item_prices` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `tbl_customer_idtbl_customer` int(11) NOT NULL,
  `tbl_items_idtbl_items` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sample_no` varchar(100) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0-inactive, 1-active, 2-deactivated, 3-deleted',
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime DEFAULT NULL,
  `tbl_user_idtbl_user` int(11) NOT NULL,
  PRIMARY KEY (`idtbl_item_prices`),
  CONSTRAINT `fk_item_prices_items` 
    FOREIGN KEY (`tbl_items_idtbl_items`)
    REFERENCES `tbl_mainitems` (`idtbl_mainitems`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


 update the tbl_customerinquiry_detail table

ALTER TABLE `tbl_customerinquiry_detail` 
ADD COLUMN `have_die_cut` TINYINT(1) NULL DEFAULT 0 AFTER `tbl_user_idtbl_user`,
ADD COLUMN `have_print` TINYINT(1) NULL DEFAULT 0 AFTER `have_die_cut`,
ADD COLUMN `dimensions_type` VARCHAR(45) NULL AFTER `have_print`,
ADD COLUMN `length` DECIMAL(10,2) NULL DEFAULT 0 AFTER `dimensions_type`,
ADD COLUMN `width` DECIMAL(10,2) NULL DEFAULT 0 AFTER `length`,
ADD COLUMN `height` DECIMAL(10,2) NULL DEFAULT 0 AFTER `width`,
ADD COLUMN `tbl_cartontype_idtbl_cartontype` INT NULL DEFAULT 0 AFTER `height`;


INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('26', 'Itemprice', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('27', 'approved_inquiries', '1');



//add balance qry
ALTER TABLE `tbl_reeladd_details` ADD COLUMN `balance_qty` DECIMAL(10,2) NOT NULL AFTER `qty`;


//tbl_customer_delivery_address
CREATE TABLE `tbl_customer_delivery_address` (
  `idtbl_customer_delivery_address` int(11) NOT NULL AUTO_INCREMENT,
  `tbl_customer_idtbl_customer` int(11) NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `remark` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime DEFAULT NULL,
  `tbl_user_idtbl_user` int(11) DEFAULT NULL,
  PRIMARY KEY (`idtbl_customer_delivery_address`),
  KEY `fk_customer_delivery_address` (`tbl_customer_idtbl_customer`),
  CONSTRAINT `fk_customer_delivery_address` FOREIGN KEY (`tbl_customer_idtbl_customer`) REFERENCES `tbl_customer` (`idtbl_customer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


ALTER TABLE `tbl_grn` 
ADD COLUMN `ponumber` VARCHAR(50) NULL AFTER `tbl_user_idtbl_user`;

Structured API Response Pattern

CREATE TABLE `tbl_color` (
  `idtbl_color` int(11) NOT NULL AUTO_INCREMENT,
  `colorname` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active, 2=Inactive, 3=Deleted',
  `insertdatetime` datetime NOT NULL,
  `updatedatetime` datetime DEFAULT NULL,
  `tbl_user_idtbl_user` int(11) NOT NULL,
  PRIMARY KEY (`idtbl_color`)
);

INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('28', 'colors', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('29', 'Stocktransfer', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('30', 'CustomerPurchaseOrder', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('31', 'Allstockview', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('32', 'Materialsissue', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('33', 'Materialavailability', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('34', 'Machinealloction', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('35', 'AllocatedMachines', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('36', 'Reelstockview', '1');



ALTER TABLE `tbl_grndetail` ADD `warehouse_location_name` VARCHAR(100) NULL AFTER `tbl_row_material_idtbl_row_material`;
ALTER TABLE `tbl_grndetail` ADD `batch_number` VARCHAR(20) NULL AFTER `warehouse_location_name`;

ALTER TABLE `tbl_stock` ADD COLUMN `warehouse_location_name` VARCHAR(255) NULL AFTER `tbl_row_material_idtbl_row_material`;
ALTER TABLE `tbl_grndetail` ADD COLUMN `balancegrn_qty` VARCHAR(255) NULL AFTER `qty`;

CREATE TABLE `tbl_stock_transfer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transfer_date` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
);


CREATE TABLE `tbl_stock_transfer_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transfer_id` int(11) NOT NULL,
  `from_location` varchar(100) NOT NULL,
  `to_location` varchar(100) NOT NULL,
  `material_id` int(11) NOT NULL,
  `batch_no` varchar(50) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `transfer_id` (`transfer_id`),
  CONSTRAINT `tbl_stock_transfer_details_ibfk_1` FOREIGN KEY (`transfer_id`) REFERENCES `tbl_stock_transfer_header` (`id`)
) ;

CREATE TABLE `tbl_reel_transfers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transfer_id` int(11) NOT NULL,
  `reel_id` int(11) NOT NULL,
  `reel_no` varchar(50) NOT NULL,
  `from_location` varchar(100) NOT NULL,
  `to_location` varchar(100) NOT NULL,
  `material_id` int(11) NOT NULL,
  `quantity` decimal(10,3) NOT NULL,
  `transfer_date` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `reel_id` (`reel_id`),
  KEY `transfer_id` (`transfer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tbl_material_issue_header` (
  `idtbl_material_issue_header` int(11) NOT NULL AUTO_INCREMENT,
  `issue_date` datetime NOT NULL,
  `tbl_customer_porder_idtbl_customer_porder` int(11) NOT NULL,
  `tbl_customer_porder_detail_id` int(11) NOT NULL,
  `remarks` text DEFAULT NULL,
  `tbl_user_idtbl_user` int(11) NOT NULL,
  PRIMARY KEY (`idtbl_material_issue_header`)
);
CREATE TABLE `tbl_material_issue_detail` (
  `idtbl_material_issue_detail` int(11) NOT NULL AUTO_INCREMENT,
  `tbl_material_issue_header_id` int(11) NOT NULL,
  `tbl_row_material_id` int(11) NOT NULL,
  `reel_no` varchar(50) DEFAULT NULL,
  `qty` decimal(10,2) NOT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`idtbl_material_issue_detail`)
);

menu updated 

INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('37', 'ReelIn', '1'); 
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('38', 'MaterialIssueReport', '1'); 
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('39', 'StockReport', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('40', 'SpareParts', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('41', 'MachineRepairRequests', '1');

INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('42', 'MachineService', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('43', 'allocate', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('44', 'issue', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('45', 'receive', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('46', 'MachineServicesCalendar', '1');
INSERT INTO tbl_menu_list (idtbl_menu_list, menu, status) VALUES ('47', 'MachineIn', '1');






