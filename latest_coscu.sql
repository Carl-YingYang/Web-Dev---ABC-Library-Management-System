/*
SQLyog Community v13.3.0 (64 bit)
MySQL - 10.3.17-MariaDB : Database - abc_library
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`abc_library` /*!40100 DEFAULT CHARACTER SET utf8 */;

USE `abc_library`;

/*Table structure for table `book_details` */

DROP TABLE IF EXISTS `book_details`;

CREATE TABLE `book_details` (
  `book_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `publisher` varchar(100) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `total_copies` int(11) DEFAULT NULL,
  `available_copies` int(11) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `date_updated` date DEFAULT NULL,
  `deleted_by` varchar(50) DEFAULT NULL,
  `is_deleted` int(1) DEFAULT 0,
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

/*Data for the table `book_details` */

insert  into `book_details`(`book_id`,`title`,`author`,`publisher`,`isbn`,`category`,`total_copies`,`available_copies`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,'Flood control','Michael V.','discaya',NULL,'action',10,2,NULL,NULL,NULL,NULL,NULL,1),
(2,'avengers','stanlee','stanlee',NULL,'comedy',10,1,NULL,NULL,NULL,NULL,NULL,1),
(3,'123','123','123',NULL,'123',123,123,NULL,NULL,NULL,NULL,NULL,1),
(4,'123','123','123',NULL,'123',123,123,NULL,NULL,NULL,NULL,NULL,1),
(5,'123','123','123',NULL,'123',123,123,NULL,NULL,NULL,NULL,NULL,1),
(6,'123','123','123',NULL,'123',123,123,NULL,NULL,NULL,NULL,NULL,1),
(7,'avengers','taisen','ako',NULL,'horror',200,50,NULL,NULL,NULL,NULL,NULL,0),
(8,'avengerss','taisenww','ako',NULL,'horror',200,50,'KEVS','2025-09-05',NULL,NULL,NULL,0);

/*Table structure for table `books_borrowed` */

DROP TABLE IF EXISTS `books_borrowed`;

CREATE TABLE `books_borrowed` (
  `loan_id` int(11) NOT NULL AUTO_INCREMENT,
  `book_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `borrow_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Borrowed','Returned','Overdue') DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `date_updated` date DEFAULT NULL,
  `deleted_by` varchar(50) DEFAULT NULL,
  `is_deleted` int(1) DEFAULT 0,
  PRIMARY KEY (`loan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

/*Data for the table `books_borrowed` */

insert  into `books_borrowed`(`loan_id`,`book_id`,`member_id`,`staff_id`,`borrow_date`,`due_date`,`return_date`,`status`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,1234,5678,9999,'2025-09-16',NULL,NULL,'Borrowed',NULL,NULL,NULL,NULL,NULL,1),
(2,2020,735,23232,'2025-09-01',NULL,NULL,'Returned',NULL,NULL,NULL,NULL,NULL,1),
(3,12341234,735,23232,'2025-09-02',NULL,NULL,'Overdue',NULL,NULL,NULL,NULL,NULL,1),
(4,0,0,0,'2025-09-27',NULL,NULL,'Overdue',NULL,NULL,NULL,NULL,NULL,1),
(5,0,0,0,'2025-09-27',NULL,NULL,'Overdue',NULL,NULL,NULL,NULL,NULL,1),
(6,0,0,0,'2025-09-10',NULL,NULL,'Overdue',NULL,NULL,NULL,NULL,NULL,1),
(7,10012,10012,11012,'2025-09-19',NULL,NULL,'Overdue',NULL,NULL,NULL,NULL,NULL,1),
(8,10012,10012,11012,'2025-09-30',NULL,NULL,'Returned',NULL,NULL,NULL,NULL,NULL,1),
(9,12341234,10012,11012,'2025-09-13',NULL,NULL,'Borrowed',NULL,NULL,NULL,NULL,NULL,0),
(10,0,0,0,'2025-09-20',NULL,NULL,'Borrowed',NULL,NULL,NULL,NULL,NULL,1);

/*Table structure for table `employees` */

DROP TABLE IF EXISTS `employees`;

CREATE TABLE `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `empno` varchar(50) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `pword` varchar(255) DEFAULT NULL,
  `uname` varchar(100) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` date DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  `updated_at` date DEFAULT NULL,
  `deleted_by` varchar(100) DEFAULT NULL,
  `deleted_at` date DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

/*Data for the table `employees` */

/*Table structure for table `members` */

DROP TABLE IF EXISTS `members`;

CREATE TABLE `members` (
  `member_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `membership_date` date DEFAULT NULL,
  `STATUS` enum('Active','Inactive') DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `date_updated` date DEFAULT NULL,
  `deleted_by` varchar(50) DEFAULT NULL,
  `is_deleted` int(1) DEFAULT 0,
  PRIMARY KEY (`member_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

/*Data for the table `members` */

insert  into `members`(`member_id`,`first_name`,`last_name`,`email`,`phone_number`,`address`,`membership_date`,`STATUS`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,'jerico','guimban','jerico@gmail.com','09770987572','bocaue bulacan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1),
(2,'jerico','guimban','jerico@gmail.com','09770987572','bocaue bulacan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1),
(3,'jerico','guimban','jerico@gmail.com','09770987572','bocaue bulacan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1),
(4,'wewew','ewaeqewa','wdasdddddddddd@dwads','dwadw123','wadawd',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0),
(5,'angel','kevin','angel@gmail.com','12345','pandi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0),
(6,'Kevin','Delacruz','kevindelacruz754@gmail.com','09913362165','Phase1 Block4 Lot16 St.Nazarene , Pinagkuartelan Pandi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1),
(7,'Kevin','Delacruz','kevindelacruz754@gmail.com','awd','awdc22@',NULL,NULL,NULL,NULL,NULL,NULL,NULL,1),
(8,'Kevin','Delacruz','kevindelacruz754@gmail.com','awd','awdc22@',NULL,NULL,'KEVS','2025-09-02',NULL,NULL,NULL,0);

/*Table structure for table `staff` */

DROP TABLE IF EXISTS `staff`;

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `position` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_by` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT NULL,
  `date_updated` date DEFAULT NULL,
  `deleted_by` varchar(50) DEFAULT NULL,
  `is_deleted` int(1) DEFAULT 0,
  PRIMARY KEY (`staff_id`)
) ENGINE=InnoDB AUTO_INCREMENT=66666668 DEFAULT CHARSET=utf8;

/*Data for the table `staff` */

insert  into `staff`(`staff_id`,`first_name`,`last_name`,`position`,`email`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(10,'carl','micky','senior citizen','carl@gmail.com',NULL,NULL,'micky mouse','2025-09-16','system',1),
(11,'angel','kevin','may jowa','kevin@gmail.com',NULL,NULL,'jowanya','2025-09-16','system',1),
(111,'wewwews','Delacruz','asdc','kevindelacruz754@gmail.com','KEVS','2025-09-12',NULL,NULL,NULL,0),
(123,'wewwews','Delacruz','123123','kevindelacruz754@gmail.com',NULL,NULL,NULL,NULL,'system',1),
(692,'sss','ssss','ss','ss',NULL,NULL,NULL,NULL,'system',1),
(1111,'newjerico','newguimban','managers','jerico@gmail.com',NULL,NULL,'ako','2025-09-16','system',1),
(12333,'wewwews','Delacruz','09090909','kevindelacruz754@gmail.com','KEVS','2025-09-02',NULL,NULL,NULL,0),
(23232,'Kevin','Delacruz','123123','kevindelacruz754@gmail.com',NULL,NULL,NULL,NULL,NULL,0),
(12312344,'wewwews','Delacruz','123123','kevindelacruz754@gmail.com','KEVS','2025-09-04',NULL,NULL,NULL,0),
(66666666,'updated','updated','fsfs','fsafas',NULL,NULL,'qqqqqqqq','2025-09-16','system',1);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
