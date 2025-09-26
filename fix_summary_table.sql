-- Drop the existing data since we need to restructure the table
DROP TABLE IF EXISTS tb_summary_inspection_leather;

-- Recreate the table with proper auto-increment and unique constraint
CREATE TABLE tb_summary_inspection_leather (
  `id_ins` int(255) NOT NULL AUTO_INCREMENT UNIQUE,
  `model` varchar(255) NOT NULL,
  `incoming_date` date NOT NULL,
  `inspection_date` date NOT NULL,
  `supplier_name` varchar(255) NOT NULL,
  `material_name` varchar(255) NOT NULL,
  `color` varchar(255) NOT NULL,
  `qty_incoming` float NOT NULL,
  `qty_inspection` float NOT NULL,
  `percentage_release` float NOT NULL,
  `scratch` float NOT NULL,
  `loose` float NOT NULL,
  `texture` float NOT NULL,
  `thickness` float NOT NULL,
  `veins` float NOT NULL,
  `color_inconsistent` float NOT NULL,
  `total_qty_reject` float NOT NULL,
  `percentage_reject` float NOT NULL,
  PRIMARY KEY (`id_ins`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;