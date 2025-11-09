-- phpMyAdmin SQL Dump
-- version 3.4.5
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 21, 2017 at 04:37 PM
-- Server version: 5.5.16
-- PHP Version: 5.3.8

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `atlantisradio`
--
CREATE DATABASE `atlantisradio` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `atlantisradio`;

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE IF NOT EXISTS `administrator` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` text NOT NULL,
  `lastname` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`id`, `firstname`, `lastname`) VALUES
(1, 'Danald', 'Danquah'),
(2, 'Kwadjo', 'Danquah');

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE IF NOT EXISTS `adminlogin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `adminid` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `username`, `password`, `adminid`) VALUES
(1, 'danald', 'aldave2010', 1),
(2, 'kwadjodanq', 'moonlight', 2);

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE IF NOT EXISTS `comment` (
  `c_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(150) NOT NULL,
  `comment` varchar(5000) NOT NULL,
  `likes` int(200) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`c_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=70 ;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`c_id`, `user_id`, `comment`, `likes`, `date`) VALUES
(31, 2, 'Yes yes!', 0, '0000-00-00 00:00:00'),
(32, 2, 'Comments are now posting..', 0, '0000-00-00 00:00:00'),
(33, 2, 'Wow! I cannot believe this..', 0, '0000-00-00 00:00:00'),
(34, 1, 'Try test!', 0, '0000-00-00 00:00:00'),
(35, 1, 'Try again!', 0, '0000-00-00 00:00:00'),
(36, 1, 'gtrtrhy', 0, '0000-00-00 00:00:00'),
(37, 1, 'Try this!', 0, '0000-00-00 00:00:00'),
(38, 1, 'Again!', 0, '0000-00-00 00:00:00'),
(39, 1, 'One more time!', 0, '0000-00-00 00:00:00'),
(40, 1, 'Another one!', 0, '0000-00-00 00:00:00'),
(41, 2, 'Can I also try!', 0, '0000-00-00 00:00:00'),
(42, 2, 'I''m loving this!', 0, '0000-00-00 00:00:00'),
(43, 1, 'Yes!', 0, '0000-00-00 00:00:00'),
(44, 2, 'Great!', 0, '0000-00-00 00:00:00'),
(45, 2, 'Awesome!', 0, '0000-00-00 00:00:00'),
(46, 2, 'Try again!', 0, '0000-00-00 00:00:00'),
(47, 1, 'It''s now working.', 0, '0000-00-00 00:00:00'),
(53, 7, 'Guys...Let me also join in the fun!', 0, '2013-01-03 19:05:00'),
(54, 6, 'Show me what you can do!', 0, '2006-05-23 23:55:00'),
(66, 1, 'comment1', 1, '2017-04-26 23:18:41'),
(67, 1, 'vuvyunj', 1, '2017-04-27 00:15:04'),
(68, 1, 'Danald, from the tablet size.', 0, '2017-05-20 20:27:59'),
(69, 1, 'wiofewfhuijio', 0, '2017-05-24 01:53:35');

-- --------------------------------------------------------

--
-- Table structure for table `formal_info`
--

CREATE TABLE IF NOT EXISTS `formal_info` (
  `formal_info_id` int(11) NOT NULL AUTO_INCREMENT,
  `users_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `other_names` varchar(150) NOT NULL,
  `company` varchar(50) NOT NULL,
  `website` varchar(50) NOT NULL,
  `country` varchar(150) NOT NULL,
  `phone` int(25) NOT NULL,
  PRIMARY KEY (`formal_info_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=15 ;

--
-- Dumping data for table `formal_info`
--

INSERT INTO `formal_info` (`formal_info_id`, `users_id`, `first_name`, `other_names`, `company`, `website`, `country`, `phone`) VALUES
(1, 2, 'David', 'Sarfroh Danquah', 'Danald Consult Media(DC)', 'www.dcmedia.gov', 'Ghana', 0),
(2, 6, 'Kwame', '', '', 'www.asarek.com', '', 0),
(3, 11, 'S Riley', '', '', '', '', 0),
(4, 14, 'Kwasi', 'Danso', 'Kwasi Danso Company Ltd.', 'www.kdanso.com.gh', '', 0),
(5, 15, '', '', '', '', '', 0),
(6, 13, '', '', '', '', '', 0),
(7, 1, 'David', 'Danquah', 'Danald Consult Media(DC)', 'www.dcmedia.org', '', 2147483647),
(8, 16, 'John', 'Davidson', '', '', '', 0),
(9, 17, 'Nancy', 'Griffith', '', '', '', 0),
(10, 18, 'Grace', 'Donovan', 'GraceCompany', 'www.gracecompany.com', 'usa', 2147483647),
(11, 19, 'Bismark', 'Akwetey', 'nonfda', 'dfonwf', 'ogrg', 2147483647),
(12, 20, 'Gerald', 'Butler', '', '', '', 576835186),
(13, 21, 'Dominic', 'Otoo', '', '', '', 0),
(14, 22, 'yuguguy', 'jytvyyt', '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `joincandpp`
--

CREATE TABLE IF NOT EXISTS `joincandpp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `comment_id` int(150) NOT NULL,
  `profilePic_id` int(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `joincandr`
--

CREATE TABLE IF NOT EXISTS `joincandr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `comment_id` int(150) NOT NULL,
  `reply_id` int(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=46 ;

--
-- Dumping data for table `joincandr`
--

INSERT INTO `joincandr` (`id`, `comment_id`, `reply_id`) VALUES
(31, 46, 32),
(32, 47, 33),
(33, 46, 34),
(34, 47, 35),
(35, 46, 36),
(36, 46, 37),
(37, 47, 38),
(38, 33, 39),
(39, 53, 40),
(40, 53, 41),
(41, 54, 42),
(42, 54, 43),
(43, 46, 44),
(44, 54, 45),
(45, 54, 46);

-- --------------------------------------------------------

--
-- Table structure for table `profile_pics`
--

CREATE TABLE IF NOT EXISTS `profile_pics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `users_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `type` varchar(100) NOT NULL,
  `size` int(11) NOT NULL,
  `visible` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=39 ;

--
-- Dumping data for table `profile_pics`
--

INSERT INTO `profile_pics` (`id`, `users_id`, `file_name`, `type`, `size`, `visible`) VALUES
(1, 1, '9.jpg', 'image/jpeg', 397135, 1),
(19, 2, '16.jpg', 'image/jpeg', 307899, 1),
(21, 7, '10.jpg', 'image/jpeg', 271574, 1),
(22, 6, '15.jpg', 'image/jpeg', 301230, 0),
(23, 11, '2.jpg', 'image/jpeg', 394745, 0),
(36, 14, '3.jpg', 'image/jpeg', 293573, 1),
(37, 15, '8.jpg', 'image/jpeg', 316113, 1),
(38, 13, '7.jpg', 'image/jpeg', 299475, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reply`
--

CREATE TABLE IF NOT EXISTS `reply` (
  `reply_id` int(11) NOT NULL AUTO_INCREMENT,
  `id4comment_tb` int(150) NOT NULL,
  `reply` varchar(255) NOT NULL,
  `guest_id` int(150) NOT NULL,
  PRIMARY KEY (`reply_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=47 ;

--
-- Dumping data for table `reply`
--

INSERT INTO `reply` (`reply_id`, `id4comment_tb`, `reply`, `guest_id`) VALUES
(32, 46, 'This is from danald', 1),
(33, 47, 'This one''s from myself...danald', 1),
(34, 46, 'This one''s also from myself...aldave', 2),
(35, 47, 'Take this from aldave', 2),
(36, 46, 'Take this from myself...aldave!', 2),
(37, 46, 'Congrats aldave...from danald!', 1),
(38, 47, 'From danald himself!', 1),
(39, 33, 'I know..It''s just great!', 1),
(40, 53, 'Guys....Tell me what you thnk! PJ', 7),
(41, 53, 'You''re doing alright! aldave', 2),
(42, 54, 'Congratulations...', 6),
(43, 54, 'Congrats again..', 6),
(44, 46, 'What''s happening??', 14),
(45, 54, 'Congratulations, Kwame Asare.', 14),
(46, 54, 'Hi, how are u doing?', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` text NOT NULL,
  `password` varchar(200) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=23 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`) VALUES
(1, 'danald', 'moonlight', 'info@dcmedia.gov'),
(2, 'aldave', 'aldave2010', 'aldave@yahoo.com'),
(6, 'Kwame Asare', 'asarekwame', 'asarek@ymail.com'),
(7, 'John Peters', 'johnpeters', 'pj@gmail.com'),
(11, 'Sharon Riley', 'sharonriley', 'sriley@yahoo.com'),
(12, 'K K Fosu', 'catandmouse', 'fosukk@ymail.com'),
(13, 'kwameshowbiz', 'kshowbiz', 'kwameshowbiz@yahoo.com'),
(14, 'kdanso', 'danso', 'kdanso@yahoo.com'),
(15, 'Kelly', 'kell', 'kelly@yahoo.com'),
(16, 'jondav', 'jondav', 'jondav@gmail.com'),
(17, 'nancybabe', 'nancybabe', 'nancy@gmail.com'),
(18, 'gracey', 'gracey', 'grace@gmail.com'),
(19, 'bisakwet', 'bisakwet', 'bisakwet@gmail.com'),
(20, 'geraldbutt', 'geraldbutler', 'gerald@gmail.com'),
(21, 'bigdominic', 'bigdom', 'bigdom@yahoo.com'),
(22, 'yuvugy', 'jgyug', 'ugu@gjj.ugu');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
