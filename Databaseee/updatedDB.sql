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

/*Table structure for table `account` */

DROP TABLE IF EXISTS `account`;

CREATE TABLE `account` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

/*Data for the table `account` */

insert  into `account`(`id`,`name`,`balance`) values 
(1,'Jerico',21895.00);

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8;

/*Data for the table `book_details` */

insert  into `book_details`(`book_id`,`title`,`author`,`publisher`,`isbn`,`category`,`total_copies`,`available_copies`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(7,'avengers','taisen','ako',NULL,'horror',200,10,NULL,NULL,NULL,NULL,NULL,0),
(8,'avengerss','taisenww','ako',NULL,'horror',200,50,'KEVS','2025-09-05',NULL,NULL,NULL,0),
(9,'superbook','Warren Marcus','superbook',NULL,'bible',1000,1000,'eko','2025-10-11',NULL,NULL,NULL,0),
(10,'one piece','akira toriyama','Shueisha',NULL,'adventure',100000,100000,'eko','2025-10-17',NULL,NULL,NULL,0),
(11,'zzzz','zzzz','zzz',NULL,'zzz',100,100,'eko','2025-10-17',NULL,NULL,NULL,0);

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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8;

/*Data for the table `books_borrowed` */

insert  into `books_borrowed`(`loan_id`,`book_id`,`member_id`,`staff_id`,`borrow_date`,`due_date`,`return_date`,`status`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(1,1,1,1,'2025-10-16',NULL,NULL,'Returned',NULL,NULL,NULL,NULL,NULL,0),
(13,2,2,2,'2025-10-01',NULL,NULL,'Overdue',NULL,NULL,NULL,NULL,NULL,0),
(14,3,3,3,'2025-10-17',NULL,NULL,'Returned',NULL,NULL,NULL,NULL,NULL,0),
(15,4,4,4,'2025-10-17',NULL,NULL,'Returned',NULL,NULL,NULL,NULL,NULL,0);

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
) ENGINE=InnoDB AUTO_INCREMENT=2030 DEFAULT CHARSET=utf8;

/*Data for the table `members` */

insert  into `members`(`member_id`,`first_name`,`last_name`,`email`,`phone_number`,`address`,`membership_date`,`STATUS`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(2027,'jerico','guimban','jereico@gmail.com','09770987572','bulacan',NULL,NULL,'eko','2025-10-16',NULL,NULL,NULL,0),
(2028,'Kevin','Dela Cruz','kevs@gmail.com','09122453167','Manggahan',NULL,NULL,'eko','2025-10-16',NULL,NULL,NULL,0),
(2029,'mike','mike','mike@gmail.com','09888666562','sta clara',NULL,NULL,'eko','2025-10-17',NULL,NULL,NULL,1);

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
) ENGINE=InnoDB AUTO_INCREMENT=66666672 DEFAULT CHARSET=utf8;

/*Data for the table `staff` */

insert  into `staff`(`staff_id`,`first_name`,`last_name`,`position`,`email`,`created_by`,`date_created`,`updated_by`,`date_updated`,`deleted_by`,`is_deleted`) values 
(0,'Jerico','Guimban','junior dev','guimban@gmail.com','eko','2025-10-16','eko','2025-10-17',NULL,0),
(66666669,'kevin','dela cruz','developer','kevin@gmail.com','eko','2025-10-16',NULL,NULL,NULL,0),
(66666670,'raizen','Li','senior dev','lirazen@gmail.com','eko','2025-10-17',NULL,NULL,'system',1),
(66666671,'carl','Mickt','frontend','nieva@gmail.com','eko','2025-10-17',NULL,NULL,NULL,0);

/*Table structure for table `transactions` */

DROP TABLE IF EXISTS `transactions`;

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_id` int(11) NOT NULL,
  `type` enum('deposit','withdraw') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

/*Data for the table `transactions` */

insert  into `transactions`(`id`,`account_id`,`type`,`amount`,`date`) values 
(1,1,'deposit',100.00,'2025-09-25 12:35:50'),
(2,1,'withdraw',100.00,'2025-09-25 12:41:46'),
(3,1,'withdraw',5000.00,'2025-09-25 12:43:41'),
(4,1,'withdraw',5000.00,'2025-09-25 12:44:11'),
(5,1,'deposit',20000.00,'2025-09-25 12:44:54');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `users_id` varchar(50) DEFAULT NULL,
  `posts` varchar(50) DEFAULT NULL,
  `stats` varchar(50) DEFAULT NULL,
  `pword` varchar(50) DEFAULT NULL,
  `date_created` date DEFAULT NULL,
  `is_deleted` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8;

/*Data for the table `users` */

insert  into `users`(`id`,`users_id`,`posts`,`stats`,`pword`,`date_created`,`is_deleted`) values 
(1,'',NULL,NULL,NULL,NULL,1),
(2,'2023',NULL,NULL,'396c5c915f8df517a80f29045756cd95de8c6b260aa8ea2124',NULL,1),
(3,'101',NULL,NULL,'eko',NULL,1),
(4,'ggg',NULL,NULL,'396c5c915f8df517a80f29045756cd95de8c6b260aa8ea2124',NULL,1),
(5,'123',NULL,NULL,'396c5c915f8df517a80f29045756cd95de8c6b260aa8ea2124',NULL,1),
(6,'admin',NULL,NULL,'admin',NULL,1),
(7,'admin1',NULL,NULL,'admin101',NULL,0),
(8,'admin2',NULL,NULL,'admin102',NULL,0);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
