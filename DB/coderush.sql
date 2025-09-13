-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2024 at 08:02 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `coderush`
--

-- --------------------------------------------------------

--
-- Table structure for table `category_student`
--

CREATE TABLE `category_student` (
  `id` int(11) NOT NULL,
  `sid` varchar(50) NOT NULL,
  `cname` varchar(30) NOT NULL,
  `cid` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category_student`
--

INSERT INTO `category_student` (`id`, `sid`, `cname`, `cid`) VALUES
(100, 'subhashis.adhikari@teamfuture.in', 'Basic Programming in C', '3'),
(101, 'subhashis.adhikari@teamfuture.in', 'Data Structure', '4'),
(102, 'subhashis.adhikari@teamfuture.in', 'OOPs with CPP', '5'),
(103, 'saikat.banerjee@teamfuture.in', 'Basic Programming in C', '3'),
(104, 'saikat.banerjee@teamfuture.in', 'Data Structure', '4'),
(105, 'kushal.kumar.roy@teamfuture.in', 'Python', '1'),
(106, 'kushal.kumar.roy@teamfuture.in', 'Basic Programming in C', '3'),
(107, 'shreyasi.bhattacharya@teamfuture.in', 'Basic Programming in C', '3'),
(108, 'shreyasi.bhattacharya@teamfuture.in', 'Data Structure', '4'),
(109, 'shreyasi.bhattacharya@teamfuture.in', 'OOPs with CPP', '5'),
(116, 'koushik.de@teamfuture.in', 'Python', '1'),
(117, 'koushik.de@teamfuture.in', 'Data Structure', '4'),
(118, 'jaita.chakraborty@teamfuture.in', 'Python', '1'),
(119, 'jaita.chakraborty@teamfuture.in', 'Java', '2'),
(120, 'jaita.chakraborty@teamfuture.in', 'Basic Programming in C', '3'),
(121, 'jaita.chakraborty@teamfuture.in', 'Data Structure', '4'),
(122, 'jaita.chakraborty@teamfuture.in', 'OOPs with CPP', '5'),
(123, 'kankan.jana@teamfuture.in', 'Basic Programming in C', '3'),
(124, 'kankan.jana@teamfuture.in', 'OOPs with CPP', '5'),
(125, 'emeli.mukherjee@teamfuture.in', 'Basic Programming in C', '3'),
(126, 'emeli.mukherjee@teamfuture.in', 'Data Structure', '4'),
(146, 'rudranaskar66@gmail.com', 'Java', '2'),
(147, 'rudranaskar66@gmail.com', 'Basic Programming in C', '3'),
(148, 'sayanmondal5124@gmail.com', 'Basic Programming in C', '3'),
(149, 'sohamd824@gmail.com', 'Basic Programming in C', '3'),
(150, 'aridar1266@gmail.com', 'Basic Programming in C', '3'),
(151, 'roni248b@gmail.com', 'Basic Programming in C', '3'),
(152, 'mainakkahali7@gmail.com', 'Basic Programming in C', '3'),
(153, 'sandipdutta41862@gmail.com', 'Basic Programming in C', '3'),
(154, 'sahaguria107@gmail.com', 'Basic Programming in C', '3'),
(155, 'khaanarman06@gmail.com', 'Basic Programming in C', '3'),
(156, 'dipanitadas41@gmail.com', 'Basic Programming in C', '3'),
(157, 'tinnimandal666@gmail.com', 'Basic Programming in C', '3'),
(158, 'rupamita04@gmail.com', 'Basic Programming in C', '3'),
(159, 'duttasounak2004@gmail.com', 'Basic Programming in C', '3'),
(160, 'debarthasarkar214@gmail.com', 'Basic Programming in C', '3'),
(161, 'rpramanick457@gmail.com', 'Basic Programming in C', '3'),
(162, 'maitysupriti75@gmail.com', 'Basic Programming in C', '3'),
(163, 'sen093989@gmail.com', 'Basic Programming in C', '3'),
(164, 'soumyakbhattacharya@gmail.com', 'Basic Programming in C', '3'),
(165, 'arghadipnandi319@gmail.com', 'Basic Programming in C', '3'),
(166, 'susmita.halder.fiem.bca22@teamfuture.in', 'Python', '1'),
(167, 'susmita.halder.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(168, 'eshita.dutta.fiem.bca22@teamfuture.in', 'Python', '1'),
(169, 'eshita.dutta.fiem.bca22@teamfuture.in', 'Java', '2'),
(170, 'eshita.dutta.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(171, 'madhushree.banerjee.fiem.bca22@teamfuture.in', 'Python', '1'),
(172, 'madhushree.banerjee.fiem.bca22@teamfuture.in', 'Java', '2'),
(173, 'madhushree.banerjee.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(174, 'ritusree.paul.fiem.bca22@teamfuture.in', 'Python', '1'),
(175, 'ritusree.paul.fiem.bca22@teamfuture.in', 'Java', '2'),
(176, 'ritusree.paul.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(177, 'jaydipchatterjee02@gmail.com', 'Basic Programming in C', '3'),
(178, 'sk.aman.fiem.bca22@teamfuture.in', 'Python', '1'),
(179, 'sk.aman.fiem.bca22@teamfuture.in', 'Java', '2'),
(180, 'sk.aman.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(181, 'disha.rani.baidya.fiem.bca.22@teamfuture.in', 'Python', '1'),
(182, 'disha.rani.baidya.fiem.bca.22@teamfuture.in', 'Java', '2'),
(183, 'disha.rani.baidya.fiem.bca.22@teamfuture.in', 'Basic Programming in C', '3'),
(184, 'disha.rani.baidya.fiem.bca.22@teamfuture.in', 'Data Structure', '4'),
(185, 'saptarsi.das.fiem.bca22@teamfuture.in', 'Python', '1'),
(186, 'saptarsi.das.fiem.bca22@teamfuture.in', 'Java', '2'),
(187, 'saptarsi.das.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(188, 'priyasamondal2003@gmail.com', 'Python', '1'),
(189, 'priyasamondal2003@gmail.com', 'Java', '2'),
(190, 'priyasamondal2003@gmail.com', 'Basic Programming in C', '3'),
(191, 'neha.srivastav.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(192, 'neha.srivastav.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(193, 'niteesh.kumar.fiem.bca22@teamfuture.in', 'Python', '1'),
(194, 'niteesh.kumar.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(195, 'sagnik.mondal.fiem.bca22@teamfuture.in', 'Python', '1'),
(196, 'sagnik.mondal.fiem.bca22@teamfuture.in', 'Java', '2'),
(197, 'sagnik.mondal.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(198, 'sayak.paul.fiem.bca22@teamfuture.in', 'Python', '1'),
(199, 'sayak.paul.fiem.bca22@teamfuture.in', 'Java', '2'),
(200, 'sayak.paul.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(201, 'sayak.paul.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(202, 'sayak.paul.fiem.bca22@teamfuture.in', 'OOPs with CPP', '5'),
(203, 'anubhab.bhowmick.fiem.bca22@teamfuture.in', 'Python', '1'),
(204, 'anubhab.bhowmick.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(205, 'avijit.safui.fiem.bca22@teamfuture.in', 'Python', '1'),
(206, 'avijit.safui.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(207, 'avijit.safui.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(208, 'avijit.safui.fiem.bca22@teamfuture.in', 'OOPs with CPP', '5'),
(209, 'kaustavde83@gmail.com', 'Basic Programming in C', '3'),
(210, 'dipanb161@gmail.com', 'Python', '1'),
(211, 'dipanb161@gmail.com', 'Java', '2'),
(212, 'dipanb161@gmail.com', 'Basic Programming in C', '3'),
(213, 'Anid2547@gmail.com', 'Python', '1'),
(214, 'Anid2547@gmail.com', 'Java', '2'),
(215, 'Anid2547@gmail.com', 'Basic Programming in C', '3'),
(216, 'susmita.mondal.fiem.bca22@teamfuture.in', 'Python', '1'),
(217, 'susmita.mondal.fiem.bca22@teamfuture.in', 'Java', '2'),
(218, 'susmita.mondal.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(219, 'sahidur.rahman.mondal.fiem.bca22@teamfuture.in', 'Python', '1'),
(220, 'sahidur.rahman.mondal.fiem.bca22@teamfuture.in', 'Java', '2'),
(221, 'sahidur.rahman.mondal.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(222, 'soham.ckakraborty.fiem.bca22@teamfuture.in', 'Python', '1'),
(223, 'soham.ckakraborty.fiem.bca22@teamfuture.in', 'Java', '2'),
(224, 'soham.ckakraborty.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(225, 'sampriti.chakraborty.fiem.bca22@teamfuture.in', 'Python', '1'),
(226, 'sampriti.chakraborty.fiem.bca22@teamfuture.in', 'Java', '2'),
(227, 'sampriti.chakraborty.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(228, 'debanjan.panda.fiem.bca22@teamfuture.in', 'Python', '1'),
(229, 'debanjan.panda.fiem.bca22@teamfuture.in', 'Java', '2'),
(230, 'debanjan.panda.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(231, 'prodyot.nandi.fiem.bca22@teamfuture.in', 'Python', '1'),
(232, 'prodyot.nandi.fiem.bca22@teamfuture.in', 'Java', '2'),
(233, 'prodyot.nandi.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(234, 'prodyot.nandi.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(235, 'prodyot.nandi.fiem.bca22@teamfuture.in', 'OOPs with CPP', '5'),
(236, 'mandira.hazra.fiem.bca22@teamfuture.in', 'Java', '2'),
(237, 'mandira.hazra.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(238, 'deysanchay6@gmail.com', 'Basic Programming in C', '3'),
(239, 'ishabrato.joardar.fiem.bca22@teamfuture.in', 'Python', '1'),
(240, 'akashpurkait2003@gmail.com', 'Python', '1'),
(241, 'akashpurkait2003@gmail.com', 'Java', '2'),
(242, 'akashpurkait2003@gmail.com', 'Basic Programming in C', '3'),
(243, 'stuhin20310@gmail.com', 'Basic Programming in C', '3'),
(244, 'debaratimondal04@gmail.com', 'Python', '1'),
(245, 'debaratimondal04@gmail.com', 'Java', '2'),
(246, 'debaratimondal04@gmail.com', 'Basic Programming in C', '3'),
(247, 'debaratimondal04@gmail.com', 'Data Structure', '4'),
(248, 'neha.srivastav.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(249, 'neha.srivastav.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(250, 'ishita.dutta.fiem.bca22@teamfuture.in', 'Java', '2'),
(251, 'ishita.dutta.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(252, 'nirmallyachakraborty62@gmail.com', 'Python', '1'),
(253, 'nirmallyachakraborty62@gmail.com', 'Java', '2'),
(254, 'nirmallyachakraborty62@gmail.com', 'Basic Programming in C', '3'),
(255, 'nirmallyachakraborty62@gmail.com', 'Python', '1'),
(256, 'nirmallyachakraborty62@gmail.com', 'Java', '2'),
(257, 'nirmallyachakraborty62@gmail.com', 'Basic Programming in C', '3'),
(258, 'namrata.roy.fiem.bca22@teamfuture.in', 'Java', '2'),
(259, 'namrata.roy.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(260, 'shrinjon.kabasi.fiem.mca23@teamfuture.in', 'Python', '1'),
(261, 'shrinjon.kabasi.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(262, 'shrinjon.kabasi.fiem.mca23@teamfuture.in', 'OOPs with CPP', '5'),
(263, 'arunava.mondal.fiem.mca23@teamfuture.in', 'Python', '1'),
(264, 'sneha.hari.fiem.mca23@teamfuture.in', 'Python', '1'),
(265, 'deblina.debnath.fiem.mca23@teamfuture.in', 'Python', '1'),
(266, 'tripti.bhowmick.fiem.bca22@teamfuture.in', 'Python', '1'),
(267, 'shubam.roy.fiem.bca22@teamfuture.in', 'Python', '1'),
(268, 'saheb.paik.fiem.mca23@teamfuture.in', 'Java', '2'),
(269, 'suchismita.chakraborty.fiem.mca23@teamfuture.in', 'Python', '1'),
(270, 'suchismita.chakraborty.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(271, 'pradipta.chakraborty.fiem.mca23@teamfuture.in', 'Python', '1'),
(272, 'suprokash.ghosh.fiem.mca23@teamfuture.in', 'Python', '1'),
(273, 'suprokash.ghosh.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(274, 'satyabrata.samanta.fiem.mca23@teamfuture.in', 'Python', '1'),
(275, 'satyabrata.samanta.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(276, 'sayantika.dutta.fiem.mca23@teamfuture.in', 'Python', '1'),
(277, 'sayantika.dutta.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(278, 'lakshman.pal.fiem.mca23@teamfuture.in', 'Python', '1'),
(279, 'lakshman.pal.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(280, 'priyanka.karmakar.fiem.mca23@teamfuture.in', 'Python', '1'),
(281, 'rohan.mondal.fiem.mca23@teamfuture.in', 'Python', '1'),
(282, 'rohan.mondal.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(283, 'kankana.bose.fiem.mca23@teamfuture.in', 'Python', '1'),
(284, 'abhishek.sagar.fiem.mca23@teamfuture.in', 'Python', '1'),
(285, 'abhishek.sagar.fiem.mca23@teamfuture.in', 'Java', '2'),
(286, 'abhishek.sagar.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(287, 'subhankar.das.fiem.mca23@teamfuture.in', 'Python', '1'),
(288, 'subhankar.das.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(289, 'picky123456789ghosh@gmail.com', 'Python', '1'),
(290, 'picky123456789ghosh@gmail.com', 'Java', '2'),
(291, 'picky123456789ghosh@gmail.com', 'Data Structure', '4'),
(292, 'rupanjana.koner.fiem.mca23@teamfuture.in', 'Python', '1'),
(293, 'rupanjana.koner.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(294, 'jeet.gayen.fiem.mca23@teamfuture.in', 'Python', '1'),
(295, 'jeet.gayen.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(296, 'subha.dey.fiem.mca23@teamfuture.in', 'Python', '1'),
(297, 'subha.dey.fiem.mca23@teamfuture.in', 'Java', '2'),
(298, 'subha.dey.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(299, 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'Python', '1'),
(300, 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'Java', '2'),
(301, 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(302, 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(303, 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'OOPs with CPP', '5'),
(304, 'sayan.de.fiem.mca23@teamfuture.in', 'Java', '2'),
(305, 'sayan.de.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(306, 'sayan.de.fiem.mca23@teamfuture.in', 'OOPs with CPP', '5'),
(307, 'neha.mistry.fiem.mca23@teamfuture.in', 'Python', '1'),
(308, 'neha.mistry.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(309, 'subha.dey.fiem.mca23@teamfuture.in', 'Python', '1'),
(310, 'subha.dey.fiem.mca23@teamfuture.in', 'Java', '2'),
(311, 'subha.dey.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(312, 'avik.saha.fiem.bca22@teamfuture.in', 'Python', '1'),
(313, 'avik.saha.fiem.bca22@teamfuture.in', 'Java', '2'),
(314, 'avik.saha.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(315, 'avik.saha.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(316, 'debashreta.bose.fiem.bca22@teamfutre.in', 'Python', '1'),
(317, 'debashreta.bose.fiem.bca22@teamfutre.in', 'Java', '2'),
(318, 'debashreta.bose.fiem.bca22@teamfutre.in', 'Basic Programming in C', '3'),
(319, 'debashreta.bose.fiem.bca22@teamfutre.in', 'Data Structure', '4'),
(320, 'shounak.das.fiem.bca22@teamfuture.in', 'Python', '1'),
(321, 'shounak.das.fiem.bca22@teamfuture.in', 'Java', '2'),
(322, 'shounak.das.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(323, 'shounak.das.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(324, 'swagata.chakraborty.fiem.bca22@teamfuture.in', 'Python', '1'),
(325, 'swagata.chakraborty.fiem.bca22@teamfuture.in', 'Java', '2'),
(326, 'swagata.chakraborty.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(327, 'swagata.chakraborty.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(328, 'tania.saha.fiem.mca23@teamfuture.in', 'Python', '1'),
(329, 'tania.saha.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(330, 'debraj.dey.fiem.bca22@teamfuture.in', 'Python', '1'),
(331, 'debraj.dey.fiem.bca22@teamfuture.in', 'Java', '2'),
(332, 'debraj.dey.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(333, 'debraj.dey.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(334, 'utsav.karmakar.fiem.mca23@teamfuture.in', 'Python', '1'),
(335, 'utsav.karmakar.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(336, 'pitam.das.fiem.mca23@teamfuture.in', 'Python', '1'),
(337, 'bedatree.karmakar.fiem.mca23@teamfuture.in', 'Python', '1'),
(338, 'bedatree.karmakar.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(339, 'shubham.nath.fiem.mca23@teamfuture.in', 'Python', '1'),
(340, 'shubham.nath.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(341, 'debashreta.bose.fiem.bca22@teamfuture.in', 'Python', '1'),
(342, 'debashreta.bose.fiem.bca22@teamfuture.in', 'Java', '2'),
(343, 'debashreta.bose.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(344, 'debashreta.bose.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(345, 'bapi.saren.fiem.bca22@teamfeture.in', 'Python', '1'),
(346, 'bapi.saren.fiem.bca22@teamfeture.in', 'Java', '2'),
(347, 'bapi.saren.fiem.bca22@teamfeture.in', 'Basic Programming in C', '3'),
(348, 'bapi.saren.fiem.bca22@teamfeture.in', 'Data Structure', '4'),
(349, 'saheli.gayen.fiem.mca23@teamfuture.in', 'Python', '1'),
(350, 'saheli.gayen.fiem.mca23@teamfuture.in', 'Java', '2'),
(351, 'saheli.gayen.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(352, 'saheli.gayen.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(353, 'sohom.banerjee.fiem.mca23@teamfuture.in', 'Python', '1'),
(354, 'sohom.banerjee.fiem.mca23@teamfuture.in', 'Java', '2'),
(355, 'sohom.banerjee.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(356, 'bapi.saren.fiem.bca22@teamfuture.in', 'Python', '1'),
(357, 'bapi.saren.fiem.bca22@teamfuture.in', 'Java', '2'),
(358, 'bapi.saren.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(359, 'bapi.saren.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(360, 'priyansu.roy.chowdhury.fiem.mca23@teamfuture.in', 'Python', '1'),
(361, 'priyansu.roy.chowdhury.fiem.mca23@teamfuture.in', 'Java', '2'),
(362, 'priyansu.roy.chowdhury.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(363, 'deyrajdeep201@gmail.com', 'Basic Programming in C', '3'),
(364, 'md.akram.fiem.mca23@teamfuture.in', 'Python', '1'),
(365, 'md.akram.fiem.mca23@teamfuture.in', 'Java', '2'),
(366, 'md.akram.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(367, 'md.akram.fiem.mca23@teamfuture.in', 'Data Structure', '4'),
(368, 'md.akram.fiem.mca23@teamfuture.in', 'OOPs with CPP', '5'),
(369, 'monalisha.ghosh@teamfuture.in', 'Python', '1'),
(370, 'anirban.roy.fiem.bca22@teamfuture.in', 'Java', '2'),
(371, 'subrata.mondal.fiem.bca22@teamfuture.in', 'Python', '1'),
(372, 'subrata.mondal.fiem.bca22@teamfuture.in', 'Java', '2'),
(373, 'subrata.mondal.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(374, 'subrata.mondal.fiem.bca22@teamfuture.in', 'Data Structure', '4'),
(375, 'subrata.mondal.fiem.bca22@teamfuture.in', 'OOPs with CPP', '5'),
(376, 'srijanighosh273@gmail.com', 'Python', '1'),
(377, 'srijanighosh273@gmail.com', 'Basic Programming in C', '3'),
(378, 'pieu.das.fiem.bca22@teamfuture.in', 'Basic Programming in C', '3'),
(379, 'sayak.saha.fiem.mca23@teamfuture.in', 'Python', '1'),
(380, 'sayak.saha.fiem.mca23@teamfuture.in', 'Basic Programming in C', '3'),
(385, 'smarak.halder.fiem.bca22@teamfuture.in', 'Python', '1'),
(386, 'smarak.halder.fiem.bca22@teamfuture.in', 'Java', '2'),
(387, 'smarak.halder.fiem.bca22@teamfuture.in', 'Data Structure', '4');

-- --------------------------------------------------------

--
-- Table structure for table `current_test`
--

CREATE TABLE `current_test` (
  `id` int(10) NOT NULL,
  `studentid` varchar(100) NOT NULL,
  `examid` varchar(100) NOT NULL,
  `testcode` varchar(30) NOT NULL,
  `ques_no` int(5) NOT NULL,
  `question` varchar(100) NOT NULL,
  `qcode` varchar(3000) NOT NULL,
  `op1` varchar(50) NOT NULL,
  `op2` varchar(50) NOT NULL,
  `op3` varchar(50) NOT NULL,
  `op4` varchar(50) NOT NULL,
  `ans` varchar(50) NOT NULL,
  `student_ans` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `current_test`
--

INSERT INTO `current_test` (`id`, `studentid`, `examid`, `testcode`, `ques_no`, `question`, `qcode`, `op1`, `op2`, `op3`, `op4`, `ans`, `student_ans`) VALUES
(51, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 1, 'How many times the following loop will execute?', '<pre>for i in range(1, 5, -1):\n        print(\"hello\")</pre>', '3', '5', '4', 'infinite', '4', '3'),
(52, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 2, 'Comment on the statement:  O(N)(linear time) is better than O(1) constant time.', '<pre></pre>', 'True', 'False', 'It will depend on Compiler used', 'It can not be compared', 'False', NULL),
(53, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 3, 'What will be the output of the following code?', '<pre>for i in 5:\n     print(i)</pre>', 'code will print the value from 1 to 5', 'code will print the value 5 for 5 times', 'Code will produce an error', 'code will continue for infinite times', 'Code will produce an error', NULL),
(54, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 4, 'Array index start at', '<pre></pre>', '1', '0', 'User defined', 'None of the mentioned', '0', 'User defined'),
(55, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 5, 'Which data type can not be used in switch case', '<pre></pre>', 'double', 'char', 'int', 'float', 'float', NULL),
(56, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 6, 'The full form of BCPL is', '<pre></pre>', 'Basic Combined Programming Language', 'Basic C Programming Language', 'Beginners C Programming Language', 'Basic Control Programmi9ng Language', 'Basic Combined Programming Language', NULL),
(57, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 7, 'Which of the following is true for variable names in C?', '<pre></pre>', 'They can contain alphanumeric characters as well a', 'Variable names cannot start with a digit', 'It is not an error to declare a variable to be one', 'Variable can be of any length', 'Variable names cannot start with a digit', NULL),
(58, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 8, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11', 'Hello World 11'),
(59, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 9, 'Which data type can not be used in switch case', '<pre></pre>', 'double', 'char', 'int', 'float', 'float', NULL),
(60, 'rudranaskar66@gmail.com', 'CA/240312/710', '29442723064', 10, 'Which of the following function is used to find the last occurrence of a character in a string?', '<pre></pre>', 'strstr()', 'laststr()', 'strrchr()', 'strnstr()', 'strrchr()', 'strnstr()');

-- --------------------------------------------------------

--
-- Table structure for table `exam_link`
--

CREATE TABLE `exam_link` (
  `id` varchar(10) NOT NULL,
  `examid` varchar(20) NOT NULL,
  `TC_NAME` varchar(500) NOT NULL,
  `noquestions` int(5) NOT NULL,
  `description` varchar(100) NOT NULL,
  `examdate` varchar(20) NOT NULL,
  `starttime` varchar(20) NOT NULL,
  `endtime` varchar(20) NOT NULL,
  `buffertime` int(5) NOT NULL,
  `duration` int(3) NOT NULL,
  `v_lock` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_link`
--

INSERT INTO `exam_link` (`id`, `examid`, `TC_NAME`, `noquestions`, `description`, `examdate`, `starttime`, `endtime`, `buffertime`, `duration`, `v_lock`) VALUES
('1', 'CA/240306/120', 'MOC', 20, 'ghtg', '2024-03-06', '05:10 PM', '05:15 PM', 5, 20, 'v'),
('2', 'CA/240306/120', 'Python', 20, 'tghtr', '2024-03-07', '06:10 PM', '06:50 PM', 5, 15, 'v'),
('3', 'CA/240309/320', 'MOC', 20, 'test', '2024-03-11', '12:58 AM', '3:00 AM', 5, 10, 'v'),
('4', 'CA/240310/410', 'MOCK', 10, 'Mock Test-2', '2024-03-11', '01:52 AM', '02:10 AM', 5, 10, 'v'),
('5', 'CA/240311/510', 'MOCK', 10, 'MOCK-10', '2024-03-12', '02:48 AM', '03:00 AM', 5, 10, 'v'),
('6', 'CA/240312/620', 'MOCK', 20, 'TEST-2', '2024-03-13', '10:20 AM', '11:00 AM', 10, 20, 'v'),
('7', 'CA/240312/710', 'MOCK', 10, 'C Programming Mock Test-1', '2024-03-13', '11:55 AM', '12:30 PM', 10, 15, 'v');

-- --------------------------------------------------------

--
-- Table structure for table `exam_result`
--

CREATE TABLE `exam_result` (
  `examcode` varchar(50) NOT NULL,
  `testcode` varchar(50) NOT NULL,
  `studentid` varchar(100) NOT NULL,
  `total_questions` int(5) NOT NULL,
  `right_answer` int(5) NOT NULL,
  `wrong_answer` int(5) NOT NULL,
  `skip_question` int(5) NOT NULL,
  `examdate` varchar(20) NOT NULL,
  `submission_time` varchar(20) NOT NULL,
  `marks` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `exam_result`
--

INSERT INTO `exam_result` (`examcode`, `testcode`, `studentid`, `total_questions`, `right_answer`, `wrong_answer`, `skip_question`, `examdate`, `submission_time`, `marks`) VALUES
('', '', 'rudranaskar66@gmail.com', 0, 0, 0, 0, '', '10:13:38', '0'),
('CA/240312/710', '29401222037', 'smarak.halder.fiem.bca22@teamfuture.in', 10, 0, 0, 10, '2024-03-13', '11:16:55', '0'),
('CA/240312/710', '29401222056', 'shubam.roy.fiem.bca22@teamfuture.in', 0, 0, 0, 0, '2024-03-13', '11:34:14', '0'),
('CA/240312/710', '29401222065', 'ishabrato.joardar.fiem.bca22@teamfuture.in', 0, 0, 0, 0, '2024-03-13', '10:49:10', '0'),
('CA/240312/710', '29442723064', 'rudranaskar66@gmail.com', 10, 0, 0, 10, '2024-03-12', '17:19:35', '0');

-- --------------------------------------------------------

--
-- Table structure for table `logtable`
--

CREATE TABLE `logtable` (
  `logid` int(100) NOT NULL,
  `examid` varchar(50) NOT NULL,
  `examcode` varchar(50) NOT NULL,
  `sid` varchar(50) NOT NULL,
  `loginDate` varchar(20) NOT NULL,
  `loginTime` varchar(20) NOT NULL,
  `ipaddress` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `logtable`
--

INSERT INTO `logtable` (`logid`, `examid`, `examcode`, `sid`, `loginDate`, `loginTime`, `ipaddress`) VALUES
(0, 'CA/240312/620', '22BCA011', 'smarak.halder.fiem.bca22@teamfuture.in', '2024-03-13', '10:25:49', '172.16.3.90'),
(0, 'CA/240312/710', '29401222065', 'ishabrato.joardar.fiem.bca22@teamfuture.in', '2024-03-13', '11:13:29', '172.16.3.99'),
(0, 'CA/240312/710', '29442723064', 'rudranaskar66@gmail.com', '2024-03-13', '11:32:58', '172.16.3.99');

-- --------------------------------------------------------

--
-- Table structure for table `tab_category`
--

CREATE TABLE `tab_category` (
  `C_ID` int(11) NOT NULL,
  `C_NAME` varchar(500) NOT NULL,
  `Description` varchar(1000) NOT NULL,
  `put_date` varchar(30) NOT NULL,
  `put_time` varchar(30) NOT NULL,
  `v_type` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tab_category`
--

INSERT INTO `tab_category` (`C_ID`, `C_NAME`, `Description`, `put_date`, `put_time`, `v_type`) VALUES
(1, 'Python', 'Python MCQ', '23:45', '14/02/2024', 'v'),
(2, 'Java', 'Java MCQ', '14/02/2024', '23:57:40 PM', 'v'),
(3, 'Basic Programming in C', '', '17/02/2024', '12:22:38 PM', 'v'),
(4, 'Data Structure', 'none', '19/02/2024', '16:45:26 PM', 'v'),
(5, 'OOPs with CPP', 'C++ program', '29/02/2024', '11:55:01 AM', 'v');

-- --------------------------------------------------------

--
-- Table structure for table `tab_mcq`
--

CREATE TABLE `tab_mcq` (
  `Q_ID` int(11) NOT NULL,
  `C_ID` int(11) NOT NULL,
  `U_ID` int(11) NOT NULL,
  `D_Level` varchar(10) NOT NULL,
  `Question` varchar(1000) NOT NULL,
  `code` varchar(2000) NOT NULL,
  `ANS1` varchar(1000) NOT NULL,
  `ANS2` varchar(1000) NOT NULL,
  `ANS3` varchar(1000) NOT NULL,
  `ANS4` varchar(1000) NOT NULL,
  `CORRECT` varchar(1000) NOT NULL,
  `v_lock` varchar(5) NOT NULL,
  `put_date` varchar(12) NOT NULL,
  `put_time` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tab_mcq`
--

INSERT INTO `tab_mcq` (`Q_ID`, `C_ID`, `U_ID`, `D_Level`, `Question`, `code`, `ANS1`, `ANS2`, `ANS3`, `ANS4`, `CORRECT`, `v_lock`, `put_date`, `put_time`) VALUES
(1, 1, 4, 'E', 'The default return type of input() is', '<pre></pre>', 'string', 'int', 'float', 'list', 'string', 'e', '04/03/2024', '15:10:08 PM'),
(2, 1, 4, 'E', 'Which of the following is true about Python language?', '<pre></pre>', 'Python is interpreted language', 'Python is dynamic programming language', 'Python is cross platform language', 'all of the above', 'all of the above', 'v', '04/03/2024', '15:13:11 PM'),
(3, 1, 4, 'M', 'Which of the following is not true with respect to Python language?', '<pre></pre>', 'String is immutable', 'String can be nested', 'List can be nested', 'List is mutable', 'String can be nested', 'v', '04/03/2024', '15:16:07 PM'),
(4, 1, 4, 'E', 'Which of the following is floor divisional operator in python?', '<pre></pre>', '/', '//', '%', 'None of the above', '//', 'v', '04/03/2024', '15:18:08 PM'),
(5, 3, 4, 'M', 'What will be the output of the following code segment with respect to python?', '<pre>print(2**3**3)</pre>', '512', '216', '81', '18', '512', 'v', '04/03/2024', '15:23:23 PM'),
(6, 1, 4, 'M', 'split() in Python returns', '<pre></pre>', 'A list object', 'A string object', 'A tuple object', 'can not be determined', 'A list object', 'v', '04/03/2024', '15:27:50 PM'),
(7, 3, 4, 'E', 'How many times the following loop will execute?', '<pre>for i in range(1, 5, -1):\n        print(\"hello\")</pre>', '3', '5', '4', 'infinite', '4', 'v', '04/03/2024', '15:30:37 PM'),
(8, 3, 4, 'H', 'What will be the output of the following code?', '<pre>for i in 5:\n     print(i)</pre>', 'code will print the value from 1 to 5', 'code will print the value 5 for 5 times', 'Code will produce an error', 'code will continue for infinite times', 'Code will produce an error', 'v', '04/03/2024', '15:35:33 PM'),
(9, 3, 4, 'E', 'Dictionary in python is', '<pre></pre>', 'Numeric data type', 'Sequence data type', 'mapping data type', 'unknown data type', 'mapping data type', 'v', '04/03/2024', '15:45:23 PM'),
(10, 1, 4, 'M', 'What will be the output of the following code snippet?', '<pre>p=2\nfor i in range(p**2, p, -1):\n        print(p, end=\"  \")</pre>', '2   2', '4   4', '2   4', '4   2', '2   2', 'v', '04/03/2024', '15:50:22 PM'),
(11, 1, 4, 'M', 'Write the output of the following code snippet.', '<pre>print(5>4 or hello)</pre>', 'False', 'True', 'Error', 'hello', 'True', 'v', '04/03/2024', '15:53:43 PM'),
(12, 1, 4, 'M', 'What will be the output of the following code segment?', '<pre>print(5>4 and len(\"hello\"))</pre>', 'Error', 'True', '5', 'hello', '5', 'v', '04/03/2024', '15:56:06 PM'),
(13, 3, 4, 'H', 'what will be the output of the following programming code?', '<pre>L=[1,2,3,4,5]\nprint(L[-2:-4])</pre>', '[4,3,2]', '[2,3,4]', '[4,3]', '[ ]', '[ ]', 'v', '04/03/2024', '16:02:05 PM'),
(14, 3, 4, 'H', 'What will be the output of the following code sinppet?', '<pre>x=7\nif(x=5):\n    print(\"hello\")\nelse:\n    print(\"hi\")</pre>', 'hello', 'hi', 'error in code', 'can not be predicted', 'hello', 'v', '04/03/2024', '16:06:36 PM'),
(15, 1, 4, 'H', 'what will be the output of the following code sinppet?', '<pre>s=\"hello\"\nprint(s.find(\"k\"))</pre>', 'Syntax error', '0', '-1', 'ValueError: substring not found', '-1', 'v', '04/03/2024', '16:10:56 PM'),
(16, 1, 4, 'H', 'what will be the output of the given code in Python?', '<pre>2<<6</pre>', '128', '256', '14', '49', '128', 'v', '04/03/2024', '16:15:06 PM'),
(17, 3, 4, 'M', 'What is the output of the code?', '<pre>print(type(\"12.45\"))</pre>', 'folat', 'string', 'int', 'can not be determined', 'string', 'v', '04/03/2024', '16:30:50 PM'),
(1, 1, 4, 'M', 'The default return type of input() is', ' <pre>undefined</pre>', 'string', 'int', 'float', 'list', 'string', 'v', '04/03/2024', '16:37:46 PM'),
(18, 1, 4, 'E', 'What is the order of precedence in python?', '<pre></pre>', 'Exponential, Parentheses, Multiplication, Division, Addition, Subtraction', 'Exponential, Parentheses, Division, Multiplication, Addition, Subtraction', 'Parentheses, Exponential, Multiplication, Division, Subtraction, Addition', 'Parentheses, Exponential, Multiplication, Division, Addition, Subtraction', 'Parentheses, Exponential, Multiplication, Division, Addition, Subtraction', 'v', '05/03/2024', '15:14:47 PM'),
(19, 1, 4, 'M', 'What does pip stand for with respect to python?', '<pre></pre>', 'Package Installer Program', 'Program Installer Package', 'Preferred Installer Program', 'Python Install Program', 'Preferred Installer Program', 'v', '05/03/2024', '15:18:49 PM'),
(20, 1, 4, 'H', 'What will be the output of the following Python code?', '<pre>L=[1, 0, 2, 0, \'world\', \'\', []]\nlist(filter(bool, L))</pre>', '[1, 0, 2, â€˜worldâ€™, â€, []]', 'Error', '[1, 2, â€˜worldâ€™]', '[1, 0, 2, 0, â€˜worldâ€™, â€, []]', '[1, 2, â€˜worldâ€™]', 'v', '05/03/2024', '15:23:40 PM'),
(21, 1, 4, 'M', 'What will be the output of the following program code?', '<pre>x=46.236\nprint(\"%.2f\"%x)</pre>', '46.236', '46.23', '46.00', '46.24', '46.24', 'v', '05/03/2024', '15:30:16 PM'),
(22, 1, 4, '', 'What will be the output of the following Python code snippet?', '<pre>for k in [10, 20, 30, 40][::-1]:\n    print(k, end=\'#\')</pre>', '', '', '', '', '40', 'e', '05/03/2024', '15:41:59 PM'),
(23, 1, 4, 'M', 'What will be the output of the following code segment?', '<pre>x=(5)\nprint(type(x))</pre>', 'int', 'list', 'tuple', 'None of the above', 'int', 'v', '05/03/2024', '15:45:40 PM'),
(24, 1, 4, 'E', 'Which of the following can not be used as a \"key\" in dictionary?', '<pre></pre>', 'int', 'string', 'list', 'tuple', 'list', 'v', '05/03/2024', '15:51:56 PM'),
(25, 1, 4, 'M', 'Which of the following is the correct order of the name resolution in python?', '<pre></pre>', 'Local  Enclosing   Global  Built-in', 'Enclosing  Global  Built-in  Local', 'Local  Global  Built-in  Enclosing', 'Local  Enclosing  Built-in  Global', 'Local  Enclosing   Global  Built-in', 'v', '05/03/2024', '15:55:48 PM'),
(26, 5, 5, 'M', 'What is the output of program?', '<pre>#include<iostream>\n \nusing namespace std;\nclass P {\npublic:\n   void print()\n   { cout <<\" Inside P::\"; }\n};\n \nclass Q : public P {\npublic:\n   void print()\n   { cout <<\" Inside Q\"; }\n};\n \nclass R: public Q {\n};\n \nint main(void)\n{\n  R r;\n \n  r.print();\n  return 0;\n}</pre>', 'Inside P', 'Inside Q', 'Both', 'None', 'Inside Q', 'v', '05/03/2024', '16:18:18 PM'),
(26, 4, 6, 'M', 'What is the time complexity of the following code?', '<pre>import random\ndef fun(N):\n    counter=0\n    for i in range(N):\n        counter =random.randint(1,10)\n    print(counter)</pre>', 'O(1)', 'O(n^2)', 'O(nlog n)', 'O(n)', 'O(n)', 'v', '05/03/2024', '16:21:16 PM'),
(27, 5, 5, 'M', 'Predict the output of below C   programs.', '<pre>#include<iostream> \n  \nusing namespace std; \n  \nclass Test { \n    int value; \npublic: \n    Test (int v = 0) { value = v; } \n    int getValue() const { return value; } \n}; \n  \nint main() { \n    const Test t;   \n    cout << t.getValue(); \n    return 0; \n}</pre>', 'Compiler Error.', 'prints 0.', 'None', 'prints 1', 'prints 0.', 'v', '05/03/2024', '16:21:44 PM'),
(29, 5, 5, 'M', 'Predict the output of below C   programs.', '<pre>#include<iostream> \n  \nusing namespace std; \n  \nclass Test { \n    int &t; \npublic: \n    Test (int &x):t(x) {  } \n    int getT() { return t; } \n}; \n  \nint main() { \n    int x = 50; \n    Test t1(x); \n    cout << t1.getT() << \" \"; \n    x = 60; \n    cout << t1.getT() << endl; \n    return 0; \n} </pre>', 'prints â€œ50 50â€.', 'prints â€œ50 60â€.', 'prints â€œ60 60â€.', 'None', 'prints â€œ50 60â€.', 'v', '05/03/2024', '16:24:10 PM'),
(28, 4, 6, 'M', 'What is the time complexity of the following code?', '<pre>def fun(N):\n    for i in range(1,N 1):\n        j=N\n        while j>0:\n            j//=2</pre>', 'O(n)', 'O(nlog n)', 'O(1)', 'O(n^3)', 'O(nlog n)', 'v', '05/03/2024', '16:24:32 PM'),
(30, 5, 5, 'E', 'Identify the correct syntax for declaring arrays in C  .', '<pre></pre>', 'array arr[10]', 'array[10]', 'int arr[10]', 'int arr', 'int arr[10]', 'v', '05/03/2024', '16:26:55 PM'),
(32, 5, 5, 'E', 'Choose the correct option which is mandatory in a function.', '<pre></pre>', 'return type', 'function name', 'Both A and B', 'parameters', 'Both A and B', 'v', '05/03/2024', '16:30:12 PM'),
(33, 5, 5, 'E', 'Choose the size of the below struct.', '<pre>Struct{\nInt a;\nChar b;\nFloat c;\n}</pre>', '3', '5', '7', '10', '7', 'v', '05/03/2024', '16:31:34 PM'),
(34, 5, 5, 'E', 'How much bytes of memory does void occupy?', '<pre></pre>', '2', '3', '0', '4', '0', 'v', '05/03/2024', '16:32:20 PM'),
(33, 4, 6, 'M', 'What is the time complexity of the following code?', '<pre>void fun(int n, int x)\n{\n	for (int i = 1; i < n; i = i * x) //or for(int i = n; i >=1; i = i / x)\n		print(\"C_Programming\");\n}\n</pre>', 'O(n)', 'O(1)', 'O(n^2)', 'O(n^3)', 'O(n^2)', 'v', '05/03/2024', '16:33:34 PM'),
(35, 5, 5, 'H', 'Find the output of the following program.', '<pre>main(){\n  int a = 20, b, c;\n  b  = a  ;\n  c = a;\n  cout << a << %u201C %u201C <<b <<%u201D %u201C<< c << endl;\n}</pre>', '20 21 20', '21 20 21', '20 21 21', '21 21 21', '21 20 21', 'd', '05/03/2024', '16:35:50 PM'),
(37, 5, 5, 'H', 'Find the output of the following program.', '<pre>main(){\n  int a, b = 10;\n  a = 85 / 10;\n  cout << a << endl;\n}</pre>', '8.5', '8', '9.0', '8.0', '8', 'v', '05/03/2024', '16:38:08 PM'),
(38, 5, 5, 'H', 'How many times will the print statement be executed?', '<pre>main(){\n  int i = 0;\n  label:\n  cout << %u201CInterviewbit;\n  i  ;\n  if(i <4){\n    goto label;\n  }\n}</pre>', '4', '3', '5', '2', '4', 'd', '05/03/2024', '16:39:14 PM'),
(35, 5, 5, '', 'Find the output of the following program.', ' <pre>undefined</pre>', '20 21 20', '21 20 21', '20 21 21', '21 21 21', '21 20 21', 'd', '05/03/2024', '16:47:04 PM'),
(35, 5, 5, '', 'Find the output of the following program.', ' <pre>undefined</pre>', '20 21 20', '21 20 21', '20 21 21', '21 21 21', '21 20 21', 'd', '05/03/2024', '16:48:39 PM'),
(35, 5, 5, '', 'Find the output of the following program.', ' <pre>undefined</pre>', '20 21 20', '21 20 21', '20 21 21', '21 21 21', '21 20 21', 'd', '05/03/2024', '16:50:48 PM'),
(38, 5, 5, '', 'How many times will the print statement be executed?', ' <pre>undefined</pre>', '4', '3', '5', '2', '4', 'd', '05/03/2024', '16:52:25 PM'),
(35, 5, 5, '', 'Find the output of the following program.', ' <pre>main(){\n  int a = 10, b, c;\n  b  = a  ;\n  c = a;\n  cout << a << %u201C %u201C <<b <<%u201D %u201C<< c << endl;\n}</pre>', '20 21 20', '21 20 21', '20 21 21', '21 21 21', '21 20 21', 'd', '05/03/2024', '16:53:11 PM'),
(22, 1, 4, '', 'What will be the output of the following Python code snippet?', ' <pre>for k in [10, 20, 30, 40][::-1]:\n    print(k, end=\'\\t\')</pre>', '40302010', '10203040', '40301020', '20104030', '40302010', 'e', '06/03/2024', '10:08:23 AM'),
(22, 1, 4, '', 'What will be the output of the following Python code snippet?', ' <pre> for k in [10, 20, 30, 40][::-1]:\n    print(k, end=\' \')</pre>', '40 30 20 10', '10 20 30 40', '40 30 10 20', '20 10 40 30', '40 30 20 10', 'v', '06/03/2024', '10:10:10 AM'),
(39, 3, 4, 'E', 'Who is the father of C language?', '<pre></pre>', 'Steve Jobs', 'James Gosling', 'Rasmus Lerdorf', 'Dennis Ritchie', 'Dennis Ritchie', 'v', '06/03/2024', '10:25:46 AM'),
(40, 3, 4, 'E', 'Which of the following is true for variable names in C?', '<pre></pre>', 'They can contain alphanumeric characters as well as special characters', 'Variable names cannot start with a digit', 'It is not an error to declare a variable to be one of the keywords(like goto, static)', 'Variable can be of any length', 'Variable names cannot start with a digit', 'v', '06/03/2024', '10:27:12 AM'),
(41, 3, 4, 'E', 'The full form of BCPL is', '<pre></pre>', 'Basic Combined Programming Language', 'Basic C Programming Language', 'Beginners C Programming Language', 'Basic Control Programmi9ng Language', 'Basic Combined Programming Language', 'v', '06/03/2024', '10:29:22 AM'),
(42, 3, 4, '', 'What is', '<pre></pre>', '', '', '', '', '', 'v', '06/03/2024', '10:32:29 AM'),
(43, 3, 4, '', 'Which of the following are C preprocessors?', '<pre></pre>', '', '', '', '', 'all of the mentioned', 'v', '06/03/2024', '10:33:45 AM'),
(44, 3, 4, 'M', 'Which of the following return-type cannot be used for a function in C?', '<pre></pre>', 'char *', 'struct', 'void', 'none of the mentioned', 'none of the mentioned', 'v', '06/03/2024', '10:37:49 AM'),
(45, 3, 4, 'M', 'calloc() is a predefined function under which header file?', '<pre></pre>', 'stdlib.h', 'ctype.h', 'stdio.h', 'stdargh.h', 'stdlib.h', 'v', '06/03/2024', '10:41:18 AM'),
(46, 3, 4, 'H', 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11', 'v', '06/03/2024', '10:46:12 AM'),
(47, 3, 4, 'H', 'What will happen if the following C code is executed?', '<pre>#include <stdio.h>\n    int main()\n    {\n        int main = 5;\n        printf(\"%d\", main);\n        return 0;\n    }</pre>', 'It will cause a compile-time error', 'It will run without any error and prints 5', 'It will cause a run-time error', 'It will experience infinite looping', 'It will run without any error and prints 5', 'v', '06/03/2024', '10:48:07 AM'),
(46, 4, 6, 'M', 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22', 'v', '06/03/2024', '10:48:42 AM'),
(49, 4, 6, 'M', 'What will be the output of the following code segment?', '<pre>#include <stdio.h>\nint main() \n{\n\n  int i = 2, * j;\n  j = & i;\n  printf(\"%d\", i ** j * i   * j);\n\n  return 0;\n}</pre>', '2', '6', '8', '10', '10', 'v', '06/03/2024', '10:49:55 AM'),
(48, 3, 4, 'H', 'What will be the output of the following C code?', '<pre>#include  <stdio.h>\n    int main()\n    {\n       char chVar;\n       chVar = 128;\n       printf(\"%d\\n\", chVar);\n       return 0;\n    }</pre>', '-128', '128', 'Depends on the compiler', 'None of the mentioned', '-128', 'v', '06/03/2024', '10:50:41 AM'),
(50, 4, 6, 'M', 'What will be the output of the following code segment?', '<pre>#include <iostream>\nint main(int argc, const char * argv[]) {\n    int a[] = {1, 2, 3, 4, 5, 6};\n    std::cout << (1   3)[a] - a[0]   (a   1)[2];\n} </pre>', '2', '4', '6', '8', '8', 'v', '06/03/2024', '10:51:37 AM'),
(51, 3, 4, 'H', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n    enum birds {SPARROW, PEACOCK, PARROT};\n    enum color {RED = 8, GREEN, BLUE, ORANGE};\n    int main()\n    {\n        enum birds m = BLUE;\n        int k;\n        k = m;\n        printf(\"%d\\n\", k);\n        return 0;\n    }</pre>', 'Error', 'Can not be defined', '10', '8', '10', 'v', '06/03/2024', '10:56:05 AM'),
(53, 3, 4, 'M', 'What will be the final value of v in the following C code?', '<pre>#include <stdio.h>\n    void main()\n    {\n        int v = 5 * 9 / 3   9;\n        \n    }</pre>', 'Depends on compiler', '3.75', '3', '24', '24', 'v', '06/03/2024', '11:25:51 AM'),
(54, 3, 4, 'M', 'What will be the output of the following C code ?', '<pre>#include <stdio.h>\n   void main()\n    {\n        int d, a = 4, b = 5;\n        d =  a       b;\n        printf(\"%d %d %d\", d, a, b);\n    }</pre>', '6 5 10', '10 5 6', '5 10 6', 'Error', '10 5 6', 'v', '06/03/2024', '11:29:58 AM'),
(55, 3, 4, 'H', 'Which of the following function is used to find the last occurrence of a character in a string?', '<pre></pre>', 'strstr()', 'laststr()', 'strrchr()', 'strnstr()', 'strrchr()', 'v', '06/03/2024', '11:35:13 AM'),
(56, 3, 4, 'H', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n   void main()\n    {\n        printf(5 \"Hello World\");\n    }</pre>', '5', 'Hello World', 'World', 'Error', 'World', 'v', '06/03/2024', '11:38:10 AM'),
(57, 3, 4, 'M', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n#include <string.h>\n   void main()\n    {\n        int x;\n        x=strcmp(\"WORLD\", \"world\");\n        printf(\"%d\",x);\n    }</pre>', '0', '1', '-1', 'Syntax Error', '-1', 'v', '06/03/2024', '11:43:01 AM'),
(58, 3, 4, 'H', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n#include <string.h>\n   void main()\n    {\n        int arr[]={1,2,3};\n        printf(\"%d\", arr[4]);\n    }</pre>', '3', '0', 'Syntax Error', 'Run time error', '0', 'v', '06/03/2024', '11:47:10 AM'),
(59, 3, 4, 'H', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n    void reverse(int);\n    int main()\n    {\n        reverse(1);\n    }\n    void reverse(int n)\n    {\n        if (n > 5)\n            return ;\n        printf(\"%d \", n);\n        return reverse((n  , n));\n    }</pre>', '1 2 3 4 5', '5 4 3 2 1', '1 2 3 5 4', '2 1 3 4 5', '1 2 3 4 5', 'v', '06/03/2024', '11:52:40 AM'),
(60, 3, 4, 'E', 'Which data type can not be used in switch case', '<pre></pre>', 'double', 'char', 'int', 'float', 'float', 'v', '06/03/2024', '11:57:13 AM'),
(61, 3, 4, 'M', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n    void main()\n    {\n      int i;\n      int arr[5] = {5};\n      for(i=0; i<5; i  )\n      {\n          printf(\"%d \",arr[i]);\n      }\n    }</pre>', '5, 5, 5, 5, 5', '5, 0, 0, 0, 0', '5 ,(garbage), (garbage), (garbage), (garbage)', '(garbage), (garbage), (garbage), (garbage), 5', '5, 0, 0, 0, 0', 'v', '06/03/2024', '12:02:03 PM'),
(62, 3, 4, 'M', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n   main()\n   {\n       int x=0;\n       if (x=0)\n           printf(\"True\");\n       else\n           printf(\"False\");\n   }</pre>', 'true', 'false', 'can not be determined', 'runtime error', 'false', 'v', '06/03/2024', '12:15:04 PM'),
(63, 3, 4, 'M', 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n#define fun(m, n) m * n = 10\nint main()\n{\n    printf(\"in main\\n\");\n}</pre>', 'In main', 'Compilation error as lvalue is required for the expression m*n=10', 'Preprocessor error as lvalue is required for the expression m*n=10', 'None of the mentioned', 'In main', 'v', '06/03/2024', '12:22:14 PM'),
(64, 3, 4, 'E', 'fgetc, getc, getchar are all declared in', '<pre></pre>', 'stdio.h', 'stdarg.h', 'ctype.h', 'conio.h', 'stdio.h', 'v', '06/03/2024', '12:26:44 PM'),
(65, 3, 4, 'E', 'Array index start at', '<pre></pre>', '1', '0', 'User defined', 'None of the mentioned', '0', 'v', '06/03/2024', '12:29:48 PM'),
(66, 3, 4, 'M', 'Comment on the statement:  O(N)(linear time) is better than O(1) constant time.', '<pre></pre>', 'True', 'False', 'It will depend on Compiler used', 'It can not be compared', 'False', 'v', '06/03/2024', '12:34:07 PM'),
(67, 3, 8, 'E', 'Which one is the conditional operator?', '<pre></pre>', '', '--', ':?', '->', ':?', 'd', '06/03/2024', '14:12:31 PM'),
(68, 5, 8, 'E', 'What will be the output?', '<pre>int main/(/)\n/{ \nprintf/(/\"%d/\"/,/5%/2/)/;\nreturn /0/;\n/}</pre>', '/0', '/1', '/2', '/3', '1', 'd', '06/03/2024', '14:15:28 PM'),
(69, 5, 8, 'E', 'Which loop will be executed at least one time?', '<pre></pre>', 'for', 'while', 'do while', 'None', 'do while', 'e', '06/03/2024', '14:17:42 PM'),
(70, 5, 8, 'E', 'Format specifier for the integer type of data is', '', '%d', '%f', '%c', '%s', '%d', 'v', '06/03/2024', '14:21:05 PM'),
(71, 5, 3, 'E', 'cpp is based on', '', 'top///-down approach', 'rigt///-left approach', 'down///-top approach', 'left///-right approach', 'down/-top approach', 'v', '06/03/2024', '14:57:05 PM'),
(72, 5, 3, 'E', 'Which headerfile is used in cpp to print and scan?', '', 'conio///.h', 'iostream///.h', 'math///.h', 'stdlib///.h', 'iostream/.h', 'e', '06/03/2024', '15:00:08 PM'),
(72, 5, 8, 'E', 'Which header file need to include to access math related library functions.', '', 'stdio///.h', 'conio///.h', 'string///.h', 'math///.h', 'math/.h', 'e', '06/03/2024', '15:01:23 PM'),
(73, 5, 3, 'M', 'Other than \n how can we print a new line in cpp', '', 'newline', '\\n', 'addl', 'endl', 'endl', 'v', '06/03/2024', '15:03:26 PM'),
(74, 5, 8, 'E', 'What will be the output?', 'int main/(/)\n/{\n int n=/0/;\nfor/( /; /; n/ /  /)\nbreak/;\nprintf/(/\"%d/\"/,n/)/;\nreturn /0/;\n/}', '///0', '///1', '///2', '///2', '/0', 'd', '06/03/2024', '15:03:57 PM'),
(76, 5, 8, 'E', 'Which control skip the rest code and continue from the beginning of the loop?', '', 'break', 'continue', 'goto', 'None', 'continue', 'v', '06/03/2024', '15:06:03 PM'),
(75, 5, 3, 'E', 'Is it necessary to use format specifier in printing the value in cpp?', '', 'No', 'yes', 'Only when using inheritance///.', 'Not possible to say///.', 'No', 'v', '06/03/2024', '15:09:26 PM'),
(77, 5, 8, 'E', 'What will be the output?', 'int main/(/)\n/{\n int n=/1/,m=/2/;\nprintf/(/\"%d/\"/,/1///2/)/;\nreturn /0/;\n/}', '///0', '///1', '///2', '///3', '/0', 'd', '06/03/2024', '15:10:27 PM'),
(79, 5, 8, 'E', '>> is a ................... operator.', '', 'right shift', 'left shift', 'grater then', 'less then', 'right shift', 'v', '06/03/2024', '15:12:55 PM'),
(80, 5, 8, 'E', 'FILE *fp; //here fp is a ....................', '', 'pointer', 'file pointer', 'both pointer or file pointer we can say', 'neither pointer or file pointer', 'file pointer', 'v', '06/03/2024', '15:15:59 PM'),
(81, 5, 8, 'M', 'What will be the output?', 'int main/(/)\n/{\nint x=/0/, y=/0/;\nprintf/(/\"%d %d/\"/, / / x/, y/ / /)/;\nreturn /0/;\n/}', '///0  ///0', '///1  ///1', '///1  ///0', '///0  ///1', '/1  /0', 'd', '06/03/2024', '15:19:38 PM'),
(82, 5, 8, 'M', 'What is the size of the array declared bellow', 'int AR[ ] = /{ /0 /} /;', '///0', '///1', '///2', '///3', '/1', 'd', '06/03/2024', '15:22:28 PM'),
(83, 5, 8, 'M', 'Find the odd one', '', 'int', 'struct', 'union', 'typedef', 'int', 'v', '06/03/2024', '15:24:39 PM'),
(78, 5, 3, 'E', 'How many constructors are there in cpp?', '', '///2', '///1', '///4', '///3', '/3', 'v', '06/03/2024', '15:37:07 PM'),
(85, 5, 3, 'M', 'cout in cpp is', '', 'object', 'variable', 'function', 'operator', 'object', 'v', '06/03/2024', '15:39:41 PM'),
(84, 5, 8, 'M', 'The following code when will encounter run time error?', 'int main/(/)\n/{\n int x/,y/;\nscanf/(/\"%d %d/\"/, /&x/,/&y/)/;\nx=x//y/;\nreturn /0/;\n/}', 'if inputted value for x is ///0', 'if inputted value for y is ///0', 'For any inputted value///.', 'Run time error never will be occurred///.', 'if inputted value for y is /0', 'd', '06/03/2024', '15:41:25 PM'),
(86, 5, 3, 'M', 'Output of the following code', '/#include <iostream> \n/#include <string>\nusing namespace std/; \nint main/(/)\n/{\n	char s/1[/6] = /\"Hello/\"/;\n	char s/2[/6] = /\"World/\"/;\n	char s/3[/1/2] = s/1 /  /\" /\" /  s/2/;\n	cout<<s/3/;\n	return /0/;\n/}', 'Hello World', 'Error', 'Hello', 'World', 'Error', 'v', '06/03/2024', '15:42:04 PM'),
(87, 5, 8, 'M', 'What will be the output?', 'int main/(/)\n/{\nprintf/(/\"%d/\"/, /2>/3/?/1>>/1/:/1<</1/)/;\nreturn /0/;\n/}', '///0', '///1', '///2', '///3', '/2', 'd', '06/03/2024', '15:45:32 PM'),
(88, 5, 3, 'M', 'The following program will', '/#include <stdio/.h> \nint main/(void/) \n/{ \n	int new = /5/;\n	printf/(/\"%d/\"/, new/)/; \n/}', 'run successfully in c and cpp', 'run only in c but error in cpp', 'run in cpp but error in c', 'not run in c as well cpp', 'run in cpp but error in c', 'v', '06/03/2024', '15:46:00 PM'),
(67, 3, 8, '', 'Which one is the conditional operator?', ' <pre><pre><//pre></pre>', '', '///-///-', '///?///:', '///-///', '/?/:', 'd', '06/03/2024', '15:47:39 PM'),
(90, 5, 3, 'E', 'What is abstract class in C  ?', '', 'Any Class in C/// ///  is an abstract class', 'Class from which any class is derived', 'Class specifically used as a base class with atleast one virtual functions', 'Class specifically used as a base class with atleast one pure virtual functions', 'Class specifically used as a base class with atleast one pure virtual functions', 'v', '06/03/2024', '16:02:51 PM'),
(91, 5, 3, 'M', 'Which of the following constructors are provided by the C   compiler if not defined in a class?', '', 'Copy constructor', 'Default constructor', 'Assignment constructor', 'All of the mentioned', 'All of the mentioned', 'v', '06/03/2024', '16:03:52 PM'),
(92, 5, 3, 'E', 'How many types of access specifiers are there in cpp?', '', '///2', '///3', '///4', '///0', '/3', 'v', '07/03/2024', '14:15:09 PM'),
(93, 5, 3, 'M', 'Run time polymorphism refers to', '', 'funtion overloading', 'operator overloading', 'function overriding', 'operator overriding', 'function overriding', 'v', '07/03/2024', '14:17:12 PM'),
(94, 5, 3, 'M', 'A function which is not a part of any class can access the object of that class is called-', '', 'mutual function', 'friend function', 'friend class', 'abstract function', 'friend function', 'v', '07/03/2024', '14:25:28 PM'),
(95, 5, 3, 'M', 'output of the following code', '/#include <iostream>\nusing namespace std/;\n \nint main/(/)\n/{\n    int x = /1/0/;\n    int/& ref = x/;\n    ref = /2/0/;\n    x = /3/0/;\n    cout << \"ref = \" << ref << \'\\n\'/;\n    return /0/;\n/}', 'Undefined symbol error', 'Pointer reference error', '///2///0', '///3///0', '/3/0', 'v', '07/03/2024', '14:30:52 PM'),
(96, 4, 6, 'H', 'What will be the output of the following code segment/?', 'def findMinDiff/(arr/, n/, m/)/:\n\n    if /(m==/0 or n==/0/)/:\n        return /0\n \n    arr/.sort/(/)\n \n    if /(n < m/)/:\n        return /-/1\n \n    min/_diff = arr[n/-/1] /- arr[/0]\n    for i in range/(len/(arr/) /- m /  /1/)/:\n        min/_diff = min/(min/_diff /,  \n                       arr[i /  m /- /1] /- arr[i]/)    \n         \n    return min/_diff\n \n/# Driver Code\nif /_/_name/_/_ == \"/_/_main/_/_\"/:\n    arr = [/1/2/, /4/, /7/, /9/, /2/, /2/3/, /2/5/, /4/1/,\n           /3/0/, /4/0/, /2/8/, /4/2/, /3/0/, /4/4/, /4/8/, \n           /4/3/, /5/0]\n \n    /# Number of students\n    m = /7\n    n = len/(arr/)\n    print/(\"Minimum difference is\"/,  findMinDiff/(arr/, n/, m/)/)\n', '///2', '///6', '///8', '///1///0', '/1/0', 'v', '07/03/2024', '15:07:07 PM'),
(97, 4, 6, 'E', 'What will be the output of the following code segment/?', 'number = /1/2/4/7\n \nnumber = str/(number/)\n \nfirst/_digit = int/(number[/0]/)\nlast/_digit = int/(number[/-/1]/)\n \naddition = first/_digit /  last/_digit\n \nprint/(\'Addition of first and last digit of the number is\'/, \n      addition/)', '///8', '///6', '///9', '///5', '/8', 'v', '07/03/2024', '15:11:05 PM'),
(98, 4, 6, 'H', 'What is the time complexity of the following code/?', 'for i in range/(matrix/_cols/)/: \n        waterSlope/(pacificMatrix/, matrix/, /0/, i/) \n        waterSlope/(atlanticMatrix/, matrix/, matrix/_rows/-/1/, i/) \n      \n    for i in range/(matrix/_rows/)/: \n        waterSlope/(pacificMatrix/, matrix/, i/, /0/) \n        waterSlope/(atlanticMatrix/, matrix/, i/, matrix/_cols/-/1/) \n      \n    Count = /0\n      \n    for i in range/(matrix/_rows/)/: \n        for j in range/(matrix/_cols/)/: \n            if pacificMatrix[i][j] and atlanticMatrix[i][j]/: \n                Count / = /1\n      \n    return Count ', 'O///(n///^///3///)', 'O///(nm///)', 'O///(n///^///2///)', 'O///(n///)', 'O/(nm/)', 'v', '07/03/2024', '15:44:32 PM'),
(99, 4, 6, 'H', 'What is the time complexity of the following code/?', 'How to verify if the cloned graph is a correct/? Here is the snippet \n\ndef bfs/(src/: GraphNode/)/:\n    visit = /{/}\n    q = deque/(/)\n    q/.append/(src/)\n    visit[src] = True\n    while q/:\n        u = q/.popleft/(/)\n        print/(f\"Value of Node /{u/.val/}\"/)\n        print/(f\"Address of Node /{u/}\"/)\n        v = u/.neighbors\n        for neighbor in v/:\n            if neighbor not in visit/:\n                visit[neighbor] = True\n                q/.append/(neighbor/)\n \nif /_/_name/_/_ == \"/_/_main/_/_\"/:\n    src = buildGraph/(/)\n    print/(\"BFS Traversal before cloning\"/)\n    bfs/(src/)\n    clone = cloneGraph/(src/)\n    print/(\"\\nBFS Traversal after cloning\"/)\n    bfs/(clone/)', 'O///(VE///)', 'O///(V/// E///)', 'O///(V///)', 'O///(E///)', 'O/(V/ E/)', 'v', '07/03/2024', '15:47:37 PM'),
(96, 5, 3, 'H', 'The following code is an example of', '/#include <iostream>\nusing namespace std/;\n \nclass Complex /{\nprivate/:\n    int real/, imag/;\n \npublic/:\n    Complex/(int r = /0/, int i = /0/)\n    /{\n        real = r/;\n        imag = i/;\n    /}\n \n    Complex operator/ /(Complex const/& obj/)\n    /{\n        Complex res/;\n        res/.real = real /  obj/.real/;\n        res/.imag = imag /  obj/.imag/;\n        return res/;\n    /}\n    void print/(/) /{ cout << real << \" /  i\" << imag << \'\\n\'/; /}\n/}/;\n \nint main/(/)\n/{\n    Complex c/1/(/1/0/, /5/)/, c/2/(/2/, /4/)/;\n    Complex c/3 = c/1 /  c/2/;\n    c/3/.print/(/)/;\n/}', 'Operator overloading', 'Inheritance', 'Abstract class', 'Non of the above', 'Operator overloading', 'v', '07/03/2024', '16:11:57 PM'),
(101, 5, 3, 'M', 'Data members and member functions of a class are private by/.default/. True or False/?', '', 'True', 'Flase', 'Depends on the code', 'None', 'True', 'v', '07/03/2024', '16:17:34 PM'),
(102, 5, 3, 'M', 'Which of the following functions can be inherited from base class/?', '', 'Constructor', 'Destructor', 'Static', 'None', 'None', 'v', '07/03/2024', '16:20:48 PM'),
(103, 5, 3, 'H', 'Output of the following code/?', 'main/(/)/{\n  int a = /1/0/, b/, c/;\n  b  = a/ / /;\n  c = a/;\n  cout << a << %u201C %u201C <<b <<%u201D %u201C<< c << endl/;\n/}', '///1///0 ///1///1 ///1///1', '///1///1 ///1///1 ///1///1', '///1///1 ///1///0 ///1///1', 'Error', '/1/1 /1/0 /1/1', 'v', '07/03/2024', '16:22:10 PM'),
(104, 5, 3, 'M', 'Output of the following code/?', 'main/(/)/{\n int i = /(/1/, /2/, /3/)/;\n cout << i << endl/;\n/}', 'Error', '///1', '///2', '///3', '/3', 'd', '07/03/2024', '16:24:00 PM'),
(105, 5, 3, 'H', 'What will be the output of the code/?', '/#include <iostream>\n/#include <string>\nusing namespace std/;\nclass A/{\n	int a/;\npublic/:\n	A/(/)/{\n		cout<<\"A\'s constructor called\"/;\n	/}\n/}/;\nclass B/{\n	static A a/;\npublic/:\n	B/(/)/{\n		cout<<\"B\'s constructor called\"/;\n	/}\n	static A get/(/)/{\n		return a/;\n	/}\n/}/;\nA B/:/:a/;\nint main/(int argc/, char const /*argv[]/)\n/{\n	B b/;\n	A a/1 = b/.get/(/)/;\n	A a/2 = b/.get/(/)/;\n	A a/3 = b/.get/(/)/;\n/}', '///4', '///3', '///2', '///1', '/1', 'v', '07/03/2024', '16:27:12 PM'),
(106, 4, 2, 'M', 'xzczc', 'Hello{@$s(#\'\'&xd`/!s~\'  ,)^*} --^', 'xvv', 'vxvx', 'wqewr', 'rwervsx', 'esrtet', 'v', '07/03/2024', '16:48:38 PM'),
(107, 5, 3, 'H', 'Choose the output.', '#include <iostream>\n#include <string>\nusing namespace std;\nclass A{\n	mutable int a;\npublic:\n	A(){\n		cout<<\"Default constructor called\\n\";\n	}\n	A(const A& a){\n		cout<<\"Copy Constructor called\\n\";\n	}\n};\nint main(int argc, char const *argv[])\n{\n	A obj;\n	A a1 = obj;\n	A a2(obj);\n}', 'Only  one Default constructor called', 'One Default and one copy constructor called', 'Only one copy constructor called', 'Two copy constructor and one default constructor called', 'Two copy constructor and one default constructor called', 'e', '07/03/2024', '16:52:32 PM'),
(107, 5, 8, 'M', 'What will be the output if inputted value is 65?', 'int main()\n{\n int n;\nscanf(\"%d\",&n);\nprintf(\"%c\",n);\nreturn 0;\n}', 'A', 'a', 'B', 'b', 'a', 'e', '07/03/2024', '16:53:26 PM'),
(108, 5, 3, 'E', 'What is the role of destructors in Classes?', '', 'To modify the data whenever required', 'To destroy an object when the lifetime of an object ends', 'To initialize the data members of an object when it is created', 'To call private functions from the outer world', 'To destroy an object when the lifetime of an object ends', 'v', '07/03/2024', '16:55:11 PM'),
(110, 5, 3, 'E', 'When destructors are called?', '', 'When a program ends', 'When a function ends', 'When a delete operator is used', 'All of the above', 'All of the above', 'v', '07/03/2024', '16:56:34 PM'),
(107, 1, 6, 'E', 'What will be the output of the following code segment?', 'def creating_gen(index):  \n    months = [\'jan\',\'feb\',\'mar\',\'apr\',\'may\',\'jun\',\'jul\',\'aug\',\'sep\',\'oct\',\'nov\',\'dec\']  \n    yield months[index]  \n    yield months[index 2]  \nnext_month = creating_gen(3)  \nprint(next(next_month), next(next_month))  ', 'feb apr', 'may jul', 'apr jun', 'jan mar', 'apr jun', 'e', '07/03/2024', '16:59:23 PM'),
(108, 5, 3, 'M', 'Which is the correct statement about operator overloading?', '', 'Only arithmetic operators can be overloaded', 'Only non\\-arithmetic operators can be overloaded', 'Precedence of operators are changed after overlaoding', 'Associativity and precedence of operators does not change', 'Associativity and precedence of operators does not change', 'v', '07/03/2024', '16:59:42 PM'),
(107, 4, 9, 'E', 'What is the best case for linear search?', '', 'O\\(nlogn\\)', 'O\\(1\\)', 'O\\(n\\)', 'O\\(logn\\)', 'O(1)', 'e', '07/03/2024', '17:00:40 PM'),
(106, 4, 9, 'H', 'What does the following code do?', 'for (int i = 0; i < arr.length-1; i  )\n{\n    for (int j = i 1; j < arr.length; j  )\n    {\n        if( (arr[i].equals(arr[j])) && (i != j) )\n        {\n            System.out.println(arr[i]);\n        }\n    }\n}', 'Print the duplicate elements in the array', 'Print the element with maximum frequency', 'Prints the element with minimum frequnecy', 'Print the unique elements in the array', 'Print the duplicate elements in the array', 'v', '07/03/2024', '17:03:48 PM'),
(104, 5, 5, 'H', 'What is the output of program?', 'main(){\n  int i = 0;\n  label:\n  cout << %u201CInterviewbit;\n  i  ;\n  if(i < 4){\n    goto label;\n  }\n}\n', '2', '3', '4', '1', '4', 'd', '07/03/2024', '17:04:02 PM'),
(105, 4, 9, 'M', 'Choose the recursive formula for the Fibonacci series.(n>=1)', '', 'F\\(n\\) = F\\(n\\ 1\\) \\  F\\(n\\ 2\\)', 'F\\(n\\) = F\\(n\\) \\  F\\(n\\ 1\\)', 'F\\(n\\) = F\\(n\\-1\\) â€“ F\\(n\\-2\\)', 'F\\(n\\) = F\\(n\\-1\\) \\  F\\(n\\-2\\)', 'F(n) = F(n-1)   F(n-2)', 'v', '07/03/2024', '17:05:33 PM'),
(107, 5, 8, '', 'What will be the output if inputted value is 65?', ' <pre>int main()\n{\n int n;\nscanf(\"%d\",&amp;n);\nprintf(\"%c\",n);\nreturn 0;\n}</pre>', 'A', 'a', 'B', 'b', 'A', 'v', '07/03/2024', '17:06:21 PM'),
(69, 5, 8, '', 'Which loop will be executed at least one time?', ' <pre></pre>', 'for', 'while', 'do while', 'None', 'do while', 'v', '07/03/2024', '17:06:46 PM'),
(107, 4, 9, 'M', 'Find the pivot element from the given input using median-of-three partitioning method. 8, 1, 4, 9, 6, 3, 5, 2, 7, 0.', '', '8', '9', '7', '6', '6', 'v', '07/03/2024', '17:08:36 PM'),
(72, 5, 8, '', 'Which header file need to include to access math related library functions.', ' <pre></pre>', 'stdio.h', 'conio.h', 'string.h', 'math.h', 'math.h', 'v', '07/03/2024', '17:09:02 PM'),
(102, 5, 5, 'H', 'Find the output of the following program.', 'main(){\n cout <<  -20 - 10 -10;\n}', '\\-30', '30', '\\-40', '40', '-40', 'v', '07/03/2024', '17:09:04 PM'),
(103, 4, 9, 'H', 'Which among the following is the best cut-off range to perform insertion sort within a quick sort?', '', 'N=0\\-5', 'N=5\\-20', 'N=20\\-30', 'N>30', 'N=5-20', 'v', '07/03/2024', '17:10:40 PM');

-- --------------------------------------------------------

--
-- Table structure for table `tab_modify`
--

CREATE TABLE `tab_modify` (
  `m_id` int(11) NOT NULL,
  `trans_id` int(11) NOT NULL,
  `transaction` varchar(50) NOT NULL,
  `trans_type` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `trans_date` varchar(50) NOT NULL,
  `trans_time` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tab_ques`
--

CREATE TABLE `tab_ques` (
  `Exam_Id` varchar(1000) NOT NULL,
  `Exam_type` varchar(500) NOT NULL,
  `q_level` varchar(50) NOT NULL,
  `q_type` varchar(100) NOT NULL,
  `Q_ID` int(11) NOT NULL,
  `Question` varchar(1000) NOT NULL,
  `CODE` varchar(3000) NOT NULL,
  `ANS1` varchar(1000) NOT NULL,
  `ANS2` varchar(1000) NOT NULL,
  `ANS3` varchar(1000) NOT NULL,
  `ANS4` varchar(1000) NOT NULL,
  `q_ans` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tab_ques`
--

INSERT INTO `tab_ques` (`Exam_Id`, `Exam_type`, `q_level`, `q_type`, `Q_ID`, `Question`, `CODE`, `ANS1`, `ANS2`, `ANS3`, `ANS4`, `q_ans`) VALUES
('CA/240306/120', 'MOC', 'All', 'Data Structure', 106, 'What does the following code do?', 'for (int i = 0; i < arr.length-1; i  )\n{\n    for (int j = i 1; j < arr.length; j  )\n    {\n        if( (arr[i].equals(arr[j])) && (i != j) )\n        {\n            System.out.println(arr[i]);\n        }\n    }\n}', 'Print the duplicate elements in the array', 'Print the element with maximum frequency', 'Prints the element with minimum frequnecy', 'Print the unique elements in the array', 'Print the duplicate elements in the array'),
('CA/240306/120', 'MOC', 'All', 'Data Structure', 26, 'What is the output of program?', '<pre>#include<iostream>\n \nusing namespace std;\nclass P {\npublic:\n   void print()\n   { cout <<\" Inside P::\"; }\n};\n \nclass Q : public P {\npublic:\n   void print()\n   { cout <<\" Inside Q\"; }\n};\n \nclass R: public Q {\n};\n \nint main(void)\n{\n  R r;\n \n  r.print();\n  return 0;\n}</pre>', 'Inside P', 'Inside Q', 'Both', 'None', 'Inside Q'),
('CA/240306/120', 'MOC', 'All', 'Data Structure', 26, 'What is the time complexity of the following code?', '<pre>import random\ndef fun(N):\n    counter=0\n    for i in range(N):\n        counter =random.randint(1,10)\n    print(counter)</pre>', 'O(1)', 'O(n^2)', 'O(nlog n)', 'O(n)', 'O(n)'),
('CA/240309/320', 'MOC', 'All', 'Data Structure', 26, 'What is the output of program?', '<pre>#include<iostream>\n \nusing namespace std;\nclass P {\npublic:\n   void print()\n   { cout <<\" Inside P::\"; }\n};\n \nclass Q : public P {\npublic:\n   void print()\n   { cout <<\" Inside Q\"; }\n};\n \nclass R: public Q {\n};\n \nint main(void)\n{\n  R r;\n \n  r.print();\n  return 0;\n}</pre>', 'Inside P', 'Inside Q', 'Both', 'None', 'Inside Q'),
('CA/240309/320', 'MOC', 'All', 'Data Structure', 26, 'What is the time complexity of the following code?', '<pre>import random\ndef fun(N):\n    counter=0\n    for i in range(N):\n        counter =random.randint(1,10)\n    print(counter)</pre>', 'O(1)', 'O(n^2)', 'O(nlog n)', 'O(n)', 'O(n)'),
('CA/240309/320', 'MOC', 'All', 'Data Structure', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240309/320', 'MOC', 'All', 'Data Structure', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240309/320', 'MOC', 'All', 'Data Structure', 98, 'What is the time complexity of the following code/?', 'for i in range/(matrix/_cols/)/: \n        waterSlope/(pacificMatrix/, matrix/, /0/, i/) \n        waterSlope/(atlanticMatrix/, matrix/, matrix/_rows/-/1/, i/) \n      \n    for i in range/(matrix/_rows/)/: \n        waterSlope/(pacificMatrix/, matrix/, i/, /0/) \n        waterSlope/(atlanticMatrix/, matrix/, i/, matrix/_cols/-/1/) \n      \n    Count = /0\n      \n    for i in range/(matrix/_rows/)/: \n        for j in range/(matrix/_cols/)/: \n            if pacificMatrix[i][j] and atlanticMatrix[i][j]/: \n                Count / = /1\n      \n    return Count ', 'O///(n///^///3///)', 'O///(nm///)', 'O///(n///^///2///)', 'O///(n///)', 'O/(nm/)'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 7, 'How many times the following loop will execute?', '<pre>for i in range(1, 5, -1):\n        print(\"hello\")</pre>', '3', '5', '4', 'infinite', '4'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 9, 'Dictionary in python is', '<pre></pre>', 'Numeric data type', 'Sequence data type', 'mapping data type', 'unknown data type', 'mapping data type'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 39, 'Who is the father of C language?', '<pre></pre>', 'Steve Jobs', 'James Gosling', 'Rasmus Lerdorf', 'Dennis Ritchie', 'Dennis Ritchie'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 40, 'Which of the following is true for variable names in C?', '<pre></pre>', 'They can contain alphanumeric characters as well as special characters', 'Variable names cannot start with a digit', 'It is not an error to declare a variable to be one of the keywords(like goto, static)', 'Variable can be of any length', 'Variable names cannot start with a digit'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 41, 'The full form of BCPL is', '<pre></pre>', 'Basic Combined Programming Language', 'Basic C Programming Language', 'Beginners C Programming Language', 'Basic Control Programmi9ng Language', 'Basic Combined Programming Language'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 60, 'Which data type can not be used in switch case', '<pre></pre>', 'double', 'char', 'int', 'float', 'float'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 64, 'fgetc, getc, getchar are all declared in', '<pre></pre>', 'stdio.h', 'stdarg.h', 'ctype.h', 'conio.h', 'stdio.h'),
('CA/240310/410', 'MOCK', 'Easy', 'Basic Programming in C', 65, 'Array index start at', '<pre></pre>', '1', '0', 'User defined', 'None of the mentioned', '0'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 7, 'How many times the following loop will execute?', '<pre>for i in range(1, 5, -1):\n        print(\"hello\")</pre>', '3', '5', '4', 'infinite', '4'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 9, 'Dictionary in python is', '<pre></pre>', 'Numeric data type', 'Sequence data type', 'mapping data type', 'unknown data type', 'mapping data type'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 39, 'Who is the father of C language?', '<pre></pre>', 'Steve Jobs', 'James Gosling', 'Rasmus Lerdorf', 'Dennis Ritchie', 'Dennis Ritchie'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 40, 'Which of the following is true for variable names in C?', '<pre></pre>', 'They can contain alphanumeric characters as well as special characters', 'Variable names cannot start with a digit', 'It is not an error to declare a variable to be one of the keywords(like goto, static)', 'Variable can be of any length', 'Variable names cannot start with a digit'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 41, 'The full form of BCPL is', '<pre></pre>', 'Basic Combined Programming Language', 'Basic C Programming Language', 'Beginners C Programming Language', 'Basic Control Programmi9ng Language', 'Basic Combined Programming Language'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 60, 'Which data type can not be used in switch case', '<pre></pre>', 'double', 'char', 'int', 'float', 'float'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 64, 'fgetc, getc, getchar are all declared in', '<pre></pre>', 'stdio.h', 'stdarg.h', 'ctype.h', 'conio.h', 'stdio.h'),
('CA/240311/510', 'MOCK', 'Easy', 'Basic Programming in C', 65, 'Array index start at', '<pre></pre>', '1', '0', 'User defined', 'None of the mentioned', '0'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 8, 'What will be the output of the following code?', '<pre>for i in 5:\n     print(i)</pre>', 'code will print the value from 1 to 5', 'code will print the value 5 for 5 times', 'Code will produce an error', 'code will continue for infinite times', 'Code will produce an error'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 13, 'what will be the output of the following programming code?', '<pre>L=[1,2,3,4,5]\nprint(L[-2:-4])</pre>', '[4,3,2]', '[2,3,4]', '[4,3]', '[ ]', '[ ]'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 14, 'What will be the output of the following code sinppet?', '<pre>x=7\nif(x=5):\n    print(\"hello\")\nelse:\n    print(\"hi\")</pre>', 'hello', 'hi', 'error in code', 'can not be predicted', 'hello'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 47, 'What will happen if the following C code is executed?', '<pre>#include <stdio.h>\n    int main()\n    {\n        int main = 5;\n        printf(\"%d\", main);\n        return 0;\n    }</pre>', 'It will cause a compile-time error', 'It will run without any error and prints 5', 'It will cause a run-time error', 'It will experience infinite looping', 'It will run without any error and prints 5'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 48, 'What will be the output of the following C code?', '<pre>#include  <stdio.h>\n    int main()\n    {\n       char chVar;\n       chVar = 128;\n       printf(\"%d\n\", chVar);\n       return 0;\n    }</pre>', '-128', '128', 'Depends on the compiler', 'None of the mentioned', '-128'),
('CA/240311/510', 'MOCK', 'Hard', 'Basic Programming in C', 55, 'Which of the following function is used to find the last occurrence of a character in a string?', '<pre></pre>', 'strstr()', 'laststr()', 'strrchr()', 'strnstr()', 'strrchr()'),
('CA/240311/510', 'MOCK', 'Hard', 'Data Structure', 96, 'What will be the output of the following code segment/?', 'def findMinDiff/(arr/, n/, m/)/:\n\n    if /(m==/0 or n==/0/)/:\n        return /0\n \n    arr/.sort/(/)\n \n    if /(n < m/)/:\n        return /-/1\n \n    min/_diff = arr[n/-/1] /- arr[/0]\n    for i in range/(len/(arr/) /- m /  /1/)/:\n        min/_diff = min/(min/_diff /,  \n                       arr[i /  m /- /1] /- arr[i]/)    \n         \n    return min/_diff\n \n/# Driver Code\nif /_/_name/_/_ == \"/_/_main/_/_\"/:\n    arr = [/1/2/, /4/, /7/, /9/, /2/, /2/3/, /2/5/, /4/1/,\n           /3/0/, /4/0/, /2/8/, /4/2/, /3/0/, /4/4/, /4/8/, \n           /4/3/, /5/0]\n \n    /# Number of students\n    m = /7\n    n = len/(arr/)\n    print/(\"Minimum difference is\"/,  findMinDiff/(arr/, n/, m/)/)\n', '///2', '///6', '///8', '///1///0', '/1/0'),
('CA/240311/510', 'MOCK', 'Hard', 'Data Structure', 98, 'What is the time complexity of the following code/?', 'for i in range/(matrix/_cols/)/: \n        waterSlope/(pacificMatrix/, matrix/, /0/, i/) \n        waterSlope/(atlanticMatrix/, matrix/, matrix/_rows/-/1/, i/) \n      \n    for i in range/(matrix/_rows/)/: \n        waterSlope/(pacificMatrix/, matrix/, i/, /0/) \n        waterSlope/(atlanticMatrix/, matrix/, i/, matrix/_cols/-/1/) \n      \n    Count = /0\n      \n    for i in range/(matrix/_rows/)/: \n        for j in range/(matrix/_cols/)/: \n            if pacificMatrix[i][j] and atlanticMatrix[i][j]/: \n                Count / = /1\n      \n    return Count ', 'O///(n///^///3///)', 'O///(nm///)', 'O///(n///^///2///)', 'O///(n///)', 'O/(nm/)'),
('CA/240311/510', 'MOCK', 'Hard', 'Data Structure', 103, 'Output of the following code/?', 'main/(/)/{\n  int a = /1/0/, b/, c/;\n  b  = a/ / /;\n  c = a/;\n  cout << a << %u201C %u201C <<b <<%u201D %u201C<< c << endl/;\n/}', '///1///0 ///1///1 ///1///1', '///1///1 ///1///1 ///1///1', '///1///1 ///1///0 ///1///1', 'Error', '/1/1 /1/0 /1/1'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 26, 'What is the output of program?', '<pre>#include<iostream>\n \nusing namespace std;\nclass P {\npublic:\n   void print()\n   { cout <<\" Inside P::\"; }\n};\n \nclass Q : public P {\npublic:\n   void print()\n   { cout <<\" Inside Q\"; }\n};\n \nclass R: public Q {\n};\n \nint main(void)\n{\n  R r;\n \n  r.print();\n  return 0;\n}</pre>', 'Inside P', 'Inside Q', 'Both', 'None', 'Inside Q'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 26, 'What is the time complexity of the following code?', '<pre>import random\ndef fun(N):\n    counter=0\n    for i in range(N):\n        counter =random.randint(1,10)\n    print(counter)</pre>', 'O(1)', 'O(n^2)', 'O(nlog n)', 'O(n)', 'O(n)'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 49, 'What will be the output of the following code segment?', '<pre>#include <stdio.h>\nint main() \n{\n\n  int i = 2, * j;\n  j = & i;\n  printf(\"%d\", i ** j * i   * j);\n\n  return 0;\n}</pre>', '2', '6', '8', '10', '10'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 26, 'What is the output of program?', '<pre>#include<iostream>\n \nusing namespace std;\nclass P {\npublic:\n   void print()\n   { cout <<\" Inside P::\"; }\n};\n \nclass Q : public P {\npublic:\n   void print()\n   { cout <<\" Inside Q\"; }\n};\n \nclass R: public Q {\n};\n \nint main(void)\n{\n  R r;\n \n  r.print();\n  return 0;\n}</pre>', 'Inside P', 'Inside Q', 'Both', 'None', 'Inside Q'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 26, 'What is the time complexity of the following code?', '<pre>import random\ndef fun(N):\n    counter=0\n    for i in range(N):\n        counter =random.randint(1,10)\n    print(counter)</pre>', 'O(1)', 'O(n^2)', 'O(nlog n)', 'O(n)', 'O(n)'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240311/510', 'MOCK', 'Medium', 'Data Structure', 49, 'What will be the output of the following code segment?', '<pre>#include <stdio.h>\nint main() \n{\n\n  int i = 2, * j;\n  j = & i;\n  printf(\"%d\", i ** j * i   * j);\n\n  return 0;\n}</pre>', '2', '6', '8', '10', '10'),
('CA/240312/620', 'MOCK', 'Easy', 'Python', 2, 'Which of the following is true about Python language?', '<pre></pre>', 'Python is interpreted language', 'Python is dynamic programming language', 'Python is cross platform language', 'all of the above', 'all of the above'),
('CA/240312/620', 'MOCK', 'Easy', 'Python', 18, 'What is the order of precedence in python?', '<pre></pre>', 'Exponential, Parentheses, Multiplication, Division, Addition, Subtraction', 'Exponential, Parentheses, Division, Multiplication, Addition, Subtraction', 'Parentheses, Exponential, Multiplication, Division, Subtraction, Addition', 'Parentheses, Exponential, Multiplication, Division, Addition, Subtraction', 'Parentheses, Exponential, Multiplication, Division, Addition, Subtraction'),
('CA/240312/620', 'MOCK', 'Easy', 'Python', 24, 'Which of the following can not be used as a \"key\" in dictionary?', '<pre></pre>', 'int', 'string', 'list', 'tuple', 'list'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 1, 'The default return type of input() is', '<pre></pre>', 'string', 'int', 'float', 'list', 'string'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 3, 'Which of the following is not true with respect to Python language?', '<pre></pre>', 'String is immutable', 'String can be nested', 'List can be nested', 'List is mutable', 'String can be nested'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 6, 'split() in Python returns', '<pre></pre>', 'A list object', 'A string object', 'A tuple object', 'can not be determined', 'A list object'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 10, 'What will be the output of the following code snippet?', '<pre>p=2\nfor i in range(p**2, p, -1):\n        print(p, end=\"  \")</pre>', '2   2', '4   4', '2   4', '4   2', '2   2'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 11, 'Write the output of the following code snippet.', '<pre>print(5>4 or hello)</pre>', 'False', 'True', 'Error', 'hello', 'True'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 12, 'What will be the output of the following code segment?', '<pre>print(5>4 and len(\"hello\"))</pre>', 'Error', 'True', '5', 'hello', '5'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 1, 'The default return type of input() is', ' <pre>undefined</pre>', 'string', 'int', 'float', 'list', 'string'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 19, 'What does pip stand for with respect to python?', '<pre></pre>', 'Package Installer Program', 'Program Installer Package', 'Preferred Installer Program', 'Python Install Program', 'Preferred Installer Program'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 21, 'What will be the output of the following program code?', '<pre>x=46.236\nprint(\"%.2f\"%x)</pre>', '46.236', '46.23', '46.00', '46.24', '46.24'),
('CA/240312/620', 'MOCK', 'Medium', 'Python', 25, 'Which of the following is the correct order of the name resolution in python?', '<pre></pre>', 'Local  Enclosing   Global  Built-in', 'Enclosing  Global  Built-in  Local', 'Local  Global  Built-in  Enclosing', 'Local  Enclosing  Built-in  Global', 'Local  Enclosing   Global  Built-in'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 26, 'What is the output of program?', '<pre>#include<iostream>\n \nusing namespace std;\nclass P {\npublic:\n   void print()\n   { cout <<\" Inside P::\"; }\n};\n \nclass Q : public P {\npublic:\n   void print()\n   { cout <<\" Inside Q\"; }\n};\n \nclass R: public Q {\n};\n \nint main(void)\n{\n  R r;\n \n  r.print();\n  return 0;\n}</pre>', 'Inside P', 'Inside Q', 'Both', 'None', 'Inside Q'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 26, 'What is the time complexity of the following code?', '<pre>import random\ndef fun(N):\n    counter=0\n    for i in range(N):\n        counter =random.randint(1,10)\n    print(counter)</pre>', 'O(1)', 'O(n^2)', 'O(nlog n)', 'O(n)', 'O(n)'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 49, 'What will be the output of the following code segment?', '<pre>#include <stdio.h>\nint main() \n{\n\n  int i = 2, * j;\n  j = & i;\n  printf(\"%d\", i ** j * i   * j);\n\n  return 0;\n}</pre>', '2', '6', '8', '10', '10'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 107, 'Choose the output.', '#include <iostream>\n#include <string>\nusing namespace std;\nclass A{\n	mutable int a;\npublic:\n	A(){\n		cout<<\"Default constructor called\n\";\n	}\n	A(const A& a){\n		cout<<\"Copy Constructor called\n\";\n	}\n};\nint main(int argc, char const *argv[])\n{\n	A obj;\n	A a1 = obj;\n	A a2(obj);\n}', 'Only  one Default constructor called', 'One Default and one copy constructor called', 'Only one copy constructor called', 'Two copy constructor and one default constructor called', 'Two copy constructor and one default constructor called'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 107, 'What will be the output if inputted value is 65?', 'int main()\n{\n int n;\nscanf(\"%d\",&n);\nprintf(\"%c\",n);\nreturn 0;\n}', 'A', 'a', 'B', 'b', 'a'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 107, 'What is the best case for linear search?', '', 'O(nlogn)', 'O(1)', 'O(n)', 'O(logn)', 'O(1)'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 105, 'Choose the recursive formula for the Fibonacci series.(n>=1)', '', 'F(n) = F(n 1)   F(n 2)', 'F(n) = F(n)   F(n 1)', 'F(n) = F(n-1) â€“ F(n-2)', 'F(n) = F(n-1)   F(n-2)', 'F(n) = F(n-1)   F(n-2)'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 107, 'What will be the output if inputted value is 65?', ' <pre>int main()\n{\n int n;\nscanf(\"%d\",&amp;n);\nprintf(\"%c\",n);\nreturn 0;\n}</pre>', 'A', 'a', 'B', 'b', 'A'),
('CA/240312/620', 'MOCK', 'Medium', 'Data Structure', 107, 'Find the pivot element from the given input using median-of-three partitioning method. 8, 1, 4, 9, 6, 3, 5, 2, 7, 0.', '', '8', '9', '7', '6', '6'),
('CA/240312/620', 'MOCK', 'Hard', 'Basic Programming in C', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240312/620', 'MOCK', 'Hard', 'Basic Programming in C', 47, 'What will happen if the following C code is executed?', '<pre>#include <stdio.h>\n    int main()\n    {\n        int main = 5;\n        printf(\"%d\", main);\n        return 0;\n    }</pre>', 'It will cause a compile-time error', 'It will run without any error and prints 5', 'It will cause a run-time error', 'It will experience infinite looping', 'It will run without any error and prints 5'),
('CA/240312/620', 'MOCK', 'Hard', 'Basic Programming in C', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240312/620', 'MOCK', 'Hard', 'Basic Programming in C', 55, 'Which of the following function is used to find the last occurrence of a character in a string?', '<pre></pre>', 'strstr()', 'laststr()', 'strrchr()', 'strnstr()', 'strrchr()'),
('CA/240312/620', 'MOCK', 'Hard', 'Data Structure', 103, 'Output of the following code/?', 'main/(/)/{\n  int a = /1/0/, b/, c/;\n  b  = a/ / /;\n  c = a/;\n  cout << a << %u201C %u201C <<b <<%u201D %u201C<< c << endl/;\n/}', '///1///0 ///1///1 ///1///1', '///1///1 ///1///1 ///1///1', '///1///1 ///1///0 ///1///1', 'Error', '/1/1 /1/0 /1/1'),
('CA/240312/620', 'MOCK', 'Hard', 'Data Structure', 103, 'Which among the following is the best cut-off range to perform insertion sort within a quick sort?', '', 'N=0-5', 'N=5-20', 'N=20-30', 'N>30', 'N=5-20'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 7, 'How many times the following loop will execute?', '<pre>for i in range(1, 5, -1):\n        print(\"hello\")</pre>', '3', '5', '4', 'infinite', '4'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 9, 'Dictionary in python is', '<pre></pre>', 'Numeric data type', 'Sequence data type', 'mapping data type', 'unknown data type', 'mapping data type'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 39, 'Who is the father of C language?', '<pre></pre>', 'Steve Jobs', 'James Gosling', 'Rasmus Lerdorf', 'Dennis Ritchie', 'Dennis Ritchie'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 40, 'Which of the following is true for variable names in C?', '<pre></pre>', 'They can contain alphanumeric characters as well as special characters', 'Variable names cannot start with a digit', 'It is not an error to declare a variable to be one of the keywords(like goto, static)', 'Variable can be of any length', 'Variable names cannot start with a digit'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 41, 'The full form of BCPL is', '<pre></pre>', 'Basic Combined Programming Language', 'Basic C Programming Language', 'Beginners C Programming Language', 'Basic Control Programmi9ng Language', 'Basic Combined Programming Language'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 60, 'Which data type can not be used in switch case', '<pre></pre>', 'double', 'char', 'int', 'float', 'float'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 64, 'fgetc, getc, getchar are all declared in', '<pre></pre>', 'stdio.h', 'stdarg.h', 'ctype.h', 'conio.h', 'stdio.h'),
('CA/240312/710', 'MOCK', 'Easy', 'Basic Programming in C', 65, 'Array index start at', '<pre></pre>', '1', '0', 'User defined', 'None of the mentioned', '0'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 8, 'What will be the output of the following code?', '<pre>for i in 5:\n     print(i)</pre>', 'code will print the value from 1 to 5', 'code will print the value 5 for 5 times', 'Code will produce an error', 'code will continue for infinite times', 'Code will produce an error'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 13, 'what will be the output of the following programming code?', '<pre>L=[1,2,3,4,5]\nprint(L[-2:-4])</pre>', '[4,3,2]', '[2,3,4]', '[4,3]', '[ ]', '[ ]'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 14, 'What will be the output of the following code sinppet?', '<pre>x=7\nif(x=5):\n    print(\"hello\")\nelse:\n    print(\"hi\")</pre>', 'hello', 'hi', 'error in code', 'can not be predicted', 'hello'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 46, 'What will be the output of the following program code?', '<pre>#include <stdio.h>\nint main() \n{\n    int x;\n    x=printf(\"Hello World\");\n    printf(\"  %d\", x);\n    return 0;\n}</pre>', 'Hello World 2', 'Hello World 11', '2', 'Error', 'Hello World 11'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 47, 'What will happen if the following C code is executed?', '<pre>#include <stdio.h>\n    int main()\n    {\n        int main = 5;\n        printf(\"%d\", main);\n        return 0;\n    }</pre>', 'It will cause a compile-time error', 'It will run without any error and prints 5', 'It will cause a run-time error', 'It will experience infinite looping', 'It will run without any error and prints 5'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 46, 'What will be the output of the following code segment ?', '<pre>void fn() \n{\n int a = 10;\n static int b = 20;\n printf(\"a = %d b = %d\n\",   a,   b);\n} \n\nint main() \n{\n fn();\n fn();\n return 0;\n}</pre>', 'a = 10 b = 20 and a=11 b=21', 'a = 11 b = 21  and   a = 11 b = 22', 'a = 11 b = 21  and   a = 12 b = 22', 'a = 10 b = 20 and a=10 b=22', 'a = 11 b = 21  and   a = 11 b = 22'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 48, 'What will be the output of the following C code?', '<pre>#include  <stdio.h>\n    int main()\n    {\n       char chVar;\n       chVar = 128;\n       printf(\"%d\n\", chVar);\n       return 0;\n    }</pre>', '-128', '128', 'Depends on the compiler', 'None of the mentioned', '-128'),
('CA/240312/710', 'MOCK', 'Hard', 'Basic Programming in C', 55, 'Which of the following function is used to find the last occurrence of a character in a string?', '<pre></pre>', 'strstr()', 'laststr()', 'strrchr()', 'strnstr()', 'strrchr()'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 5, 'What will be the output of the following code segment with respect to python?', '<pre>print(2**3**3)</pre>', '512', '216', '81', '18', '512'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 17, 'What is the output of the code?', '<pre>print(type(\"12.45\"))</pre>', 'folat', 'string', 'int', 'can not be determined', 'string'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 44, 'Which of the following return-type cannot be used for a function in C?', '<pre></pre>', 'char *', 'struct', 'void', 'none of the mentioned', 'none of the mentioned'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 45, 'calloc() is a predefined function under which header file?', '<pre></pre>', 'stdlib.h', 'ctype.h', 'stdio.h', 'stdargh.h', 'stdlib.h'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 53, 'What will be the final value of v in the following C code?', '<pre>#include <stdio.h>\n    void main()\n    {\n        int v = 5 * 9 / 3   9;\n        \n    }</pre>', 'Depends on compiler', '3.75', '3', '24', '24'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 54, 'What will be the output of the following C code ?', '<pre>#include <stdio.h>\n   void main()\n    {\n        int d, a = 4, b = 5;\n        d =  a       b;\n        printf(\"%d %d %d\", d, a, b);\n    }</pre>', '6 5 10', '10 5 6', '5 10 6', 'Error', '10 5 6'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 57, 'What will be the output of the following C code?', '<pre>#include <stdio.h>\n#include <string.h>\n   void main()\n    {\n        int x;\n        x=strcmp(\"WORLD\", \"world\");\n        printf(\"%d\",x);\n    }</pre>', '0', '1', '-1', 'Syntax Error', '-1'),
('CA/240312/710', 'MOCK', 'Medium', 'Basic Programming in C', 66, 'Comment on the statement:  O(N)(linear time) is better than O(1) constant time.', '<pre></pre>', 'True', 'False', 'It will depend on Compiler used', 'It can not be compared', 'False');

-- --------------------------------------------------------

--
-- Table structure for table `tab_testcat`
--

CREATE TABLE `tab_testcat` (
  `TC_ID` int(11) NOT NULL,
  `TC_NAME` varchar(500) NOT NULL,
  `Description` varchar(1000) NOT NULL,
  `put_date` varchar(30) NOT NULL,
  `put_time` varchar(30) NOT NULL,
  `v_type` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tab_testcat`
--

INSERT INTO `tab_testcat` (`TC_ID`, `TC_NAME`, `Description`, `put_date`, `put_time`, `v_type`) VALUES
(1, 'Python', '', '05/03/2024', '10:51:31 AM', 'v'),
(2, 'MOCK', 'coderash', '05/03/2024', '11:02:35 AM', 'v');

-- --------------------------------------------------------

--
-- Table structure for table `tab_test_id`
--

CREATE TABLE `tab_test_id` (
  `E_id` int(100) NOT NULL,
  `Q_qty` int(5) NOT NULL,
  `Duration` int(5) NOT NULL,
  `Category` varchar(20) NOT NULL,
  `No_stu` int(5) NOT NULL,
  `E_date` varchar(20) NOT NULL,
  `E_time` varchar(30) NOT NULL,
  `v_type` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tab_userprof`
--

CREATE TABLE `tab_userprof` (
  `user_id` varchar(10) NOT NULL,
  `name` varchar(20) NOT NULL,
  `dept` varchar(30) NOT NULL,
  `admission_year` varchar(10) NOT NULL,
  `classroll` varchar(10) NOT NULL,
  `uniroll` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(100) NOT NULL,
  `alt_phone` varchar(10) DEFAULT NULL,
  `photo` varchar(100) DEFAULT NULL,
  `user_type` varchar(10) NOT NULL,
  `v_lock` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tab_userprof`
--

INSERT INTO `tab_userprof` (`user_id`, `name`, `dept`, `admission_year`, `classroll`, `uniroll`, `email`, `pass`, `alt_phone`, `photo`, `user_type`, `v_lock`) VALUES
('1', 'Indrajit', '', '', '', '', 'imindramc@gmail.com', 'a', '', 'ip.jpg', 'admin', 'v'),
('10', 'RUDRA NASKAR', 'BCA', '2023', '23BCA066', '29442723064', 'rudranaskar66@gmail.com', 'WB96E0356', '', '', 'student', 'v'),
('100', 'Bedatree Karmakar', 'MCA', '2023', '23MCA008', '14871023007', 'bedatree.karmakar.fiem.mca23@teamfuture.in', 'Bedatree@425', '', '', 'student', 'v'),
('101', 'Shubham Nath', 'MCA', '2023', '23MCA020', '14871023022', 'shubham.nath.fiem.mca23@teamfuture.in', 'shubham12345', '', '', 'student', 'v'),
('102', 'Debashreta Bose', 'BCA', '2022', '22BCA015', '29401222076', 'debashreta.bose.fiem.bca22@teamfuture.in', 'jiyajio@2003', '', '', 'student', 'v'),
('103', 'BAPI SAREN', 'BCA', '2022', '22BCA072', '29401222003', 'bapi.saren.fiem.bca22@teamfeture.in', 'Bapi@1234', '', '', 'student', 'v'),
('104', 'SAHELI GAYEN', 'MCA', '2023', '23MCA050', '14871023050', 'saheli.gayen.fiem.mca23@teamfuture.in', 'Saheli@2002', '', '', 'student', 'v'),
('105', 'Sohom Banerjee', 'MCA', '2023', '23MCA029', '14871023052', 'sohom.banerjee.fiem.mca23@teamfuture.in', '292002', '', '', 'student', 'v'),
('106', 'BAPI SAREN', 'BCA', '2022', '22BCA072', '29401222003', 'bapi.saren.fiem.bca22@teamfuture.in', '1234567', '', '', 'student', 'v'),
('107', 'Priyansu Roy Chowdhu', 'MCA', '2023', '57', '14871023046', 'priyansu.roy.chowdhury.fiem.mca23@teamfuture.in', 'Priyansu@2402', '', '', 'student', 'v'),
('108', 'Rajdeep Dey', 'BCA', '2023', '23BCA057', '29442723057', 'deyrajdeep201@gmail.com', '30122004', '', '', 'student', 'v'),
('109', 'MD AKRAM', 'MCA', '2023', '23MCA059', '14871023042', 'md.akram.fiem.mca23@teamfuture.in', 'karma@55444582', '', '', 'student', 'v'),
('11', 'SAYAN MONDAL', 'BCA', '2023', '23BCA064', '29442723074', 'sayanmondal5124@gmail.com', 'Sayan2419Q', '', '', 'student', 'v'),
('110', 'Monalisha Ghosh', 'CA', '2020', '5492', '5492', 'monalisha.ghosh@teamfuture.in', 'babi1984', '', '', 'teacher', 'v'),
('111', 'Anirban Roy', 'BCA', '2022', '22BCA004', '29401222033', 'anirban.roy.fiem.bca22@teamfuture.in', 'po#4jq$A7o$60*R', '9123306126', '', 'student', 'v'),
('112', 'SRIJANI NGHOSH', 'BCA', '2022', '22BCA23', '29401222015', 'srijanighosh273@gmail.com', 'srijani0317', '7439137769', NULL, 'student', 'v'),
('113', 'PIEU DAS', 'BCA', '2022', '22BCA024', '29401222042', 'pieu.das.fiem.bca22@teamfuture.in', '#pieu', '8100494469', NULL, 'student', 'v'),
('114', 'Sayak Saha', 'MCA', '2023', '23MCA007', '14871023017', 'sayak.saha.fiem.mca23@teamfuture.in', 'Sayak@123', NULL, NULL, 'student', 'v'),
('115', 'Smarak', 'BCA', '2022', '22BCA011', '29401222037', 'smarak.halder.fiem.bca22@teamfuture.in', '5102003ABC#', NULL, NULL, 'student', 'v'),
('12', 'Soham Das', 'BCA', '2023', '23BCA044', '29442723078', 'sohamd824@gmail.com', 'soham2005', '', '', 'student', 'v'),
('13', 'Arijit Sardar', 'BCA', '2023', '23BCA109', '29442723011', 'aridar1266@gmail.com', '@Arijit', '', '', 'student', 'v'),
('14', 'Roni Das', 'BCA', '2023', '23BCA096', '29442723061', 'roni248b@gmail.com', 'retasna01', '', '', 'student', 'v'),
('15', 'Mainak Kahali', 'BCA', '2023', '23BCA005', '29442723040', 'mainakkahali7@gmail.com', 'mainak_future', '', '', 'student', 'v'),
('16', 'SANDIP DUTTA', 'BCA', '2023', '23BCA068', '29442723069', 'sandipdutta41862@gmail.com', 'SANDIP2004@', '', '', 'student', 'v'),
('17', 'Prerona Saha', 'BCA', '2023', '23BCA069', '29442723049', 'sahaguria107@gmail.com', 'preronasaha01', '', '', 'student', 'v'),
('18', 'Arman Khan', 'BCA', '2023', '23BCA055', '29442723014', 'khaanarman06@gmail.com', 'arman3789', '', '', 'student', 'v'),
('19', 'Dipanita Das', 'BCA', '2023', '23BCA070', '29442723028', 'dipanitadas41@gmail.com', 'd#ipa123', '', '', 'student', 'v'),
('2', 'Saikat Banerjee', 'CA', '2022', '294', '294', 'saikat.banerjee@teamfuture.in', '123456', '', '1709189307Saikat.jpg', 'teacher', 'v'),
('20', 'DIBYASREE MANDAL', 'BCA', '2023', '23BCA104', '29442723027', 'tinnimandal666@gmail.com', 'tinni2005', '', '', 'student', 'v'),
('21', 'Brishti Bag', 'BCA', '2023', '23BCA059', '29442723020', 'rupamita04@gmail.com', 'tvd@2004', '', '', 'student', 'v'),
('22', 'SOUNAK DUTTA', 'BCA', '2023', '23BCA020', '29442723085', 'duttasounak2004@gmail.com', 'Sounak@2004', '', '', 'student', 'v'),
('23', 'Debartha Sarkar', 'BCA', '2023', '23BCA076', '29442723024', 'debarthasarkar214@gmail.com', 'debani@future', '', '', 'student', 'v'),
('24', 'Rahul pramanick', 'BCA', '2023', '23BCA067', '29442723054', 'rpramanick457@gmail.com', 'rahul.fiem.com', '', '', 'student', 'v'),
('25', 'supriti maity', 'BCA', '2023', '23BCA082', '29442723095', 'maitysupriti75@gmail.com', 'supriti9876', '', '', 'student', 'v'),
('26', 'RIMA SEN', 'BCA', '2023', '23BCA025', '29442723059', 'sen093989@gmail.com', 'rima2005', '', '', 'student', 'v'),
('27', 'Soumyak Bhattacharya', 'BCA', '2023', '23BCA031', '29442723084', 'soumyakbhattacharya@gmail.com', '@Soumyak17', '', '', 'student', 'v'),
('28', 'Arghadip Nandi', 'BCA', '2023', '23BCA071', '29442723009', 'arghadipnandi319@gmail.com', '2@rghadip5', '', '', 'student', 'v'),
('29', 'Susmita Halder', 'BCA', '2022-23', '22BCA036', '29401222048', 'susmita.halder.fiem.bca22@teamfuture.in', 'Soma2004', '', '', 'student', 'v'),
('3', 'SUBHASHIS ADHIKARI', 'CA', '2015', '5406', '5406', 'subhashis.adhikari@teamfuture.in', 'mycoderush', '', '', 'teacher', 'v'),
('30', 'Eshita Dutta', 'BCA', '2022', '22BCA050', '29401222053', 'eshita.dutta.fiem.bca22@teamfuture.in', 'Eshita2', '', '', 'student', 'v'),
('31', 'Madhushree Banerjee', 'BCA', '2022', '22BCA014', '29401222038', 'madhushree.banerjee.fiem.bca22@teamfuture.in', 'codechef456@', '', '', 'student', 'v'),
('32', 'Ritusree Paul', 'BCA', '2022', '22BCA029', '29401222081', 'ritusree.paul.fiem.bca22@teamfuture.in', 'Ritu@121', '', '', 'student', 'v'),
('33', 'Jaydip Chatterjee', 'BCA', '2023', '23BCA105', '29442723033', 'jaydipchatterjee02@gmail.com', 'jaydipchatterjee02', '', '', 'student', 'v'),
('34', 'Sk Aman', 'BCA', '2022', '22BCA075', '29401222071', 'sk.aman.fiem.bca22@teamfuture.in', 'Aman@123', '', '', 'student', 'v'),
('35', 'Disha Rani Baidya', 'BCA', '2022', '22BCA056', '29401222061', 'disha.rani.baidya.fiem.bca.22@teamfuture.in', '810048', '', '', 'student', 'v'),
('36', 'Saptarsi Das', 'BCA', '2022', '22BCA053', '29401222059', 'saptarsi.das.fiem.bca22@teamfuture.in', 'Ranudas20032004', '', '', 'student', 'v'),
('37', 'Priyasa Mondal', 'BCA', '2022', '22BCA068', '29401222067', 'priyasamondal2003@gmail.com', '2003manu0', '', '', 'student', 'v'),
('38', 'Neha srivastav', 'BCA', '2022', '22BCA057', '29401222062', 'neha.srivastav.fiem.bca22@teamfuture.in', 'Nwha@123', '', '', 'student', 'v'),
('39', 'Niteesh kumar', 'BCA', '2022', '22BCA018', '29401222039', 'niteesh.kumar.fiem.bca22@teamfuture.in', 'Niteesh151515', '', '', 'student', 'v'),
('4', 'Kushal Roy', 'CA', '2024', '7552', '7552', 'kushal.kumar.roy@teamfuture.in', 'bcaca1', '', '', 'teacher', 'v'),
('40', 'Sagnik Mondal', 'BCA', '2022', '22BCA034', '29401222046', 'sagnik.mondal.fiem.bca22@teamfuture.in', 'sagnikbca22', '', '', 'student', 'v'),
('41', 'Sayak Paul', 'BCA', '2022', '22BCA062', '29401222086', 'sayak.paul.fiem.bca22@teamfuture.in', 'monster8877', '', '', 'student', 'v'),
('42', 'Sayak Paul', 'BCA', '2022', '22BCA062', '29401222086', 'sayak.paul.fiem.bca22@teamfuture.in', 'monster8877', '', '', 'student', 'v'),
('43', 'Anubhab Bhowmick', 'BCA', '2022', '22BCA019', '29401222040', 'anubhab.bhowmick.fiem.bca22@teamfuture.in', '20018Anubhab', '', '', 'student', 'v'),
('44', 'Abijit Safui', 'BCA', '2022', '22BCA094', '29401222094', 'avijit.safui.fiem.bca22@teamfuture.in', 'Sol56dert', '', '', 'student', 'v'),
('45', 'Kaustava De', 'BCA', '2023', '23BCA101', '29442723036', 'kaustavde83@gmail.com', 'kaustavde83', '', '', 'student', 'v'),
('46', 'Dipan Banerjee', 'BCA', '2023', '23BCA033', '29401222020', 'dipanb161@gmail.com', 'puja6289529990', '', '', 'student', 'v'),
('47', 'Anirban Mondal', 'BCA', '2022', '22BCA052', '29401222058', 'Anid2547@gmail.com', 'Ani07062004', '', '', 'student', 'v'),
('48', 'Susmita Mondal', 'BCA', '2022', '22BCA017', '29401222044', 'susmita.mondal.fiem.bca22@teamfuture.in', 'susmitafiem', '', '', 'student', 'v'),
('49', 'Debanjan Panda', 'BCA', '2022', '22BCA077', '29401222016', 'debanjan.panda.fiem.bca22@teamfuture.in', 'DEBANJAN@TEAMFUTURE', '', '', 'student', 'v'),
('5', 'Shreyasi Bhattachary', 'CA', '2020', '148', '148', 'shreyasi.bhattacharya@teamfuture.in', 'shreyasi', '', '', 'teacher', 'v'),
('50', 'SAHIDUR RAHMAN MONDA', 'BCA', '2022', '22BCA111', '29401222021', 'sahidur.rahman.mondal.fiem.bca22@teamfuture.in', 'root@sahidur', '', '', 'student', 'v'),
('51', 'SOHAM CHAKRABORTY', 'BCA', '2022', '22BCA073', '29401222001', 'soham.ckakraborty.fiem.bca22@teamfuture.in', 'strangerthings', '', '', 'student', 'v'),
('52', 'Sampriti Chakraborty', 'BCA', '2022', '22BCA039', '29401222049', 'sampriti.chakraborty.fiem.bca22@teamfuture.in', '98769876', '', '', 'student', 'v'),
('53', 'Debanjan Panda', 'BCA', '2022', '22BCA077', '29401222016', 'debanjan.panda.fiem.bca22@teamfuture.in', 'DEBANJAN@TEAMFUTURE', '', '', 'student', 'v'),
('54', 'Prodyot Nandi', 'BCA', '2022', '22BCA043', '29401222011', 'prodyot.nandi.fiem.bca22@teamfuture.in', 'pro123@', '', '', 'student', 'v'),
('55', 'MANDIRA HAZRA', 'BCA', '2022', '22BCA080', '29401222072', 'mandira.hazra.fiem.bca22@teamfuture.in', 'crazy.2003', '', '', 'student', 'v'),
('56', 'Sanchay Dey', 'BCA', '2023', '23BCA009', '29442723068', 'deysanchay6@gmail.com', 'sanchay2004', '', '', 'student', 'v'),
('57', 'Isabrato Joardar', 'BCA', '2022', '22BCA066', '29401222065', 'ishabrato.joardar.fiem.bca22@teamfuture.in', 'Ishabrato@#100', 'dfgdf', '', 'student', 'v'),
('58', 'Akash Purkait', 'BCA', '2022', '22BCA079', '29401222019', 'akashpurkait2003@gmail.com', 'akash@123', '', '', 'student', 'v'),
('59', 'Tuhin Sarkar', 'BCA', '2023', '23BCA084', '29442723100', 'stuhin20310@gmail.com', '14072005tuhin', '', '', 'student', 'v'),
('6', 'KOUSHIK DE', 'CA', '2020', '5487', 'A123b456@#', 'koushik.de@teamfuture.in', 'A123b456@#', '', '17096355041672902855695.jfif', 'teacher', 'v'),
('60', 'DEBARATI MONDAL', 'BCA', '2022', '22BCA016', '29401222054', 'debaratimondal04@gmail.com', 'Debarati#19', '', '', 'student', 'v'),
('61', 'Neha srivastav', 'BCA', '2022', '22BCA057', '29401222062', 'neha.srivastav.fiem.bca22@teamfuture.in', 'neha@1234', '', '', 'student', 'v'),
('62', 'Ishita Dutta', 'BCA', '2022', '22BCA046', '29401222051', 'ishita.dutta.fiem.bca22@teamfuture.in', 'ish@2004', '', '', 'student', 'v'),
('63', 'Nirmallya Chakrabort', 'BCA', '2022', '22BCA092', '29401222014', 'nirmallyachakraborty62@gmail.com', 'nirm@lly@2004', '', '', 'student', 'v'),
('64', 'Nirmallya Chakrabort', 'BCA', '2022', '22BCA092', '29401222014', 'nirmallyachakraborty62@gmail.com', 'nirm@lly@2004', '', '', 'student', 'v'),
('65', 'Namrata Roy', 'BCA', '2022', '22BCA065', '29401222064', 'namrata.roy.fiem.bca22@teamfuture.in', 'ygfb4377', '', '', 'student', 'v'),
('66', 'Shrinjon kabasi', 'MCA', '2023', '23MCA025', '14871023020', 'shrinjon.kabasi.fiem.mca23@teamfuture.in', 'Shrinjon.k@2406', '', '', 'student', 'v'),
('67', 'Arunava Mondal', 'MCA', '2023', '23MCA011', '14871023005', 'arunava.mondal.fiem.mca23@teamfuture.in', '04032002', '', '', 'student', 'v'),
('68', 'Sneha Hari', 'MCA', '2023', '23MCA001', '14871023023', 'sneha.hari.fiem.mca23@teamfuture.in', '6t0YNmb2', '', '', 'student', 'v'),
('69', 'Deblina Debnath', 'MCA', '2023', '23MCA052', '14871023036', 'deblina.debnath.fiem.mca23@teamfuture.in', 'debnath@2402', '', '', 'student', 'v'),
('7', 'Jaita Chakraborty', 'CA', '2014', '415', '415', 'jaita.chakraborty@teamfuture.in', '54321', '', '', 'teacher', 'v'),
('70', 'Tripti Bhowmick', 'BCA', '2022', '22BCA108', '29401222024', 'tripti.bhowmick.fiem.bca22@teamfuture.in', 'tripti2004', '', '', 'student', 'v'),
('71', 'Shubam Roy', 'BCA', '2022', '22BCA025', '29401222056', 'shubam.roy.fiem.bca22@teamfuture.in', '06122003', '', '', 'student', 'v'),
('72', 'saheb paik', 'MCA', '2023', '23MCA046', '14871023049', 'saheb.paik.fiem.mca23@teamfuture.in', 'saheb23', '', '', 'student', 'v'),
('73', 'Suchismita Chakrabor', 'MCA', '2023', '23MCA003', '14871023025', 'suchismita.chakraborty.fiem.mca23@teamfuture.in', 'SU2002chi@123', '', '', 'student', 'v'),
('74', 'Pradipta Chakraborty', 'MCA', '2023', '23MCA049', '14871023045', 'pradipta.chakraborty.fiem.mca23@teamfuture.in', 'pradipta269', '', '', 'student', 'v'),
('75', 'SUPROKASH GHOSH', 'MCA', '2023', '23MCA004', '14871023026', 'suprokash.ghosh.fiem.mca23@teamfuture.in', 'suprokash123@', '', '', 'student', 'v'),
('76', 'SATYABRATA SAMANTA', 'MCA', '2023', '23MCA023', '14871023016', 'satyabrata.samanta.fiem.mca23@teamfuture.in', 'Amita@2001', '', '', 'student', 'v'),
('77', 'SAYANTIKA DUTTA', 'MCA', '2023', '23MCA006', '14871023018', 'sayantika.dutta.fiem.mca23@teamfuture.in', 'Sayantika@20', '', '', 'student', 'v'),
('78', 'Lakshman Pal', 'MCA', '2023', '23MCA021', '14871023011', 'lakshman.pal.fiem.mca23@teamfuture.in', 'Lakshman@123', '', '', 'student', 'v'),
('79', 'Priyanka Karmakar', 'MCA', '2023', '23MCA009', '14871023013', 'priyanka.karmakar.fiem.mca23@teamfuture.in', 'piku@1', '', '', 'student', 'v'),
('8', 'KANKAN JANA', 'CA', '2024', '7553', '7553', 'kankan.jana@teamfuture.in', 'kankan@future', '', '', 'teacher', 'v'),
('80', 'ROHAN MONDAL', 'MCA', '2023', '23MCA060', '14871023048', 'rohan.mondal.fiem.mca23@teamfuture.in', 'Unstoppable@28', '', '', 'student', 'v'),
('81', 'Kankana Bose', 'MCA', '2023', '23MCA005', '14871023009', 'kankana.bose.fiem.mca23@teamfuture.in', 'Kankana123@', '', '', 'student', 'v'),
('82', 'Abhishek Sagar', 'MCA', '2023', '23MCA038', '14871023029', 'abhishek.sagar.fiem.mca23@teamfuture.in', 'niick5656', '', '', 'student', 'v'),
('83', 'Subhankar Das', 'MCA', '2023', '23MCA012', '14871023024', 'subhankar.das.fiem.mca23@teamfuture.in', '09072002', '', '', 'student', 'v'),
('84', 'Sourjadip Ghosh', 'MCA', '2023', '23MCA035', '14871023054', 'picky123456789ghosh@gmail.com', 'pikai2003', '', '', 'student', 'v'),
('85', 'Rupanjana Koner', 'MCA', '2023', '23MCA027', '14871023014', 'rupanjana.koner.fiem.mca23@teamfuture.in', 'Rupanjana@027', '', '', 'student', 'v'),
('86', 'jeet gayen', 'MCA', '2023', '23MCA028', '14871023037', 'jeet.gayen.fiem.mca23@teamfuture.in', 'dher khanki', '', '', 'student', 'v'),
('87', 'SUBHA DEY', 'MCA', '2023', '23MCA031', '14871023055', 'subha.dey.fiem.mca23@teamfuture.in', 'subhadey15112002', '', '', 'student', 'v'),
('88', 'Sougata Mukherjee', 'BCA', '2022', '22BCA040', '29401222050', 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'makautBCA2027', '', '', 'student', 'v'),
('89', 'Sayan De', 'MCA', '2023', '23MCA047', '14871023051', 'sayan.de.fiem.mca23@teamfuture.in', 'sayande10', '', '', 'student', 'v'),
('9', 'Emeli Mukherjee', 'CA', '2024', '1234', '1234', 'emeli.mukherjee@teamfuture.in', 'Emeli.12', '', '', 'teacher', 'v'),
('90', 'NEHA MISTRY', 'MCA', '2023', '23MCA050', '14871023043', 'neha.mistry.fiem.mca23@teamfuture.in', 'nehamistry@50', '', '', 'student', 'v'),
('91', 'Subha Dey', 'MCA', '2023', '23MCA031', '14871023055', 'subha.dey.fiem.mca23@teamfuture.in', '15112002', '', '', 'student', 'v'),
('92', 'Avik Saha', 'BCA', '2022', '22BCA020', '29401222077', 'avik.saha.fiem.bca22@teamfuture.in', '505avi@08', '', '', 'student', 'v'),
('93', 'Debashreta Bose', 'BCA', '2022', '22BCA015', '29401222076', 'debashreta.bose.fiem.bca22@teamfutre.in', 'jiyajio@2003', '', '', 'student', 'v'),
('94', 'Shounak Das', 'BCA', '2022', '22BCA096', '29401222096', 'shounak.das.fiem.bca22@teamfuture.in', 'QwEr!2#4', '', '', 'student', 'v'),
('95', 'swagata chakraborty', 'BCA', '2022', '22bca48', '29401222082', 'swagata.chakraborty.fiem.bca22@teamfuture.in', 'swagata2004', '', '', 'student', 'v'),
('96', 'TANIA SAHA', 'MCA', '2023', '23MCA040', '14871023059', 'tania.saha.fiem.mca23@teamfuture.in', 'tania12345', '', '', 'student', 'v'),
('97', 'DEBRAJ DEY', 'BCA', '2023', '22BCA022', '29401222078', 'debraj.dey.fiem.bca22@teamfuture.in', 'Debraj@Coder4031', '', '', 'student', 'v'),
('98', 'Utsav karmakar', 'MCA', '2023', '23MCA002', '14871023027', 'utsav.karmakar.fiem.mca23@teamfuture.in', 'utsav1609', '', '', 'student', 'v'),
('99', 'Pitam Das', 'MCA', '2023', '23MCA036', '14871023044', 'pitam.das.fiem.mca23@teamfuture.in', '9831770292@PD', '', '', 'student', 'v');

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `code` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `test`
--

INSERT INTO `test` (`code`) VALUES
('<pre>#include <iostream>\nusing namespace std;\n\nint main() {\n    char c;\n    bool isLowercaseVowel, isUppercaseVowel;\n\n    cout << \"Enter an alphabet: \";\n    cin >> c;\n\n    // evaluates to 1 (true) if c is a lowercase vowel\n    isLowercaseVowel = (c == \'a\' || c == \'e\' || c == \'i\' || c == \'o\' || c == \'u\');\n\n    // evaluates to 1 (true) if c is an uppercase vowel\n    isUppercaseVowel = (c == \'A\' || c == \'E\' || c == \'I\' || c == \'O\' || c == \'U\');\n\n    // show error message if c is not an alphabet\n    if (!isalpha(c))\n      printf(\"Error! Non-alphabetic character.\");\n    else if (isLowercaseVowel || isUppercaseVowel)\n        cout << c << \" is a vowel.\";\n    else\n        cout << c << \" is a consonant.\";\n\n    return 0;\n}</pre>');

-- --------------------------------------------------------

--
-- Table structure for table `test_link`
--

CREATE TABLE `test_link` (
  `id` int(11) NOT NULL,
  `examid` varchar(20) NOT NULL,
  `E_Type` varchar(1000) NOT NULL,
  `testcode` varchar(30) NOT NULL,
  `studentid` varchar(50) NOT NULL,
  `login_status` int(2) NOT NULL,
  `lock_status` int(2) NOT NULL,
  `completed` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `test_link`
--

INSERT INTO `test_link` (`id`, `examid`, `E_Type`, `testcode`, `studentid`, `login_status`, `lock_status`, `completed`) VALUES
(1, 'CA/240306/120', 'MOCK', '22BCA046', 'ishita.dutta.fiem.bca22@teamfuture.in', 0, 0, 0),
(2, 'CA/240306/120', 'MOCK', '22BCA011', 'smarak.halder.fiem.bca22@teamfuture.in', 0, 0, 0),
(3, 'CA/240309/320', 'MOCK', '22BCA046', 'ishita.dutta.fiem.bca22@teamfuture.in', 0, 0, 0),
(4, 'CA/240309/320', 'MOCK', '22BCA011', 'smarak.halder.fiem.bca22@teamfuture.in', 0, 0, 0),
(5, 'CA/240310/410', 'MOCK', '22BCA046', 'ishita.dutta.fiem.bca22@teamfuture.in', 0, 0, 0),
(6, 'CA/240310/410', 'MOCK', '22BCA011', 'smarak.halder.fiem.bca22@teamfuture.in', 0, 0, 0),
(7, 'CA/240311/510', 'MOCK', '22BCA046', 'ishita.dutta.fiem.bca22@teamfuture.in', 0, 0, 0),
(8, 'CA/240311/510', 'MOCK', '22BCA011', 'smarak.halder.fiem.bca22@teamfuture.in', 0, 0, 0),
(9, 'CA/240311/510', 'MOCK', '88888', 'suvendu@gmail.com', 0, 0, 0),
(10, 'CA/240312/620', 'MOCK', '22BCA011', 'smarak.halder.fiem.bca22@teamfuture.in', 0, 0, 0),
(11, 'CA/240312/620', 'MOCK', '1487891212', 'raghu@gmail.com', 0, 0, 0),
(12, 'CA/240312/710', 'MOCK', '29442723064', 'rudranaskar66@gmail.com', 1, 0, 0),
(13, 'CA/240312/710', 'MOCK', '29442723057', 'deyrajdeep201@gmail.com', 0, 0, 0),
(14, 'CA/240312/710', 'MOCK', '29442723074', 'sayanmondal5124@gmail.com', 0, 0, 0),
(15, 'CA/240312/710', 'MOCK', '29442723078', 'sohamd824@gmail.com', 0, 0, 0),
(16, 'CA/240312/710', 'MOCK', '29442723011', 'aridar1266@gmail.com', 0, 0, 0),
(17, 'CA/240312/710', 'MOCK', '29442723061', 'roni248b@gmail.com', 0, 0, 0),
(18, 'CA/240312/710', 'MOCK', '29442723040', 'mainakkahali7@gmail.com', 0, 0, 0),
(19, 'CA/240312/710', 'MOCK', '29442723069', 'sandipdutta41862@gmail.com', 0, 0, 0),
(20, 'CA/240312/710', 'MOCK', '29442723049', 'sahaguria107@gmail.com', 0, 0, 0),
(21, 'CA/240312/710', 'MOCK', '29442723014', 'khaanarman06@gmail.com', 0, 0, 0),
(22, 'CA/240312/710', 'MOCK', '29442723028', 'dipanitadas41@gmail.com', 0, 0, 0),
(23, 'CA/240312/710', 'MOCK', '29442723027', 'tinnimandal666@gmail.com', 0, 0, 0),
(24, 'CA/240312/710', 'MOCK', '29442723020', 'rupamita04@gmail.com', 0, 0, 0),
(25, 'CA/240312/710', 'MOCK', '29442723085', 'duttasounak2004@gmail.com', 0, 0, 0),
(26, 'CA/240312/710', 'MOCK', '29442723024', 'debarthasarkar214@gmail.com', 0, 0, 0),
(27, 'CA/240312/710', 'MOCK', '29442723054', 'rpramanick457@gmail.com', 0, 0, 0),
(28, 'CA/240312/710', 'MOCK', '29442723095', 'maitysupriti75@gmail.com', 0, 0, 0),
(29, 'CA/240312/710', 'MOCK', '29442723059', 'sen093989@gmail.com', 0, 0, 0),
(30, 'CA/240312/710', 'MOCK', '29442723084', 'soumyakbhattacharya@gmail.com', 0, 0, 0),
(31, 'CA/240312/710', 'MOCK', '29442723009', 'arghadipnandi319@gmail.com', 0, 0, 0),
(32, 'CA/240312/710', 'MOCK', '29442723033', 'jaydipchatterjee02@gmail.com', 0, 0, 0),
(33, 'CA/240312/710', 'MOCK', '29442723036', 'kaustavde83@gmail.com', 0, 0, 0),
(34, 'CA/240312/710', 'MOCK', '29401222020', 'dipanb161@gmail.com', 0, 0, 0),
(35, 'CA/240312/710', 'MOCK', '29442723068', 'deysanchay6@gmail.com', 0, 0, 0),
(36, 'CA/240312/710', 'MOCK', '29442723100', 'stuhin20310@gmail.com', 0, 0, 0),
(37, 'CA/240312/710', 'MOCK', '29401222078', 'debraj.dey.fiem.bca22@teamfuture.in', 0, 0, 0),
(38, 'CA/240312/710', 'MOCK', '29401222037', 'smarak.halder.fiem.bca22@teamfuture.in', 0, 0, 1),
(39, 'CA/240312/710', 'MOCK', '29401222065', 'ishabrato.joardar.fiem.bca22@teamfuture.in', 0, 0, 0),
(40, 'CA/240312/710', 'MOCK', '29401222056', 'shubam.roy.fiem.bca22@teamfuture.in', 0, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user_login`
--

CREATE TABLE `user_login` (
  `id` varchar(10) NOT NULL,
  `uname` varchar(100) NOT NULL,
  `upass` varchar(100) NOT NULL,
  `v_lock` varchar(5) NOT NULL,
  `user_type` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_login`
--

INSERT INTO `user_login` (`id`, `uname`, `upass`, `v_lock`, `user_type`) VALUES
('1', 'imindramc@gmail.com', 'a', 'v', 'admin'),
('10', 'rudranaskar66@gmail.com', 'WB96E0356', 'v', 'student'),
('100', 'bedatree.karmakar.fiem.mca23@teamfuture.in', 'Bedatree@4', 'v', 'student'),
('101', 'shubham.nath.fiem.mca23@teamfuture.in', 'shubham123', 'v', 'student'),
('102', 'debashreta.bose.fiem.bca22@teamfuture.in', 'jiyajio@20', 'v', 'student'),
('103', 'bapi.saren.fiem.bca22@teamfeture.in', 'Bapi@1234', 'v', 'student'),
('104', 'saheli.gayen.fiem.mca23@teamfuture.in', 'Saheli@200', 'v', 'student'),
('105', 'sohom.banerjee.fiem.mca23@teamfuture.in', '292002', 'v', 'student'),
('106', 'bapi.saren.fiem.bca22@teamfuture.in', '1234567', 'v', 'student'),
('107', 'priyansu.roy.chowdhury.fiem.mca23@teamfuture.in', 'Priyansu@2', 'v', 'student'),
('108', 'deyrajdeep201@gmail.com', '30122004', 'v', 'student'),
('109', 'md.akram.fiem.mca23@teamfuture.in', 'karma@5544', 'v', 'student'),
('11', 'sayanmondal5124@gmail.com', 'Sayan2419Q', 'v', 'student'),
('110', 'monalisha.ghosh@teamfuture.in', 'babi1984', 'v', 'teacher'),
('111', 'anirban.roy.fiem.bca22@teamfuture.in', 'po#4jq$A7o', 'v', 'student'),
('112', 'srijanighosh273@gmail.com', 'srijani0317', 'v', 'student'),
('113', 'pieu.das.fiem.bca22@teamfuture.in', '#pieu', 'v', 'student'),
('114', 'sayak.saha.fiem.mca23@teamfuture.in', 'Sayak@123', 'v', 'student'),
('115', 'smarak.halder.fiem.bca22@teamfuture.in', '5102003ABC#', 'v', 'student'),
('12', 'sohamd824@gmail.com', 'soham2005', 'v', 'student'),
('13', 'aridar1266@gmail.com', '@Arijit', 'v', 'student'),
('14', 'roni248b@gmail.com', 'retasna01', 'v', 'student'),
('15', 'mainakkahali7@gmail.com', 'mainak_fut', 'v', 'student'),
('16', 'sandipdutta41862@gmail.com', 'SANDIP2004', 'v', 'student'),
('17', 'sahaguria107@gmail.com', 'preronasah', 'v', 'student'),
('18', 'khaanarman06@gmail.com', 'arman3789', 'v', 'student'),
('19', 'dipanitadas41@gmail.com', 'd#ipa123', 'v', 'student'),
('2', 'saikat.banerjee@teamfuture.in', '123456', 'v', 'teacher'),
('20', 'tinnimandal666@gmail.com', 'tinni2005', 'v', 'student'),
('21', 'rupamita04@gmail.com', 'tvd@2004', 'v', 'student'),
('22', 'duttasounak2004@gmail.com', 'Sounak@200', 'v', 'student'),
('23', 'debarthasarkar214@gmail.com', 'debani@fut', 'v', 'student'),
('24', 'rpramanick457@gmail.com', 'rahul.fiem', 'v', 'student'),
('25', 'maitysupriti75@gmail.com', 'supriti987', 'v', 'student'),
('26', 'sen093989@gmail.com', 'rima2005', 'v', 'student'),
('27', 'soumyakbhattacharya@gmail.com', '@Soumyak17', 'v', 'student'),
('28', 'arghadipnandi319@gmail.com', '2@rghadip5', 'v', 'student'),
('29', 'susmita.halder.fiem.bca22@teamfuture.in', 'Soma2004', 'v', 'student'),
('3', 'subhashis.adhikari@teamfuture.in', 'mycoderush', 'v', 'teacher'),
('30', 'eshita.dutta.fiem.bca22@teamfuture.in', 'Eshita2', 'v', 'student'),
('31', 'madhushree.banerjee.fiem.bca22@teamfuture.in', 'codechef45', 'v', 'student'),
('32', 'ritusree.paul.fiem.bca22@teamfuture.in', 'Ritu@121', 'v', 'student'),
('33', 'jaydipchatterjee02@gmail.com', 'jaydipchat', 'v', 'student'),
('34', 'sk.aman.fiem.bca22@teamfuture.in', 'Aman@123', 'v', 'student'),
('35', 'disha.rani.baidya.fiem.bca.22@teamfuture.in', '810048', 'v', 'student'),
('36', 'saptarsi.das.fiem.bca22@teamfuture.in', 'Ranudas200', 'v', 'student'),
('37', 'priyasamondal2003@gmail.com', '2003manu0', 'v', 'student'),
('38', 'neha.srivastav.fiem.bca22@teamfuture.in', 'Nwha@123', 'v', 'student'),
('39', 'niteesh.kumar.fiem.bca22@teamfuture.in', 'Niteesh151', 'v', 'student'),
('4', 'kushal.kumar.roy@teamfuture.in', 'bcaca1', 'v', 'teacher'),
('40', 'sagnik.mondal.fiem.bca22@teamfuture.in', 'sagnikbca2', 'v', 'student'),
('41', 'sayak.paul.fiem.bca22@teamfuture.in', 'monster887', 'v', 'student'),
('42', 'sayak.paul.fiem.bca22@teamfuture.in', 'monster887', 'v', 'student'),
('43', 'anubhab.bhowmick.fiem.bca22@teamfuture.in', '20018Anubh', 'v', 'student'),
('44', 'avijit.safui.fiem.bca22@teamfuture.in', 'Sol56dert', 'v', 'student'),
('45', 'kaustavde83@gmail.com', 'kaustavde8', 'v', 'student'),
('46', 'dipanb161@gmail.com', 'puja628952', 'v', 'student'),
('47', 'Anid2547@gmail.com', 'Ani0706200', 'v', 'student'),
('48', 'susmita.mondal.fiem.bca22@teamfuture.in', 'susmitafie', 'v', 'student'),
('49', 'debanjan.panda.fiem.bca22@teamfuture.in', 'DEBANJAN@T', 'v', 'student'),
('5', 'shreyasi.bhattacharya@teamfuture.in', 'shreyasi', 'v', 'teacher'),
('50', 'sahidur.rahman.mondal.fiem.bca22@teamfuture.in', 'root@sahid', 'v', 'student'),
('51', 'soham.ckakraborty.fiem.bca22@teamfuture.in', 'strangerth', 'v', 'student'),
('52', 'sampriti.chakraborty.fiem.bca22@teamfuture.in', '98769876', 'v', 'student'),
('53', 'debanjan.panda.fiem.bca22@teamfuture.in', 'DEBANJAN@T', 'v', 'student'),
('54', 'prodyot.nandi.fiem.bca22@teamfuture.in', 'pro123@', 'v', 'student'),
('55', 'mandira.hazra.fiem.bca22@teamfuture.in', 'crazy.2003', 'v', 'student'),
('56', 'deysanchay6@gmail.com', 'sanchay200', 'v', 'student'),
('57', 'ishabrato.joardar.fiem.bca22@teamfuture.in', 'Ishabrato@', 'v', 'student'),
('58', 'akashpurkait2003@gmail.com', 'akash@123', 'v', 'student'),
('59', 'stuhin20310@gmail.com', '14072005tu', 'v', 'student'),
('6', 'koushik.de@teamfuture.in', 'A123b456@#', 'v', 'teacher'),
('60', 'debaratimondal04@gmail.com', 'Debarati#1', 'v', 'student'),
('61', 'neha.srivastav.fiem.bca22@teamfuture.in', 'neha@1234', 'v', 'student'),
('62', 'ishita.dutta.fiem.bca22@teamfuture.in', 'ish@2004', 'v', 'student'),
('63', 'nirmallyachakraborty62@gmail.com', 'nirm@lly@2', 'v', 'student'),
('64', 'nirmallyachakraborty62@gmail.com', 'nirm@lly@2', 'v', 'student'),
('65', 'namrata.roy.fiem.bca22@teamfuture.in', 'ygfb4377', 'v', 'student'),
('66', 'shrinjon.kabasi.fiem.mca23@teamfuture.in', 'Shrinjon.k', 'v', 'student'),
('67', 'arunava.mondal.fiem.mca23@teamfuture.in', '04032002', 'v', 'student'),
('68', 'sneha.hari.fiem.mca23@teamfuture.in', '6t0YNmb2', 'v', 'student'),
('69', 'deblina.debnath.fiem.mca23@teamfuture.in', 'debnath@24', 'v', 'student'),
('7', 'jaita.chakraborty@teamfuture.in', '54321', 'v', 'teacher'),
('70', 'tripti.bhowmick.fiem.bca22@teamfuture.in', 'tripti2004', 'v', 'student'),
('71', 'shubam.roy.fiem.bca22@teamfuture.in', '06122003', 'v', 'student'),
('72', 'saheb.paik.fiem.mca23@teamfuture.in', 'saheb23', 'v', 'student'),
('73', 'suchismita.chakraborty.fiem.mca23@teamfuture.in', 'SU2002chi@', 'v', 'student'),
('74', 'pradipta.chakraborty.fiem.mca23@teamfuture.in', 'pradipta26', 'v', 'student'),
('75', 'suprokash.ghosh.fiem.mca23@teamfuture.in', 'suprokash1', 'v', 'student'),
('76', 'satyabrata.samanta.fiem.mca23@teamfuture.in', 'Amita@2001', 'v', 'student'),
('77', 'sayantika.dutta.fiem.mca23@teamfuture.in', 'Sayantika@', 'v', 'student'),
('78', 'lakshman.pal.fiem.mca23@teamfuture.in', 'Lakshman@1', 'v', 'student'),
('79', 'priyanka.karmakar.fiem.mca23@teamfuture.in', 'piku@1', 'v', 'student'),
('8', 'kankan.jana@teamfuture.in', 'kankan@fut', 'v', 'teacher'),
('80', 'rohan.mondal.fiem.mca23@teamfuture.in', 'Unstoppabl', 'v', 'student'),
('81', 'kankana.bose.fiem.mca23@teamfuture.in', 'Kankana123', 'v', 'student'),
('82', 'abhishek.sagar.fiem.mca23@teamfuture.in', 'niick5656', 'v', 'student'),
('83', 'subhankar.das.fiem.mca23@teamfuture.in', '09072002', 'v', 'student'),
('84', 'picky123456789ghosh@gmail.com', 'pikai2003', 'v', 'student'),
('85', 'rupanjana.koner.fiem.mca23@teamfuture.in', 'Rupanjana@', 'v', 'student'),
('86', 'jeet.gayen.fiem.mca23@teamfuture.in', 'dher khank', 'v', 'student'),
('87', 'subha.dey.fiem.mca23@teamfuture.in', 'subhadey15', 'v', 'student'),
('88', 'sougata.mukherjee.fiem.bca22@teamfuture.in', 'makautBCA2', 'v', 'student'),
('89', 'sayan.de.fiem.mca23@teamfuture.in', 'sayande10', 'v', 'student'),
('9', 'emeli.mukherjee@teamfuture.in', 'Emeli.12', 'v', 'teacher'),
('90', 'neha.mistry.fiem.mca23@teamfuture.in', 'nehamistry', 'v', 'student'),
('91', 'subha.dey.fiem.mca23@teamfuture.in', '15112002', 'v', 'student'),
('92', 'avik.saha.fiem.bca22@teamfuture.in', '505avi@08', 'v', 'student'),
('93', 'debashreta.bose.fiem.bca22@teamfutre.in', 'jiyajio@20', 'v', 'student'),
('94', 'shounak.das.fiem.bca22@teamfuture.in', 'QwEr!2#4', 'v', 'student'),
('95', 'swagata.chakraborty.fiem.bca22@teamfuture.in', 'swagata200', 'v', 'student'),
('96', 'tania.saha.fiem.mca23@teamfuture.in', 'tania12345', 'v', 'student'),
('97', 'debraj.dey.fiem.bca22@teamfuture.in', 'Debraj@Cod', 'v', 'student'),
('98', 'utsav.karmakar.fiem.mca23@teamfuture.in', 'utsav1609', 'v', 'student'),
('99', 'pitam.das.fiem.mca23@teamfuture.in', '9831770292', 'v', 'student');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category_student`
--
ALTER TABLE `category_student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `current_test`
--
ALTER TABLE `current_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_result`
--
ALTER TABLE `exam_result`
  ADD PRIMARY KEY (`examcode`,`testcode`,`studentid`);

--
-- Indexes for table `tab_category`
--
ALTER TABLE `tab_category`
  ADD PRIMARY KEY (`C_ID`);

--
-- Indexes for table `tab_modify`
--
ALTER TABLE `tab_modify`
  ADD PRIMARY KEY (`m_id`);

--
-- Indexes for table `tab_userprof`
--
ALTER TABLE `tab_userprof`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `test_link`
--
ALTER TABLE `test_link`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_login`
--
ALTER TABLE `user_login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category_student`
--
ALTER TABLE `category_student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=388;

--
-- AUTO_INCREMENT for table `current_test`
--
ALTER TABLE `current_test`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `tab_modify`
--
ALTER TABLE `tab_modify`
  MODIFY `m_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test_link`
--
ALTER TABLE `test_link`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
