Create database nkole-shop_nj_bd;
use nkole-shop_nj_bd;
--
-- Table structure for table `administrateurs`
--

CREATE TABLE `administrateurs` (
  `id` int(10) UNSIGNED NOT NULL,
  `nom_utilisateur` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `date_creation` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `administrateurs` (`id`, `nom_utilisateur`, `mot_de_passe`, `email`, `date_creation`) VALUES
(1, 'nkole', '$2y$10$f/Lrytgs6wACTc2dzz4oke7.7Rw29QSj16FHSEyT0epHel4WZIBEa', 'jeancynkolem@gmail.com', '2025-09-22 20:19:21');
--
-- Table structure for table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_client` varchar(100) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `adresse` text NOT NULL,
  `produits_commande` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `statut` enum('en_attente','livre') DEFAULT 'en_attente',
  `date_commande` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `commandes`
--

INSERT INTO `commandes` (`id`, `nom_client`, `telephone`, `adresse`, `produits_commande`, `total`, `statut`, `date_commande`) VALUES
(23, 'Matalatala nkole', '0815513964', 'Av : basonde nÂ°19, grande-marchÃ©, kikwit', '2 x iPhone 14 plus (800 000 FC)\n', 800000.00, 'livre', '2025-10-13 10:52:01'),
(25, 'edo madidi', '0945464446', 'avenu kwango NÂ°140', '1 x Tecno Pop 10 pro (300 000 FC)\n1 x Huawei Mate 60 Pro+ (320 000 FC)\n', 620000.00, 'en_attente', '2025-10-15 14:19:46'),
(20, 'KUYIVULA ', '0814216507', 'Av gungu ', '1 x Huawei Mate 60 Pro+ (320 000 FC)\n', 320000.00, 'en_attente', '2025-10-12 20:46:32'),
(21, 'Kibula kiniama gÃ©dÃ©on', '0822061642', 'Dela VallÃ©e RÃ©f Eglise Nzambe malamu.', '1 x Huawei Mate 60 Pro+ (320 000 FC)\n', 320000.00, 'en_attente', '2025-10-12 21:03:47'),
(24, 'Sieta', '0828692403', 'Kkt2', '1 x Huawei Enjoy 70 (265 000 FC)\n', 265000.00, 'en_attente', '2025-10-14 10:18:46'),
(0, 'Kuyivula Romanique', '0818467444', 'plateau de ville, Avenue gungu n°20', '1 x Huawei Pura 70 Ultra (300 000 FC)\n', 300000.00, 'en_attente', '2025-10-29 18:29:34'),
(0, 'madidi', '0824792601', 'AV Kwango 56', '1 x Samsung Galaxy M55 5G (280 000 FC)\n', 280000.00, 'en_attente', '2025-10-31 14:58:00'),
(0, 'Mukanda Bienvenu', '0945645446', 'Av baluba n°07', '2 x Huawei P60 Pro (460 000 FC)\n', 460000.00, 'en_attente', '2025-11-26 15:33:31');

-- --------------------------------------------------------

--
-- Table structure for table `produits`
--

CREATE TABLE `produits` (
  `id` int(10) UNSIGNED NOT NULL,
  `marque` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `version` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `date_ajout` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produits`
--

INSERT INTO `produits` (`id`, `marque`, `model`, `version`, `description`, `prix`, `image`, `stock`, `date_ajout`) VALUES
(3, 'Tecno', 'phantom-v-fold', 'version 15', 'c\'est un smartphone original', 240000.00, 'uploads/68e6a0ce69ee0_1759944910.jpg', 5, '2025-10-08 17:35:10'),
(5, 'Tecno', 'Pova 6', 'version 15', 'Concentré sur le gaming et l\'autonomie, avec un design RGB lumineux.', 350000.00, 'uploads/68e80f007dc04_1760038656.jpeg', 10, '2025-10-09 19:37:36'),
(6, 'iPhone', '14 plus', 'version 14', 'Avec le Dynamic Island et un appareil photo principal de 48 MP', 400000.00, 'uploads/68e9472089aeb_1760118560.jpg', 4, '2025-10-09 19:40:16'),
(7, 'iPhone', '15 pro max', 'version 15', 'Offre un grand écran et une longue autonomie', 550000.00, 'uploads/68e9475306690_1760118611.jpg', 3, '2025-10-09 19:42:32'),
(8, 'iPhone', '13 Pro', 'version 13', 'Un flagship toujours très compétitif avec son triple appareil photo.', 370000.00, 'uploads/68e9483fc410e_1760118847.jpg', 4, '2025-10-09 19:43:51'),
(9, 'iPhone', 'X', 'version 13', 'L\'iPhone emblématique qui a introduit l\'écran sans bordure.', 350000.00, 'uploads/68e948881b3e7_1760118920.jpg', 5, '2025-10-09 19:45:18'),
(10, 'Huawei', 'Pura 70 Ultra', 'version 14', 'Le tout dernier flagship de Huawei (sorti en 2024), axé sur la photo avec un capteur rétractable.', 300000.00, 'uploads/68ea6b9d4d55d_1760193437.jpeg', 4, '2025-10-09 19:46:59'),
(11, 'Huawei', 'Mate 60 Pro+', 'version 13', 'Un des smartphones Huawei les plus avancés, avec une connexion satellite.', 320000.00, 'uploads/68ea6979d8d2b_1760192889.jpg', 4, '2025-10-09 19:48:07'),
(12, 'Huawei', 'Nova 12 Ultra', 'version 14', 'Un modèle milieu/haut de gamme tendance, avec un design coloré et de bonnes performances.', 250000.00, 'uploads/68ea6aa2c65cd_1760193186.jpeg', 3, '2025-10-09 19:49:22'),
(13, 'Huawei', 'Enjoy 70', 'version 12', 'Un modèle orienté vers l\'autonomie, très populaire sur les marchés émergents.', 265000.00, 'uploads/68ea690528601_1760192773.jpeg', 4, '2025-10-09 19:50:08'),
(14, 'Huawei', 'P60 Pro', 'version 12', 'Réputé pour son objectif à ouverture variable, un champion de la photographie.', 230000.00, 'uploads/68ea6b219ceaa_1760193313.jpeg', 6, '2025-10-09 19:51:10'),
(15, 'Huawei', 'Mate X5', 'version 14', 'Le smartphone pliable flagship de Huawei, alliant technologie et design.', 290000.00, 'uploads/68ea6a1d0fbea_1760193053.jpeg', 7, '2025-10-09 19:52:04'),
(16, 'Infinix', 'Hot 40 Pro', 'version 14', 'Un champion du gaming abordable avec un écran 120Hz.', 360000.00, 'uploads/68ea6c75b42fd_1760193653.jpeg', 12, '2025-10-09 19:53:24'),
(17, 'Infinix', 'Note 40 Pro+', 'version 14', 'Propose une recharge ultra-rapide et un son JBL immersif.', 300000.00, 'uploads/68ea6cea4f1ac_1760193770.jpeg', 7, '2025-10-09 19:54:09'),
(18, 'Infinix', 'Smart 8 HD', 'version 12', 'L\'entrée de gamme le plus accessible, avec un design dynamique.', 220000.00, 'uploads/68ea6e2b7c74b_1760194091.jpeg', 0, '2025-10-09 19:55:12'),
(19, 'Infinix', 'Hot 30i', 'version 13', 'Un autre best-seller de la série Hot, offrant un bon équilibre.', 240000.00, 'uploads/68ea6c01038d3_1760193537.jpeg', 11, '2025-10-09 19:56:13'),
(20, 'Infinix', 'Smart 10 HD', 'version 14', 'Un milieu de gamme élégant avec une caméra selfie 4K, design froid élégant.', 250000.00, 'uploads/68ea6d655814e_1760193893.jpeg', 10, '2025-10-09 19:58:37'),
(21, 'Itel', ' S23+', 'version 13', 'Un des modèles les plus avancés d\'iTel avec un écran AMOLED.', 220000.00, 'uploads/68ea6ecad5d8d_1760194250.jpeg', 15, '2025-10-09 19:59:50'),
(22, 'Itel', 'A70', 'version 12', 'Connu pour son grand écran et sa grande capacité de stockage à un prix très bas.', 200000.00, 'uploads/68ea6fa502f44_1760194469.jpeg', 10, '2025-10-09 20:00:41'),
(23, 'Itel', 'P40', 'version 12', 'Axé sur l\'autonomie, avec une batterie de grande capacité.', 200000.00, 'uploads/68ea704c93b42_1760194636.jpeg', 4, '2025-10-09 20:01:28'),
(24, 'Itel', 'A60s', 'version 12', 'Un smartphone basique extrêmement abordable et fiable.', 180000.00, 'uploads/68ea6f1833be4_1760194328.jpeg', 5, '2025-10-09 20:02:28'),
(25, 'iPhone', '17 pro', 'version 16', 'Nouveau version ultra RGB, camera à couper le souffle.', 1000000.00, 'uploads/68ea6e7bb7648_1760194171.jpeg', 2, '2025-10-09 20:04:21'),
(26, 'Itel', 'A90', 'version 14', 'Offre une grande expérience visuelle avec son écran HD+.', 210000.00, 'uploads/68ea6feced194_1760194540.jpeg', 3, '2025-10-09 20:05:24'),
(27, 'Itel', 'S24', 'version 14', 'Nouvelles modèles les plus avancés d\'iTel avec un écran AMOLED et un très bon batterie.', 270000.00, 'uploads/68ea70999ea43_1760194713.jpeg', 3, '2025-10-09 20:07:03'),
(28, 'Samsung', 'Galaxy M55 5G', 'version 13', 'Concentré sur l\'autonomie et les performances, très populaire.', 280000.00, 'uploads/68ea71bd9578b_1760195005.jpeg', 3, '2025-10-09 20:08:21'),
(29, 'Samsung', 'Galaxy Z Flip 5', 'version 14', ' Le pliable compact et trendy, avec un grand écran couverture.', 370000.00, 'uploads/68ea74593eaea_1760195673.jpeg', 4, '2025-10-09 20:09:24'),
(30, 'Samsung', 'Galaxy Z Fold5', 'version 14', ' Le smartphone pliable haut de gamme pour la productivité.', 950000.00, 'uploads/68ea74ff4646e_1760195839.jpeg', 5, '2025-10-09 20:10:24'),
(31, 'Samsung', 'Galaxy A15 5G', 'version 13', 'Un excellent smartphone d\'entrée de gamme 5G avec un super écran OLED.', 300000.00, 'uploads/68ea70e74782a_1760194791.jpeg', 7, '2025-10-09 20:11:03'),
(32, 'Samsung', 'Galaxy A55 5G', 'version 14', 'Un best-seller milieu de gamme avec un design premium et de bonnes performances.', 350000.00, 'uploads/68ea71600897e_1760194912.jpeg', 5, '2025-10-09 20:12:00'),
(33, 'Samsung', 'Galaxy S23 FE', 'version 13', 'Une édition \"Fan\" offrant un excellent rapport qualité-prix avec des performances flagship.', 390000.00, 'uploads/68ea7235b2ce7_1760195125.jpeg', 4, '2025-10-09 20:12:41'),
(34, 'Samsung', 'Galaxy S24 Ultra', 'version 14', 'Le fleuron de Samsung, avec le S-Pen et une puissance AI intégrée.', 470000.00, 'uploads/68ea72f026fc4_1760195312.jpeg', 5, '2025-10-09 20:13:29'),
(35, 'Samsung', 'Galaxy S25 Ultra', 'version 15', ' Concentré sur le gaming et l\'autonomie, avec un design RGB lumineux.', 830000.00, 'uploads/68ea738084af3_1760195456.jpeg', 4, '2025-10-09 20:14:57'),
(36, 'Infinix', 'Note 50 Pro+', 'version 15', 'AMOLED incurvé 6,9\", 144 Hz, HDR10+. Quadruple 200 MP principal, zoom optique 5x. 5500 mAh, charge ultra-rapide 100W.', 400000.00, 'uploads/68ea76db3db97_1760196315.jpeg', 5, '2025-10-11 15:25:15'),
(37, 'Infinix', 'Infinix Hot 50 Ultra', 'version 14', 'AMOLED 6,8\", 120 Hz. 108 MP + ultra grand-angle + capteur profondeur, 6500 mAh.\r\n', 350000.00, 'uploads/68ea77806b467_1760196480.jpeg', 6, '2025-10-11 15:28:00'),
(38, 'Tecno', 'X2 Pro', 'version 14', 'Version améliorée avec un module photo rétractable 50 MP, idéal pour les portraits professionnels. Design premium et puissance accrue.', 500000.00, 'uploads/68ea7d0131103_1760197889.jpeg', 4, '2025-10-11 15:51:29'),
(39, 'Tecno', 'Spark 30 pro', 'version 14', 'Série Spark toujours populaire en Afrique, écran 6,6\", batterie 5000 mAh, caméra 50 MP. Excellent rapport qualité/prix.', 600000.00, 'uploads/68ea7daab5212_1760198058.jpeg', 4, '2025-10-11 15:54:18'),
(40, 'Tecno', 'Pop 10 pro', 'version 14', 'Entrée de gamme très accessible, pensé pour les débutants. Écran HD+, 2/3 Go RAM, batterie longue durée.', 300000.00, 'uploads/68ea7e3f31b2e_1760198207.jpeg', 7, '2025-10-11 15:56:47'),
(41, 'Tecno', 'Pop 9 pro', 'version 14', 'Écran 6,6\" HD+, Android 14 (HiOS 14). Processeur Unisoc T606, 4 Go RAM (ext. 8 Go), 64/128 Go stockage, Caméra arrière 13 MP + AI, Batterie 5000 mAh, charge 18W, 4G LTE.', 230000.00, 'uploads/68ea7fb64fc76_1760198582.jpeg', 10, '2025-10-11 16:03:02'),
(42, 'iPhone', '12 Pro Max', 'version 13', 'Écran Super Retina XDR OLED 6,7\", HDR10, Dolby Vision. Processeur A14 Bionic, 5G. triple 12 MP. ~3687 mAh, charge rapide 20W. 128 Go, 256 Go, 512 Go', 400000.00, 'uploads/68ea80de7b7a1_1760198878.jpeg', 2, '2025-10-11 16:07:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

