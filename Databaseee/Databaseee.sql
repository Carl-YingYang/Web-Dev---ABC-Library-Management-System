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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

/*Data for the table `book_details` */

insert  into `book_details`(`book_id`,`title`,`author`,`publisher`,`isbn`,`category`,`total_copies`,`available_copies`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,'Flood control','Michael V.','discaya',NULL,'action',10,2,NULL,NULL,NULL,NULL,NULL,0),
(2,'avengers','stanlee','stanlee',NULL,'comedy',10,1,NULL,NULL,NULL,NULL,NULL,0);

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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Data for the table `books_borrowed` */

insert  into `books_borrowed`(`loan_id`,`book_id`,`member_id`,`staff_id`,`borrow_date`,`due_date`,`return_date`,`status`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,1234,5678,9999,'2025-09-16',NULL,NULL,'Borrowed',NULL,NULL,NULL,NULL,NULL,0);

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

/*Data for the table `members` */

insert  into `members`(`member_id`,`first_name`,`last_name`,`email`,`phone_number`,`address`,`membership_date`,`STATUS`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,'jerico','guimban','jerico@gmail.com','09770987572','bocaue bulacan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0),
(2,'jerico','guimban','jerico@gmail.com','09770987572','bocaue bulacan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0),
(3,'jerico','guimban','jerico@gmail.com','09770987572','bocaue bulacan',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0),
(4,'wewew','ewaeqewa','wdasdddddddddd@dwads','dwadw123','wadawd',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0),
(5,'angel','kevin','angel@gmail.com','12345','pandi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,0);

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
(10,'carl','micky','senior citizen','carl@gmail.com',NULL,NULL,'micky mouse','2025-09-16',NULL,0),
(11,'angel','kevin','may jowa','kevin@gmail.com',NULL,NULL,'jowanya','2025-09-16',NULL,0),
(692,'sss','ssss','ss','ss',NULL,NULL,NULL,NULL,NULL,0),
(1111,'newjerico','newguimban','managers','jerico@gmail.com',NULL,NULL,'ako','2025-09-16',NULL,0),
(66666666,'updated','updated','fsfs','fsafas',NULL,NULL,'qqqqqqqq','2025-09-16',NULL,0);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
