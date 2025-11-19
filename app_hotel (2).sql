-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : ven. 14 nov. 2025 à 18:44
-- Version du serveur : 9.1.0
-- Version de PHP : 8.4.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `app_hotel`
--

-- --------------------------------------------------------

--
-- Structure de la table `albums`
--

DROP TABLE IF EXISTS `albums`;
CREATE TABLE IF NOT EXISTS `albums` (
  `code_album` varchar(100) NOT NULL,
  `titre_album` varchar(100) NOT NULL,
  `photo_album` longblob NOT NULL,
  `type_photo` varchar(100) NOT NULL,
  `matricule` varchar(100) NOT NULL,
  `etat_album` varchar(100) NOT NULL,
  PRIMARY KEY (`code_album`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `chambres`
--

DROP TABLE IF EXISTS `chambres`;
CREATE TABLE IF NOT EXISTS `chambres` (
  `code_chambre` varchar(100) NOT NULL,
  `nom_chambre` varchar(100) NOT NULL,
  `type_chambre` enum('chambre simple','chambre double','chambre vip','chambre suite') NOT NULL,
  `description_chambre` longtext NOT NULL,
  `prix_chambre` decimal(10,2) NOT NULL,
  `etat_chambre` varchar(200) NOT NULL,
  `code_hotel` varchar(200) NOT NULL,
  PRIMARY KEY (`code_chambre`),
  KEY `idx_code_hotel` (`code_hotel`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `chambres`
--

INSERT INTO `chambres` (`code_chambre`, `nom_chambre`, `type_chambre`, `description_chambre`, `prix_chambre`, `etat_chambre`, `code_hotel`) VALUES
('Culpa ratione non la', 'Eu ut vel sint nisi', 'chambre suite', 'Proident elit elit', 25000.00, 'réservée', 'Voluptas magna obcae'),
('Eveniet minima dolo', 'Rerum in libero aspe', 'chambre double', 'Nesciunt excepteur ', 0.00, 'occupée', 'Voluptas magna obcae'),
('Laboris numquam vita', 'Ut amet cum dolores', 'chambre double', 'Alias sit vitae dolo', 2000.00, 'réservée', 'Voluptas magna obcae'),
('CH001', 'Suite Présidentielle', 'chambre suite', '200m², jacuzzi, vue sur la ville', 250000.00, 'disponible', 'HOT001'),
('CH002', 'Chambre VIP', 'chambre vip', 'Lit king, balcon privé', 120000.00, 'occupé', 'HOT001'),
('CH003', 'Chambre Double', 'chambre double', '2 lits simples, bureau', 75000.00, 'réservé', 'HOT001'),
('CH004', 'Chambre Simple', 'chambre simple', 'Lit simple, WiFi', 45000.00, 'disponible', 'HOT001'),
('CH005', 'Chambre Simple', 'chambre simple', 'Lit simple, vue jardin', 45000.00, 'disponible', 'HOT001'),
('CH006', 'Suite Deluxe', 'chambre suite', 'Avec balcon sur mer', 180000.00, 'occupé', 'HOT002'),
('CH007', 'Chambre Double', 'chambre double', 'Climatisation, TV', 65000.00, 'disponible', 'HOT002'),
('CH008', 'Chambre Double', 'chambre double', 'Vue rue', 60000.00, 'réservé', 'HOT002'),
('CH009', 'Chambre Simple', 'chambre simple', 'Économique', 35000.00, 'disponible', 'HOT002'),
('CH010', 'Chambre Simple', 'chambre simple', 'Étudiants', 30000.00, 'disponible', 'HOT002'),
('CH011', 'Chambre VIP', 'chambre vip', 'Vue lac, terrasse', 90000.00, 'disponible', 'HOT003'),
('CH012', 'Chambre Double', 'chambre double', 'Calme, moustiquaire', 50000.00, 'occupé', 'HOT003'),
('CH013', 'Chambre Double', 'chambre double', 'Familiale', 55000.00, 'réservé', 'HOT003'),
('CH014', 'Chambre Simple', 'chambre simple', 'Basique', 25000.00, 'disponible', 'HOT003'),
('CH015', 'Chambre Simple', 'chambre simple', 'Vue montagne', 28000.00, 'disponible', 'HOT003');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

DROP TABLE IF EXISTS `clients`;
CREATE TABLE IF NOT EXISTS `clients` (
  `code_client` varchar(100) NOT NULL,
  `nom_prenom_client` varchar(100) NOT NULL,
  `date_naissance_client` date NOT NULL,
  `lieu_naissance_client` varchar(100) NOT NULL,
  `sexe_client` varchar(100) NOT NULL,
  `nationalite_client` varchar(100) NOT NULL,
  `situation_matrimoniale_client` varchar(100) NOT NULL,
  `nombre_enfant_client` varchar(100) NOT NULL,
  `telephone_client` varchar(100) NOT NULL,
  `email_client` varchar(100) NOT NULL,
  `pays_client` varchar(100) NOT NULL,
  `ville_client` varchar(100) NOT NULL,
  `adresse_client` varchar(100) NOT NULL,
  `quartier_client` varchar(100) NOT NULL,
  `type_client` varchar(100) NOT NULL,
  `etat_client` varchar(100) NOT NULL,
  PRIMARY KEY (`code_client`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`code_client`, `nom_prenom_client`, `date_naissance_client`, `lieu_naissance_client`, `sexe_client`, `nationalite_client`, `situation_matrimoniale_client`, `nombre_enfant_client`, `telephone_client`, `email_client`, `pays_client`, `ville_client`, `adresse_client`, `quartier_client`, `type_client`, `etat_client`) VALUES
('CL001', 'Jean Dupont', '1985-03-15', 'Paris', 'Masculin', 'France', 'Marié', '2', '+33 6 12 34 56 78', 'jean.dupont@email.fr', 'France', 'Paris', '12 Rue de la Paix', '75002', 'Touriste', 'actif'),
('CL002', 'Aminata Sow', '1992-07-22', 'Dakar', 'Féminin', 'Sénégal', 'Célibataire', '0', '+221 77 123 45 67', 'aminata.sow@gmail.com', 'Sénégal', 'Dakar', 'Cité Keur Gorgui', 'Keur Gorgui', 'Affaires', 'actif'),
('CL003', 'Paul Mballa', '1978-11-30', 'Yaoundé', 'Masculin', 'Cameroun', 'Marié', '3', '+237 699 88 77 66', 'paul.mballa@camtel.cm', 'Cameroun', 'Yaoundé', 'BP 1234', 'Mvan', 'Local', 'actif'),
('CL004', 'Fatima Ali', '1990-05-10', 'Lagos', 'Féminin', 'Nigeria', 'Célibataire', '1', '+234 803 456 7890', 'fatima.ali@yahoo.com', 'Nigeria', 'Lagos', 'Victoria Island', 'VI', 'Touriste', 'actif'),
('CL005', 'Li Wei', '1988-09-18', 'Shanghai', 'Masculin', 'Chine', 'Marié', '1', '+86 139 1234 5678', 'liwei@china.com', 'Chine', 'Shanghai', 'Pudong', 'Pudong', 'Affaires', 'actif'),
('CL006', 'Marie Ngo', '1995-02-25', 'Bafoussam', 'Féminin', 'Cameroun', 'Célibataire', '0', '+237 677 55 44 33', 'marie.ngo@gmail.com', 'Cameroun', 'Bafoussam', 'Quartier Résidentiel', 'Tam-Tam', 'Local', 'actif'),
('CL007', 'John Smith', '1980-12-01', 'New York', 'Masculin', 'USA', 'Divorcé', '2', '+1 555 123 4567', 'john.smith@usa.com', 'USA', 'New York', '5th Avenue', 'Manhattan', 'Touriste', 'actif'),
('CL008', 'Sophie Martin', '1993-06-14', 'Lyon', 'Féminin', 'France', 'Célibataire', '0', '+33 6 99 88 77 66', 'sophie.martin@email.fr', 'France', 'Lyon', 'Rue Victor Hugo', '69002', 'Étudiante', 'actif'),
('CL009', 'Emmanuel Njoya', '1982-04-05', 'Foumban', 'Masculin', 'Cameroun', 'Marié', '4', '+237 694 12 34 56', 'njoya.emmanuel@live.com', 'Cameroun', 'Foumban', 'Palais Royal', 'Centre', 'Local', 'actif'),
('CL010', 'Aisha Bello', '1991-08-20', 'Abuja', 'Féminin', 'Nigeria', 'Marié', '1', '+234 812 345 6789', 'aisha.bello@gmail.com', 'Nigeria', 'Abuja', 'Wuse Zone 5', 'Wuse', 'Affaires', 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

DROP TABLE IF EXISTS `documents`;
CREATE TABLE IF NOT EXISTS `documents` (
  `code_document` varchar(100) NOT NULL,
  `titre_document` varchar(100) NOT NULL,
  `numero_document` varchar(100) NOT NULL,
  `date_delivrance_document` date NOT NULL,
  `date_expiration_document` date NOT NULL,
  `observation_document` longtext NOT NULL,
  `etat_document` varchar(100) NOT NULL,
  `code_client` varchar(100) NOT NULL,
  PRIMARY KEY (`code_document`),
  UNIQUE KEY `code_client` (`code_client`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `factures`
--

DROP TABLE IF EXISTS `factures`;
CREATE TABLE IF NOT EXISTS `factures` (
  `code_facture` varchar(100) NOT NULL,
  `titre_facture` varchar(100) NOT NULL,
  `date_facture` date NOT NULL,
  `montant_ht` varchar(100) NOT NULL,
  `taux_taxes` varchar(100) NOT NULL,
  `type_taxes` varchar(100) NOT NULL,
  `montant_ttc` varchar(10) NOT NULL,
  `etat_facture` varchar(100) NOT NULL,
  `code_client` varchar(100) NOT NULL,
  PRIMARY KEY (`code_facture`),
  UNIQUE KEY `code_client` (`code_client`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `factures`
--

INSERT INTO `factures` (`code_facture`, `titre_facture`, `date_facture`, `montant_ht`, `taux_taxes`, `type_taxes`, `montant_ttc`, `etat_facture`, `code_client`) VALUES
('Autem non aut fugiat', 'Est incidunt debiti', '2018-02-17', '50', '59', 'Totam minima saepe d', '87', 'en attente', 'Dignissimos consequa'),
('FAC001', 'Séjour Jean Dupont', '2025-11-10', '250000', '19.25', 'TVA', '298125', 'payée', 'CL001'),
('FAC002', 'Séjour Aminata Sow', '2025-11-12', '180000', '19.25', 'TVA', '214650', 'payée', 'CL002'),
('FAC003', 'Réservation Paul Mballa', '2025-11-08', '75000', '19.25', 'TVA', '89438', 'en attente', 'CL003'),
('FAC004', 'Séjour Fatima Ali', '2025-11-11', '90000', '19.25', 'TVA', '107325', 'payée', 'CL004'),
('FAC005', 'Séjour Li Wei', '2025-11-13', '120000', '19.25', 'TVA', '143100', 'payée', 'CL005'),
('FAC006', 'Séjour Marie Ngo', '2025-11-09', '50000', '19.25', 'TVA', '59625', 'payée', 'CL006'),
('FAC007', 'Séjour John Smith', '2025-11-14', '65000', '19.25', 'TVA', '77531', 'en attente', 'CL007'),
('FAC008', 'Séjour Sophie Martin', '2025-11-07', '45000', '19.25', 'TVA', '53663', 'payée', 'CL008'),
('FAC009', 'Séjour Emmanuel Njoya', '2025-11-06', '55000', '19.25', 'TVA', '65588', 'payée', 'CL009'),
('FAC010', 'Séjour Aisha Bello', '2025-11-15', '60000', '19.25', 'TVA', '71550', 'en attente', 'CL010');

-- --------------------------------------------------------

--
-- Structure de la table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
CREATE TABLE IF NOT EXISTS `hotels` (
  `code_hotel` varchar(100) NOT NULL,
  `nom_hotel` varchar(100) NOT NULL,
  `type_hotel` varchar(100) NOT NULL,
  `latitude_hotel` varchar(100) NOT NULL,
  `longitude_hotel` varchar(100) NOT NULL,
  `pays_hotel` varchar(100) NOT NULL,
  `ville_hotel` varchar(100) NOT NULL,
  `quartier_hotel` varchar(100) NOT NULL,
  `adresse_hotel` varchar(100) NOT NULL,
  `telephone_hotel` varchar(100) NOT NULL,
  `email_hotel` varchar(100) NOT NULL,
  `observation_hotel` longtext NOT NULL,
  `etat_hotel` varchar(100) NOT NULL,
  PRIMARY KEY (`code_hotel`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `hotels`
--

INSERT INTO `hotels` (`code_hotel`, `nom_hotel`, `type_hotel`, `latitude_hotel`, `longitude_hotel`, `pays_hotel`, `ville_hotel`, `quartier_hotel`, `adresse_hotel`, `telephone_hotel`, `email_hotel`, `observation_hotel`, `etat_hotel`) VALUES
('Voluptas magna obcae', 'Commodi est facilis', 'Molestiae cumque eos', 'Consequatur quas dis', 'Consequatur magnam kk', 'Nostrud voluptatem', 'Ad voluptatem in fa', 'Earum id non saepe s', 'Quisquam consequatur', '+1 (656) 126-4256', 'sewecot@mailinator.com', 'Laboriosam magna qu', ''),
('ran225', 'RAN hotel', 'jsp', '876546', '987654', 'Côte d\'ivoire', 'Bouaké', 'Stade', 'rtyuhnbdvfcs', '098765323', 'ranhotel367@gmail.com', 'lorem', 'Actif'),
('HOT001', 'Hilton Yaoundé', '5 étoiles', '3.8667', '11.5167', 'Cameroun', 'Yaoundé', 'Centre Ville', 'Boulevard du 20 Mai', '+237 222 20 00 00', 'contact@hiltonyaounde.cm', 'Hôtel de luxe avec piscine et spa', 'actif'),
('HOT002', 'Hotel Le Paradis', '3 étoiles', '4.0511', '9.7679', 'Cameroun', 'Douala', 'Akwa', 'Rue de la Joie, Akwa', '+237 233 42 11 22', 'info@leparadis.cm', 'Proche du port, WiFi gratuit', 'actif'),
('HOT003', 'Auberge du Lac', '2 étoiles', '5.4667', '10.4167', 'Cameroun', 'Bafoussam', 'Centre', 'Route de Foumban', '+237 234 44 55 66', 'contact@aubergedulac.cm', 'Vue sur le lac, calme', 'actif');

-- --------------------------------------------------------

--
-- Structure de la table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
CREATE TABLE IF NOT EXISTS `reservations` (
  `numero_reservation` varchar(100) NOT NULL,
  `date_reservation` date NOT NULL,
  `heure_reservation` time(6) NOT NULL,
  `date_debut_entre` date NOT NULL,
  `date_fin_entre` date NOT NULL,
  `date_debut_sortie` date NOT NULL,
  `date_fin_sortie` date NOT NULL,
  `type_reservation` varchar(100) NOT NULL,
  `code_chambre` varchar(100) NOT NULL,
  `code_client` varchar(100) NOT NULL,
  `code_facture` varchar(100) NOT NULL,
  `duree_jours` varchar(100) NOT NULL,
  `prix_chambre` varchar(100) NOT NULL,
  `montant_reservation` varchar(100) NOT NULL,
  `statut_reservation` enum('libre','occupé','réservé','') NOT NULL,
  `observation_reservation` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `etat_reservation` enum('actif','inactif','en cours','') NOT NULL,
  PRIMARY KEY (`numero_reservation`),
  UNIQUE KEY `code_chambre` (`code_chambre`),
  UNIQUE KEY `code_client` (`code_client`),
  UNIQUE KEY `code_facture` (`code_facture`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `reservations`
--

INSERT INTO `reservations` (`numero_reservation`, `date_reservation`, `heure_reservation`, `date_debut_entre`, `date_fin_entre`, `date_debut_sortie`, `date_fin_sortie`, `type_reservation`, `code_chambre`, `code_client`, `code_facture`, `duree_jours`, `prix_chambre`, `montant_reservation`, `statut_reservation`, `observation_reservation`, `etat_reservation`) VALUES
('RES001', '2025-11-10', '14:30:00.000000', '2025-11-10', '2025-11-13', '2025-11-13', '2025-11-13', 'Nuitée', 'CH001', 'CL001', 'FAC001', '3', '250000', '750000', 'occupé', 'Client VIP, petit-déjeuner inclus', 'actif'),
('RES002', '2025-11-12', '09:15:00.000000', '2025-11-12', '2025-11-15', '2025-11-15', '2025-11-15', 'Nuitée', 'CH006', 'CL002', 'FAC002', '3', '180000', '540000', 'occupé', 'Chambre avec vue', 'actif'),
('RES003', '2025-11-08', '18:00:00.000000', '2025-11-14', '2025-11-16', '2025-11-16', '2025-11-16', 'Nuitée', 'CH003', 'CL003', 'FAC003', '2', '75000', '150000', 'réservé', 'Paiement à l’arrivée', 'en cours'),
('RES004', '2025-11-11', '11:45:00.000000', '2025-11-11', '2025-11-14', '2025-11-14', '2025-11-14', 'Nuitée', 'CH011', 'CL004', 'FAC004', '3', '90000', '270000', 'occupé', 'Client régulier', 'actif'),
('RES005', '2025-11-13', '16:20:00.000000', '2025-11-13', '2025-11-16', '2025-11-16', '2025-11-16', 'Nuitée', 'CH002', 'CL005', 'FAC005', '3', '120000', '360000', 'occupé', 'Conférence', 'actif'),
('RES006', '2025-11-09', '10:00:00.000000', '2025-11-09', '2025-11-11', '2025-11-11', '2025-11-11', 'Nuitée', 'CH012', 'CL006', 'FAC006', '2', '50000', '100000', 'occupé', 'Anniversaire', 'actif'),
('RES007', '2025-11-14', '13:30:00.000000', '2025-11-15', '2025-11-17', '2025-11-17', '2025-11-17', 'Nuitée', 'CH007', 'CL007', 'FAC007', '2', '65000', '130000', 'réservé', 'En attente de paiement', 'en cours'),
('RES008', '2025-11-07', '08:45:00.000000', '2025-11-07', '2025-11-09', '2025-11-09', '2025-11-09', 'Nuitée', 'CH004', 'CL008', 'FAC008', '2', '45000', '90000', 'occupé', 'Étudiante en stage', 'actif'),
('RES009', '2025-11-06', '17:00:00.000000', '2025-11-06', '2025-11-08', '2025-11-08', '2025-11-08', 'Nuitée', 'CH013', 'CL009', 'FAC009', '2', '55000', '110000', 'occupé', 'Famille', 'actif'),
('RES010', '2025-11-15', '12:00:00.000000', '2025-11-16', '2025-11-18', '2025-11-18', '2025-11-18', 'Nuitée', 'CH008', 'CL010', 'FAC010', '2', '60000', '120000', 'réservé', 'Réservation anticipée', 'en cours');

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
CREATE TABLE IF NOT EXISTS `transactions` (
  `numero_transaction` varchar(100) NOT NULL,
  `date_transaction` date NOT NULL,
  `heure_transaction` time(6) NOT NULL,
  `montant_transaction` decimal(10,2) NOT NULL,
  `frais_transaction` decimal(10,2) NOT NULL,
  `montant_total` decimal(10,2) NOT NULL,
  `expediteur` varchar(100) NOT NULL,
  `destinataire` varchar(100) NOT NULL,
  `type_transaction` varchar(100) NOT NULL,
  `objet_transaction` varchar(100) NOT NULL,
  `mode_reglement` varchar(100) NOT NULL,
  `numero_reglement` varchar(100) NOT NULL,
  `reference_reglement` varchar(100) NOT NULL,
  `utilisateur_id` varchar(100) NOT NULL,
  `code_facture` varchar(100) NOT NULL,
  `etat_transaction` enum('Succès','Echec','En attente') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'En attente',
  PRIMARY KEY (`numero_transaction`),
  UNIQUE KEY `code_facture` (`code_facture`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `transactions`
--

INSERT INTO `transactions` (`numero_transaction`, `date_transaction`, `heure_transaction`, `montant_transaction`, `frais_transaction`, `montant_total`, `expediteur`, `destinataire`, `type_transaction`, `objet_transaction`, `mode_reglement`, `numero_reglement`, `reference_reglement`, `utilisateur_id`, `code_facture`, `etat_transaction`) VALUES
('TRX001', '2025-11-10', '15:00:00.000000', 298125.00, 5000.00, 303125.00, 'Jean Dupont', 'Hilton Yaoundé', 'Paiement', 'Séjour suite', 'Orange Money', 'OM123456789', 'REF-HILTON-001', 'USR001', 'FAC001', 'Succès'),
('TRX002', '2025-11-12', '10:30:00.000000', 214650.00, 3000.00, 217650.00, 'Aminata Sow', 'Hotel Le Paradis', 'Paiement', 'Séjour deluxe', 'Mobile Money', 'MM987654321', 'REF-PARADIS-002', 'USR002', 'FAC002', 'Succès'),
('TRX003', '2025-11-11', '12:15:00.000000', 107325.00, 2000.00, 109325.00, 'Fatima Ali', 'Auberge du Lac', 'Paiement', 'Séjour VIP', 'Espèces', 'N/A', 'ESP-003', 'USR003', 'FAC004', 'Succès');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `utilisateur_id` varchar(100) NOT NULL,
  `nom_prenom` varchar(100) NOT NULL,
  `login` varchar(100) NOT NULL,
  `mdp` varchar(100) NOT NULL,
  `telephone` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` varchar(100) NOT NULL,
  `photo` longblob NOT NULL,
  `type_photo` varchar(100) NOT NULL,
  `etat` varchar(100) NOT NULL,
  PRIMARY KEY (`utilisateur_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`utilisateur_id`, `nom_prenom`, `login`, `mdp`, `telephone`, `email`, `role`, `photo`, `type_photo`, `etat`) VALUES
('1', 'DDDD', '1', '1', '1', '1', 'Superviseur', '', '', 'Actif');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
