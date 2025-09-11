-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2025 at 11:24 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `educational_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `instructor` varchar(255) NOT NULL,
  `videos` varchar(255) NOT NULL,
  `count` int(11) NOT NULL,
  `description` text NOT NULL,
  `category` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `title`, `instructor`, `videos`, `count`, `description`, `category`) VALUES
(1, 'PhotoShop_1', 'يلا نتعلم فوتوشوب من الصفر Adobe Photoshop 2021', 'Mostafa Makram', 'https://www.youtube.com/embed/0DEa_aIH6es?list=PLZ5zEGbaMXXWsB4rL674dSs3K4B_95pOk', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 0),
(4, 'PhotoShop_2', 'كورس فوتوشوب كامل للمبتدئين (1-المقدمة) - Photoshop Course for beginners', 'Nour Design', 'https://www.youtube.com/embed/LqeVpcDO3wc?list=PL3u1QOo0h2a4vvznkkBdVKkRHvNTHXp9G', 5, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 0),
(6, 'illustrator_1', 'تعلم أدوبي أليستريتور للمبتدئين ', 'Mostafa Makram', 'https://www.youtube.com/embed/ouDICXmug-M?list=PLZ5zEGbaMXXVg7zXIEqOqHHFOxX3PO0tU', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 0),
(7, 'illustrator_2', 'Adobe illustrator CC Course', 'Amr atalla', 'https://www.youtube.com/embed/agpFGqIA1zc?list=PLg9ps5Gu0MiC_T2Spv3tMmmQjhpCrKC7Z', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 0),
(9, 'Aftereffect_1', ' Adobe After Effects CC 2015', 'Mostafa Makram', 'https://www.youtube.com/embed/uwAu5X_-7kQ?list=PLZ5zEGbaMXXWaWA35YyocBd5djZPLaTsX', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 0),
(10, 'Aftereffect_2', 'Adobe After Effects Course', 'Amr atalla', 'https://www.youtube.com/embed/XvsRsq5fx9w?list=PLg9ps5Gu0MiANa46_HgzOibsysnBZRtPx', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 0),
(11, 'Premiere_1', 'Adobe Premiere Pro 2021', 'Mostafa Makram', 'https://www.youtube.com/embed/9Hf-OQ-MZ4A?list=PLZ5zEGbaMXXXAr0Kz16KjinCUT7gvSqHY', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 0),
(12, 'Premiere_2', 'Adobe Premiere Pro CC Course', 'Amr atalla', 'https://www.youtube.com/embed/LEqgRPA0U3Y?list=PLg9ps5Gu0MiDSuyZDiQycCJdjTiWNPjxI', 9, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 0),
(13, 'HtML', 'تعلم HTMLوماذا تحتاج لتتعلم', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/6QAELgirvjs?list=PLDoPjvoNmBAw_t_XWUFbBX-c9MafPk9ji', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Ipsam aspernatur nesciunt pariatur ullam repellat et repudiandae voluptatum rem modi1', 1),
(14, 'CSS_1', 'Learn CSS In Arabic 2021', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/X1ulCwyhCVM?list=PLDoPjvoNmBAzjsz06gkzlSrlev53MGIKe', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 0),
(15, 'CSS_2', 'css بالعربي تعلم ', 'Abdelrahman Gamal', 'https://www.youtube.com/embed/_QO55W7KPmI?list=PLknwEmKsW8Os7rKViMCL8x6irVJT7McSS', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 0),
(16, 'Java Script', 'Learn JavaScript In Arabic 2021', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/GM6dQBmc-Xg?list=PLDoPjvoNmBAx3kiplQR_oeDqLDBUDYwVv', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(17, 'Jquery', ' jQuery In Arabic ', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/JLm1ELLqJkA?list=PLDoPjvoNmBAwXDFEEpc8TT6MFbDAC5XNB', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(18, 'BoootStrap', 'Bootstrap 5  مقدمة عن الدورة التعليمية وتهيئة المشروع', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/9mdGUKFu5OQ?list=PLDoPjvoNmBAyvm7f--dc6XqkpfDcen_vQ', 3, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(19, 'PHP', 'Learn PHP 8 In Arabic 2022 ', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/xcg9qq6SZ0w?list=PLDoPjvoNmBAy41u35AqJUrI-H83DObUDq', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(20, 'MY-SQL', 'MY-SQL تعلم ال ', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/DftlOK7fCtc?list=PLDoPjvoNmBAz6DT8SzQ1CODJTH-NIA7R9', 3, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(21, 'PHP & My-SQL تجميعه دورات عن', ' بالعربي للمبتدئين  دورة تعلم PHP MySQL', 'coder Shiyar', 'https://www.youtube.com/embed/EBacMdA7id0?list=PLMTdZ61eBnyrUuvaVAsnGBQdLuNDGlxEg', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(22, 'OOP', 'Introduction to Object Oriented Programming', 'Codezilla', 'https://www.youtube.com/embed/fK2lLVqc8UY?list=PLuXY3ddo_8nzUrgCyaX_WEIJljx_We-c1', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(23, 'Laravel', 'Laravel how to learn?', 'Osama Mohamed. Elzero', 'https://www.youtube.com/embed/bXjRQM_VK_I?list=PLDoPjvoNmBAy_mAhY0x8cHf8oSGPKsEKP', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 1),
(25, 'Co Space Edu', 'ورشة عمل الواقع الافتراضي في موقع Cospaces Edu', 'حنان بنت محمد', 'https://www.youtube.com/embed/A2Yl95yYrT0?list=PLwVby6khJkrpdQ107slpx5qCmfyXidshc', 1, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(27, 'Adobe Captivate', 'مقدمة دورة تصميم تطبيقات تعليمية', 'mostafa chaoui', 'https://www.youtube.com/embed/mGokQkd3URs?list=PLzP96yw5bTpy_yCvsX_CbUFpUm-sZnPrU', 5, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(28, 'Articulate Storyline', 'دورة تعلم ستوري لاين بالعربي', 'Instructional Design ', 'https://www.youtube.com/embed/eiX6hMyFfD4?list=PLHfJ2y-vQKwREetGnwHeDrwdxqe7_p7Pl', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(29, 'Scratch', ' Scratch شرح برنامج سكراتش ', 'Ahmed Saad', 'https://www.youtube.com/embed/oBMjMU1a-vY?list=PLAmzEzwFOgbo2CQG8HW0173SOrn37YOfR', 3, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(30, 'Blender', 'Blender tutorial', 'MOHAMMED ALTURKI', 'https://www.youtube.com/embed/TdKQDTDfpCk?list=PL4rJWNkyjYTexBRIATJg6JD5feiPs5em-', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(31, 'Quiz Creator', 'شرح برنامج  صانع الإختبارات الإلكترونيه QUIZ', 'Eslam Mohamed', 'https://www.youtube.com/embed/nE-frOx9MZk?list=PLI5JulOvdBmSFTkMsaqYjrQlIydXjEJwl', 3, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(32, 'MIT App Inventor', ' كورس عمل تطبيقات اندرويد', 'Taha Tech', 'https://www.youtube.com/embed/yy0TM1nJC_w?list=PLw6RVYkZrzLOu0QC8MVmDu_8PkT996gd7', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(33, 'Microsoft Access', 'الفيديو لدورة احتراف برنامج مايكروسوفت أكسيس', 'ALMUNTHIR SAFFAN', 'https://www.youtube.com/embed/I5B2G1At_lA?list=PLof3yw6ZFPFgJ64ioThh8IR_X9Rc6i0Zk', 3, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(34, 'Microsoft PowerPoint', ' Power Point باور بوينت شرائح عروض تقديمية  بداية الروعة و الاحترافية و الابداع', 'Hassouna Academy', 'https://www.youtube.com/embed/8wjjJWKXEYo?list=PLHIfW1KZRIflvbwQMS0XOcbcvq5Qn1ovy', 2, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(35, 'Microsoft Teams', 'الشرح الكامل لبرنامج ميكروسوفت تيمز', 'Infology', 'https://www.youtube.com/embed/E7d8gU3VzhA?list=PLli7jBiEhEht40V7Pq2BFIHR0VKzTiPK0', 3, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(36, 'Microsoft Word', 'تعلم برنامج الوورد بكل سهوله للمبتدئين  word', 'Mohamed Qonswa', 'https://www.youtube.com/embed/xFKGAyou5jo?list=PL9DWh3cmLYo0UcEaVug2mzvbAou0A8843', 4, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(37, 'Microsoft Out-Look', 'outlook افضل شرح ل ', 'مواقف غريبه و عجيبه', 'https://www.youtube.com/embed/178nU5buT1w?list=PLBpQw9dQTXBsoYqOno9qn6wnK0u3aSBgc', 6, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(38, 'Microsoft Excel', 'بدورة احتراف برنامج الإكسل 2016', 'ALMUNTHIR SAFFAN', 'https://www.youtube.com/embed/vKGkSwbja2U?list=PLof3yw6ZFPFjik6ifGwXs68DLS60OPHYM', 5, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(39, 'Microsoft Publisher', 'Publisher  Interface ', 'Mostafa AOUINATI', 'https://www.youtube.com/embed/PhD0VGS3QUI?list=PLctYbhcmuWwxmtOjJRUSOEZwMy__DnfWe', 6, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2),
(40, 'ICDL', 'ICDL Course Ms Office', 'Mamdouh Gouda', 'https://www.youtube.com/embed/_KgiNSouXRg?list=PLgAMlQtL0yOJ4Df5SzKMlLYt7V0dT5Qzt', 5, 'Lorem ipsum dolor sit amet consectetur, adipisicing ', 2);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `status`) VALUES
(1, 'ali', 'ali@bravo.com', 'hi', 'hello', 1),
(4, 'omer khalid', 'omer@mi.com', 'helloo', 'hello people', 1),
(5, 'noha ali', 'noha@gfi.com', 'hi', 'can you help me', 1),
(6, 'zein ahmed', 'zein@jui.com', 'welcome', 'can you help me please', 1),
(7, 'habiba mohamed', 'habiba@huf.com', 'hello sir', 'welcome', 1),
(8, 'mai', 'mai@we.com', 'hello', 'hi admins', 1),
(9, 'hana', 'hana@kjh.com', 'hi', 'welcome user', 0),
(10, 'ahmed', 'ahmed@qw.com', 'hi', 'help me', 1),
(11, 'ghada', 'ghada@gd.com', 'hi', 'how can i help you', 1),
(12, 'ghada', 'ghada@f.com', 'hi', 'can you help me', 1),
(13, 'ghada', 'ghada@fg.com', 'hello', 'help me i have a problem', 1),
(14, 'aya', 'aya@fgh.com', 'hi', 'I have a problem', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL,
  `gender` tinyint(4) NOT NULL,
  `address` varchar(50) NOT NULL,
  `priv` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `gender`, `address`, `priv`) VALUES
(1, 'Ahmed Ali', 'ahmed@bravo.com', '$2y$10$hMDIPOyvJx9295epHJSsU.LkUSKkvpqCu7uKupxWOTi1sQfp1PTfK', 112809399, 0, 'mansour', 1),
(4, 'rana yasser', 'rana@yu.com', '$2y$10$UvzeXhKSjfy8MobAmw9t1Oep8HaWWPZzi5f/fH./m7R3k3CvNJJ7q', 129864859, 1, 'zagazig', 1),
(5, 'Habiba Ahmed', 'habiba@bravo.com', '$2y$10$fybFh4oCGFj9oS27hMfvCehuxUzQFvgj7Zj3PJRLAtdHcMeKibR8i', 2147483647, 1, 'mansoura', 2),
(6, 'Ghada mortada', 'ghada@et.com', '$2y$10$GJb2OxKixtTUTrey7jLIFOAtJII.trS1DL2JyArhscCqCNIX1tobm', 1159458058, 1, 'mansoura', 0),
(7, 'nour hossam', 'nour@bravo.com', '$2y$10$wjscRMwtuRRqCME1xPwEBOQL0eHqKPBThXJp8XK0ONMsgd8E7Lyp6', 1555435694, 1, 'zagazig', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
