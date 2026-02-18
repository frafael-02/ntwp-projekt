/*
SQLyog Community
MySQL - 8.0.32 : Database - ebina
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
/*Table structure for table `drzava` */

CREATE TABLE `drzava` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naziv` varchar(100) NOT NULL,
  `iso_kod` char(2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=246 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `drzava` */

insert  into `drzava`(`id`,`naziv`,`iso_kod`) values 
(1,'Afghanistan','AF'),
(2,'Albania','AL'),
(3,'Algeria','DZ'),
(4,'American Samoa','DS'),
(5,'Andorra','AD'),
(6,'Angola','AO'),
(7,'Anguilla','AI'),
(8,'Antarctica','AQ'),
(9,'Antigua and Barbuda','AG'),
(10,'Argentina','AR'),
(11,'Armenia','AM'),
(12,'Aruba','AW'),
(13,'Australia','AU'),
(14,'Austria','AT'),
(16,'Bahamas','BS'),
(17,'Bahrain','BH'),
(18,'Bangladesh','BD'),
(19,'Barbados','BB'),
(20,'Belarus','BY'),
(21,'Belgium','BE'),
(22,'Belize','BZ'),
(23,'Benin','BJ'),
(24,'Bermuda','BM'),
(25,'Bhutan','BT'),
(26,'Bolivia','BO'),
(27,'Bosnia and Herzegovina','BA'),
(28,'Botswana','BW'),
(29,'Bouvet Island','BV'),
(30,'Brazil','BR'),
(31,'British Indian Ocean Territory','IO'),
(32,'Brunei Darussalam','BN'),
(33,'Bulgaria','BG'),
(34,'Burkina Faso','BF'),
(35,'Burundi','BI'),
(36,'Cambodia','KH'),
(37,'Cameroon','CM'),
(38,'Canada','CA'),
(39,'Cape Verde','CV'),
(40,'Cayman Islands','KY'),
(41,'Central African Republic','CF'),
(42,'Chad','TD'),
(43,'Chile','CL'),
(44,'China','CN'),
(45,'Christmas Island','CX'),
(46,'Cocos (Keeling) Islands','CC'),
(47,'Colombia','CO'),
(48,'Comoros','KM'),
(49,'Congo','CG'),
(50,'Cook Islands','CK'),
(51,'Costa Rica','CR'),
(52,'Croatia (Hrvatska)','HR'),
(53,'Cuba','CU'),
(54,'Cyprus','CY'),
(55,'Czech Republic','CZ'),
(56,'Denmark','DK'),
(57,'Djibouti','DJ'),
(58,'Dominica','DM'),
(59,'Dominican Republic','DO'),
(60,'East Timor','TP'),
(61,'Ecuador','EC'),
(62,'Egypt','EG'),
(63,'El Salvador','SV'),
(64,'Equatorial Guinea','GQ'),
(65,'Eritrea','ER'),
(66,'Estonia','EE'),
(67,'Ethiopia','ET'),
(68,'Falkland Islands (Malvinas)','FK'),
(69,'Faroe Islands','FO'),
(70,'Fiji','FJ'),
(71,'Finland','FI'),
(72,'France','FR'),
(73,'France, Metropolitan','FX'),
(74,'French Guiana','GF'),
(75,'French Polynesia','PF'),
(76,'French Southern Territories','TF'),
(77,'Gabon','GA'),
(78,'Gambia','GM'),
(79,'Georgia','GE'),
(80,'Germany','DE'),
(81,'Ghana','GH'),
(82,'Gibraltar','GI'),
(83,'Guernsey','GK'),
(84,'Greece','GR'),
(85,'Greenland','GL'),
(86,'Grenada','GD'),
(87,'Guadeloupe','GP'),
(88,'Guam','GU'),
(89,'Guatemala','GT'),
(90,'Guinea','GN'),
(91,'Guinea-Bissau','GW'),
(92,'Guyana','GY'),
(93,'Haiti','HT'),
(94,'Heard and Mc Donald Islands','HM'),
(95,'Honduras','HN'),
(96,'Hong Kong','HK'),
(97,'Hungary','HU'),
(98,'Iceland','IS'),
(99,'India','IN'),
(100,'Isle of Man','IM'),
(101,'Indonesia','ID'),
(102,'Iran (Islamic Republic of)','IR'),
(103,'Iraq','IQ'),
(104,'Ireland','IE'),
(105,'Israel','IL'),
(106,'Italy','IT'),
(107,'Ivory Coast','CI'),
(108,'Jersey','JE'),
(109,'Jamaica','JM'),
(110,'Japan','JP'),
(111,'Jordan','JO'),
(112,'Kazakhstan','KZ'),
(113,'Kenya','KE'),
(114,'Kiribati','KI'),
(115,'Korea, Democratic People\'s Republic of','KP'),
(116,'Korea, Republic of','KR'),
(117,'Kosovo','XK'),
(118,'Kuwait','KW'),
(119,'Kyrgyzstan','KG'),
(120,'Lao People\'s Democratic Republic','LA'),
(121,'Latvia','LV'),
(122,'Lebanon','LB'),
(123,'Lesotho','LS'),
(124,'Liberia','LR'),
(125,'Libyan Arab Jamahiriya','LY'),
(126,'Liechtenstein','LI'),
(127,'Lithuania','LT'),
(128,'Luxembourg','LU'),
(129,'Macau','MO'),
(130,'Macedonia','MK'),
(131,'Madagascar','MG'),
(132,'Malawi','MW'),
(133,'Malaysia','MY'),
(134,'Maldives','MV'),
(135,'Mali','ML'),
(136,'Malta','MT'),
(137,'Marshall Islands','MH'),
(138,'Martinique','MQ'),
(139,'Mauritania','MR'),
(140,'Mauritius','MU'),
(141,'Mayotte','TY'),
(142,'Mexico','MX'),
(143,'Micronesia, Federated States of','FM'),
(144,'Moldova, Republic of','MD'),
(145,'Monaco','MC'),
(146,'Mongolia','MN'),
(147,'Montenegro','ME'),
(148,'Montserrat','MS'),
(149,'Morocco','MA'),
(150,'Mozambique','MZ'),
(151,'Myanmar','MM'),
(152,'Namibia','NA'),
(153,'Nauru','NR'),
(154,'Nepal','NP'),
(155,'Netherlands','NL'),
(156,'Netherlands Antilles','AN'),
(157,'New Caledonia','NC'),
(158,'New Zealand','NZ'),
(159,'Nicaragua','NI'),
(160,'Niger','NE'),
(161,'Nigeria','NG'),
(162,'Niue','NU'),
(163,'Norfolk Island','NF'),
(164,'Northern Mariana Islands','MP'),
(165,'Norway','NO'),
(166,'Oman','OM'),
(167,'Pakistan','PK'),
(168,'Palau','PW'),
(169,'Palestine','PS'),
(170,'Panama','PA'),
(171,'Papua New Guinea','PG'),
(172,'Paraguay','PY'),
(173,'Peru','PE'),
(174,'Philippines','PH'),
(175,'Pitcairn','PN'),
(176,'Poland','PL'),
(177,'Portugal','PT'),
(178,'Puerto Rico','PR'),
(179,'Qatar','QA'),
(180,'Reunion','RE'),
(181,'Romania','RO'),
(182,'Russian Federation','RU'),
(183,'Rwanda','RW'),
(184,'Saint Kitts and Nevis','KN'),
(185,'Saint Lucia','LC'),
(186,'Saint Vincent and the Grenadines','VC'),
(187,'Samoa','WS'),
(188,'San Marino','SM'),
(189,'Sao Tome and Principe','ST'),
(190,'Saudi Arabia','SA'),
(191,'Senegal','SN'),
(192,'Serbia','RS'),
(193,'Seychelles','SC'),
(194,'Sierra Leone','SL'),
(195,'Singapore','SG'),
(196,'Slovakia','SK'),
(197,'Slovenia','SI'),
(198,'Solomon Islands','SB'),
(199,'Somalia','SO'),
(200,'South Africa','ZA'),
(201,'South Georgia South Sandwich Islands','GS'),
(202,'Spain','ES'),
(203,'Sri Lanka','LK'),
(204,'St. Helena','SH'),
(205,'St. Pierre and Miquelon','PM'),
(206,'Sudan','SD'),
(207,'Suriname','SR'),
(208,'Svalbard and Jan Mayen Islands','SJ'),
(209,'Swaziland','SZ'),
(210,'Sweden','SE'),
(211,'Switzerland','CH'),
(212,'Syrian Arab Republic','SY'),
(213,'Taiwan','TW'),
(214,'Tajikistan','TJ'),
(215,'Tanzania, United Republic of','TZ'),
(216,'Thailand','TH'),
(217,'Togo','TG'),
(218,'Tokelau','TK'),
(219,'Tonga','TO'),
(220,'Trinidad and Tobago','TT'),
(221,'Tunisia','TN'),
(222,'Turkey','TR'),
(223,'Turkmenistan','TM'),
(224,'Turks and Caicos Islands','TC'),
(225,'Tuvalu','TV'),
(226,'Uganda','UG'),
(227,'Ukraine','UA'),
(228,'United Arab Emirates','AE'),
(229,'United Kingdom','GB'),
(230,'United States','US'),
(231,'United States minor outlying islands','UM'),
(232,'Uruguay','UY'),
(233,'Uzbekistan','UZ'),
(234,'Vanuatu','VU'),
(235,'Vatican City State','VA'),
(236,'Venezuela','VE'),
(237,'Vietnam','VN'),
(238,'Virgin Islands (British)','VG'),
(239,'Virgin Islands (U.S.)','VI'),
(240,'Wallis and Futuna Islands','WF'),
(241,'Western Sahara','EH'),
(242,'Yemen','YE'),
(243,'Zaire','ZR'),
(244,'Zambia','ZM'),
(245,'Zimbabwe','ZW');

/*Table structure for table `koncert` */

CREATE TABLE `koncert` (
  `id` int NOT NULL AUTO_INCREMENT,
  `vrijeme` timestamp NOT NULL,
  `drzava_id` int NOT NULL,
  `lokacija` varchar(5000) DEFAULT NULL,
  `rasprodan` tinyint(1) DEFAULT '0',
  `opis` text,
  `izvodac_id` varchar(1000) DEFAULT NULL,
  `zanr_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `zanr_id` (`zanr_id`),
  CONSTRAINT `koncert_ibfk_2` FOREIGN KEY (`zanr_id`) REFERENCES `zanr` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `koncert` */

insert  into `koncert`(`id`,`vrijeme`,`drzava_id`,`lokacija`,`rasprodan`,`opis`,`izvodac_id`,`zanr_id`) values 
(1,'2026-03-15 20:00:00',1,'Arena Zagreb, Zagreb',0,'Veliki rock spektakl uz svjetlosne efekte i specijalne goste.','Rock Band',1),
(2,'2026-04-02 21:00:00',1,'Dom sportova, Zagreb',0,'Alternativni rock koncert s novim albumom.','Neon Waves',2),
(3,'2026-04-18 19:30:00',1,'Spaladium Arena, Split',1,'Pop koncert – rasprodana turneja po Hrvatskoj.','Luna Sky',3),
(4,'2026-05-05 20:30:00',1,'Dvorana Zamet, Rijeka',0,'Elektronska glazba, DJ večer i vizualni performansi.','DJ Pulse',4),
(5,'2026-05-20 20:00:00',1,'Tvrđava sv. Mihovila, Šibenik',0,'Jazz večer na otvorenom uz zalazak sunca.','Blue Notes Quartet',5),
(6,'2026-06-10 21:00:00',1,'Pula Arena, Pula',0,'Klasični koncert u povijesnom ambijentu.','Croatian Symphony Orchestra',6),
(7,'2026-06-25 22:00:00',1,'Zrće Beach, Pag',1,'EDM festival party night uz top DJ-e.','Kukus',5),
(8,'2026-02-18 23:05:00',52,'Zrće Beach, Pag',0,'Kukus show','Kukus',7);

/*Table structure for table `korisnik` */

CREATE TABLE `korisnik` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ime` varchar(255) NOT NULL,
  `prezime` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `drzava_id` int NOT NULL,
  `grad` varchar(255) DEFAULT NULL,
  `ulica` varchar(255) DEFAULT NULL,
  `datum_rodenja` date NOT NULL,
  `lozinka` varchar(255) NOT NULL,
  `vrijeme_promjene` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `admin_rola` tinyint(1) DEFAULT '0',
  `suspendiran` tinyint(1) DEFAULT '0',
  `korisnicko_ime` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `korisnicko_ime` (`korisnicko_ime`),
  KEY `drzava_id` (`drzava_id`),
  CONSTRAINT `korisnik_ibfk_1` FOREIGN KEY (`drzava_id`) REFERENCES `drzava` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `korisnik` */

insert  into `korisnik`(`id`,`ime`,`prezime`,`email`,`drzava_id`,`grad`,`ulica`,`datum_rodenja`,`lozinka`,`vrijeme_promjene`,`admin_rola`,`suspendiran`,`korisnicko_ime`) values 
(1,'Filip','Rafael','frafael@tvz.hr',52,'Donja Dubrava',NULL,'2026-02-06','$2y$12$mGUEL/koXjEz./0PMqGy3OwXQX9xDHDjyBJNfkDzfL3//LsVyR7Ma','2026-02-17 13:43:14',1,0,'frafael'),
(2,'Pero','Peric','pero@gmail.com',19,NULL,NULL,'2026-01-28','$2y$12$dPdcYb8bHwAcAoJzeXoR9uATx8yMgIMTia2jvWi.z3VCQ9hbj.gX2','2026-02-18 18:51:49',1,0,'pperic');

/*Table structure for table `korisnik_koncert` */

CREATE TABLE `korisnik_koncert` (
  `korisnik_id` int DEFAULT NULL,
  `koncert_id` int DEFAULT NULL,
  `ocjena` int DEFAULT NULL,
  KEY `korisnik_id` (`korisnik_id`),
  KEY `koncert_id` (`koncert_id`),
  CONSTRAINT `korisnik_koncert_ibfk_1` FOREIGN KEY (`korisnik_id`) REFERENCES `korisnik` (`id`),
  CONSTRAINT `korisnik_koncert_ibfk_2` FOREIGN KEY (`koncert_id`) REFERENCES `koncert` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `korisnik_koncert` */

insert  into `korisnik_koncert`(`korisnik_id`,`koncert_id`,`ocjena`) values 
(1,8,3);

/*Table structure for table `slika` */

CREATE TABLE `slika` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ime` varchar(255) NOT NULL,
  `opis` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ime` (`ime`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `slika` */

insert  into `slika`(`id`,`ime`,`opis`) values 
(1,'placeholder.jpg','Opis slike'),
(2,'9-16.jpg','Naslovnica vijesti'),
(3,'10-gal-1-80.jpg','Slika vijesti'),
(4,'10-gal-2-100.jpg','Slika vijesti'),
(5,'10-gal-3-21.png','Slika vijesti'),
(6,'10-gal-1-77.png','Slika vijesti');

/*Table structure for table `vijest` */

CREATE TABLE `vijest` (
  `id` int NOT NULL AUTO_INCREMENT,
  `autor` varchar(255) NOT NULL,
  `naslov` varchar(50) NOT NULL,
  `kratki_opis` varchar(255) NOT NULL,
  `text_vijesti` text NOT NULL,
  `naslovnica_id` int DEFAULT '1',
  `vrijeme_unosa` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `vrijeme_promjene` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `arhivirano` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `naslovnica_id` (`naslovnica_id`),
  CONSTRAINT `vijest_ibfk_1` FOREIGN KEY (`naslovnica_id`) REFERENCES `slika` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `vijest` */

insert  into `vijest`(`id`,`autor`,`naslov`,`kratki_opis`,`text_vijesti`,`naslovnica_id`,`vrijeme_unosa`,`vrijeme_promjene`,`arhivirano`) values 
(1,'Filip Rafael','Rock Band oduševio publiku u Zagrebu','Publika je uživala u spektakularnom koncertu Rock Banda prošlog vikenda.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',1,'2026-01-20 18:30:00','2026-02-06 20:01:26',0),
(2,'Ana Kovač','Otvoren međunarodni Jazz festival','Festival je okupio renomirane jazz izvođače iz cijelog svijeta.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',1,'2026-01-18 15:00:00','2026-02-18 21:08:35',0),
(3,'Marko Horvat','Najpopularniji pop izvođač rasprodao Arenu','Fanovi su napunili Arenu i pjevali sve hitove zajedno s izvođačem.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',1,'2026-01-15 20:00:00','2026-02-18 21:08:33',0),
(4,'Lucija Perić','Elektronski party u klubu City','Mladi su plesali cijelu noć uz poznate DJ-eve.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',1,'2026-01-12 23:00:00','2026-02-18 21:08:30',0),
(5,'Ivan Novak','Akustični koncert u malom kafiću','Prisutni su mogli uživati u intimnoj atmosferi i sjajnim izvedbama.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',1,'2026-01-10 19:30:00','2026-02-18 21:08:28',0),
(6,'Jelenko Jelenić','Akustični koncert u malom kafiću','Prisutni su mogli uživati u intimnoj atmosferi i sjajnim izvedbama.','Tekst vijesti Tekst vijesti Tekst vijesti Tekst vijesti',1,'2026-02-18 17:01:02','2026-02-18 21:08:11',0),
(7,'Jelenko Jelenić','Akustični koncert u malom kafiću','Prisutni su mogli uživati u intimnoj atmosferi i sjajnim izvedbama.','Tekst vijesti Tekst vijesti Tekst vijesti Tekst vijesti',1,'2026-02-18 17:17:10','2026-02-18 21:08:12',0),
(8,'Jelenko Jelenić','Akustični koncert u malom kafiću','Prisutni su mogli uživati u intimnoj atmosferi i sjajnim izvedbama.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',1,'2026-02-18 17:31:37','2026-02-18 21:08:23',0),
(9,'Jelenko Jelenić','Akustični koncert u malom kafiću','Prisutni su mogli uživati u intimnoj atmosferi i sjajnim izvedbama.','Prošli vikend, Zagrebačka Arena bila je ispunjena energijom i glasovima fanova kada je Rock Band izašao na pozornicu. Bend je izveo sve svoje najveće hitove, od novih singlova do klasika koje publika obožava.\r\n\r\nSvjetlosni efekti i vizualni elementi dodatno su pojačali doživljaj, dok su posebni gosti iznenadili publiku izvedbama koje su oduševile sve prisutne.\r\n\r\nAtmosfera je bila nevjerojatna – fanovi su pjevali zajedno s bendom, a plesne koreografije pratili su ritam svake pjesme. Bend je zahvalio publici na podršci i najavio nadolazeće koncerte diljem Hrvatske, obećavajući još nezaboravnih glazbenih večeri.\r\n\r\nNakon koncerta, brojni posjetitelji su podijelili svoje dojmove na društvenim mrežama, hvaleći energiju, izvedbu i profesionalnost benda. Sve u svemu, ovo je bila večer koju će fanovi dugo pamtiti.',2,'2026-02-18 17:37:24','2026-02-18 21:08:26',0);

/*Table structure for table `vijest_slika` */

CREATE TABLE `vijest_slika` (
  `vijest_id` int DEFAULT NULL,
  `slika_ID` int DEFAULT NULL,
  KEY `vijest_id` (`vijest_id`),
  KEY `slika_ID` (`slika_ID`),
  CONSTRAINT `vijest_slika_ibfk_1` FOREIGN KEY (`vijest_id`) REFERENCES `vijest` (`id`),
  CONSTRAINT `vijest_slika_ibfk_2` FOREIGN KEY (`slika_ID`) REFERENCES `slika` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `vijest_slika` */

insert  into `vijest_slika`(`vijest_id`,`slika_ID`) values 
(1,1),
(1,2),
(1,3);

/*Table structure for table `zanr` */

CREATE TABLE `zanr` (
  `id` int NOT NULL AUTO_INCREMENT,
  `naziv` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `zanr` */

insert  into `zanr`(`id`,`naziv`) values 
(1,'Pop'),
(2,'Rock'),
(3,'Folk'),
(4,'Techno'),
(5,'Dance'),
(6,'Rap'),
(7,'Trap'),
(8,'Trash');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
