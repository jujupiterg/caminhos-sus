-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: caminhos_sus_teste
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.22.04.6

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `codigos_acesso`
--

DROP TABLE IF EXISTS `codigos_acesso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `codigos_acesso` (
  `id_codigo` int NOT NULL AUTO_INCREMENT,
  `id_paciente` int NOT NULL,
  `codigo_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiracao` datetime NOT NULL,
  `utilizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id_codigo`),
  KEY `id_paciente` (`id_paciente`),
  KEY `idx_codigos_validade` (`utilizado_em`,`expiracao`),
  CONSTRAINT `codigos_acesso_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_paciente`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `codigos_acesso`
--

LOCK TABLES `codigos_acesso` WRITE;
/*!40000 ALTER TABLE `codigos_acesso` DISABLE KEYS */;
/*!40000 ALTER TABLE `codigos_acesso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `especialidades`
--

DROP TABLE IF EXISTS `especialidades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `especialidades` (
  `id_especialidade` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Especialidade Médica',
  `descricao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_especialidade`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `especialidades`
--

LOCK TABLES `especialidades` WRITE;
/*!40000 ALTER TABLE `especialidades` DISABLE KEYS */;
INSERT INTO `especialidades` VALUES (1,'Cardiologia','Especialidade Médica','Atendimento especializado em saúde cardiovascular',1),(2,'Dermatologia','Especialidade Médica','Atendimento especializado em saúde da pele',1),(3,'Oftalmologia','Especialidade Médica','Atendimento especializado em saúde ocular',1),(4,'Endocrinologia e Metabologia','Especialidade Médica',NULL,1),(5,'Neurologia','Especialidade Médica',NULL,1),(6,'Ortopedia e Traumatologia','Especialidade Médica',NULL,1),(7,'Ginecologia e Obstetrícia','Especialidade Médica',NULL,1),(8,'Urologia','Especialidade Médica',NULL,1),(9,'Otorrinolaringologia','Especialidade Médica',NULL,1),(10,'Pneumologia','Especialidade Médica',NULL,1),(11,'Gastroenterologia','Especialidade Médica',NULL,1),(12,'Reumatologia','Especialidade Médica',NULL,1),(13,'Nefrologia','Especialidade Médica',NULL,1),(14,'Hematologia','Especialidade Médica',NULL,1),(15,'Infectologia','Especialidade Médica',NULL,1),(16,'Mastologia','Especialidade Médica',NULL,1),(17,'Psiquiatria','Especialidade Médica',NULL,1),(18,'Cirurgia Geral / Ambulatorial','Especialidade Médica',NULL,1),(19,'Cirurgia Vascular','Especialidade Médica',NULL,1),(20,'Proctologia / Coloproctologia','Especialidade Médica',NULL,1),(21,'Endodontia','Odontologia Especializada',NULL,1),(22,'Periodontia','Odontologia Especializada',NULL,1),(23,'Cirurgia Bucomaxilofacial','Odontologia Especializada',NULL,1),(24,'Estomatologia / Diagnóstico Bucal','Odontologia Especializada',NULL,1),(25,'Atendimento Odontológico a PNE','Odontologia Especializada',NULL,1),(26,'Fisioterapia Ambulatorial','Multiprofissional',NULL,1),(27,'Fonoaudiologia','Multiprofissional',NULL,1),(28,'Terapia Ocupacional','Multiprofissional',NULL,1),(29,'Nutrição Clínica','Multiprofissional',NULL,1),(30,'Psicologia Ambulatorial','Multiprofissional',NULL,1),(31,'Ultrassonografia Geral / Doppler','Exame / Apoio Diagnóstico',NULL,1),(32,'Ecocardiograma','Exame / Apoio Diagnóstico',NULL,1),(33,'Eletrocardiograma / Holter / MAPA','Exame / Apoio Diagnóstico',NULL,1),(34,'Mamografia','Exame / Apoio Diagnóstico',NULL,1),(35,'Tomografia Computadorizada','Exame / Apoio Diagnóstico',NULL,1),(36,'Ressonância Magnética','Exame / Apoio Diagnóstico',NULL,1),(37,'Endoscopia Digestiva Alta','Exame / Apoio Diagnóstico',NULL,1),(38,'Colonoscopia','Exame / Apoio Diagnóstico',NULL,1),(39,'Espirometria','Exame / Apoio Diagnóstico',NULL,1),(40,'Eletroneuromiografia / EEG','Exame / Apoio Diagnóstico',NULL,1);
/*!40000 ALTER TABLE `especialidades` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimentacoes`
--

DROP TABLE IF EXISTS `movimentacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `movimentacoes` (
  `id_movimentacao` int NOT NULL AUTO_INCREMENT,
  `id_solicitacao` int NOT NULL,
  `id_profissional` int DEFAULT NULL,
  `origem` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_movimentacao` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_hora` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_movimentacao`),
  KEY `id_profissional` (`id_profissional`),
  KEY `idx_movimentacoes_historico` (`id_solicitacao`,`data_hora`),
  CONSTRAINT `movimentacoes_ibfk_1` FOREIGN KEY (`id_solicitacao`) REFERENCES `solicitacoes` (`id_solicitacao`),
  CONSTRAINT `movimentacoes_ibfk_2` FOREIGN KEY (`id_profissional`) REFERENCES `profissionais` (`id_profissional`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimentacoes`
--

LOCK TABLES `movimentacoes` WRITE;
/*!40000 ALTER TABLE `movimentacoes` DISABLE KEYS */;
INSERT INTO `movimentacoes` VALUES (1,1,1,'Profissional','Cadastro','Solicitação registrada no sistema.','2026-12-20 13:39:40'),(2,2,2,'Profissional','Cadastro','Solicitação encaminhada para análise.','2026-12-20 13:39:40'),(3,3,1,'Profissional','Cadastro','Solicitação registrada e aguardando agendamento.','2026-12-20 13:39:40'),(4,1,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Aguardando regulação\' para \'Em análise\'.','2026-12-20 13:43:13'),(5,3,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Aguardando agendamento\' para \'Aguardando regulação\'.','2026-12-20 13:43:20'),(6,1,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Em análise\' para \'Aguardando regulação\'.','2026-12-20 13:43:21'),(7,2,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Em análise\' para \'Aguardando regulação\'.','2026-12-20 13:59:52'),(8,3,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Aguardando regulação\' para \'Em análise\'.','2026-12-20 13:59:55'),(9,3,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Em análise\' para \'Aguardando regulação\'.','2026-12-20 14:03:24'),(10,31,NULL,'Painel administrativo','Solicitação registrada','Solicitação criada com status inicial: Aguardando regulação.','2026-12-20 14:23:07'),(11,1,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Aguardando regulação\' para \'Em análise\'.','2026-12-20 14:25:02'),(12,32,NULL,'Painel administrativo','Solicitação registrada','Solicitação criada com status inicial: Aguardando regulação.','2026-12-20 14:37:23'),(13,32,NULL,'Painel administrativo','Atualização de status','Status alterado de \'Aguardando regulação\' para \'Em análise\'.','2026-12-20 17:05:12'),(14,33,NULL,'Painel administrativo','Solicitação registrada','Solicitação criada com status inicial: Aguardando regulação.','2026-12-20 17:06:54'),(15,34,NULL,'Painel administrativo','Solicitação registrada','Solicitação criada com status inicial: Aguardando regulação.','2026-12-20 17:21:21'),(16,31,1,'Painel administrativo','Solicitação concluída','Solicitação concluída. Status anterior: \'Aguardando regulação\'.','2026-12-20 18:15:46'),(17,35,1,'Painel administrativo','Solicitação registrada','Solicitação criada com status inicial: Aguardando regulação.','2026-12-20 18:16:30');
/*!40000 ALTER TABLE `movimentacoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pacientes`
--

DROP TABLE IF EXISTS `pacientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pacientes` (
  `id_paciente` int NOT NULL AUTO_INCREMENT,
  `cpf` char(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nome` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `data_nascimento` date NOT NULL,
  PRIMARY KEY (`id_paciente`),
  UNIQUE KEY `cpf` (`cpf`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pacientes`
--

LOCK TABLES `pacientes` WRITE;
/*!40000 ALTER TABLE `pacientes` DISABLE KEYS */;
INSERT INTO `pacientes` VALUES (1,'00000000001','Ana Souza','51999990001','1990-05-10'),(2,'00000000002','Carlos Lima','51999990002','1985-08-20'),(3,'00000000003','Mariana Alves','51999990003','2000-02-15'),(34,'00000000004','Pedro Oliveira','51988887777','1995-03-15'),(35,'00000000005','Luiz Santos','51000000005','2003-11-02');
/*!40000 ALTER TABLE `pacientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profissionais`
--

DROP TABLE IF EXISTS `profissionais`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profissionais` (
  `id_profissional` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_unidade` int NOT NULL,
  PRIMARY KEY (`id_profissional`),
  UNIQUE KEY `email` (`email`),
  KEY `id_unidade` (`id_unidade`),
  CONSTRAINT `profissionais_ibfk_1` FOREIGN KEY (`id_unidade`) REFERENCES `unidades_saude` (`id_unidade`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profissionais`
--

LOCK TABLES `profissionais` WRITE;
/*!40000 ALTER TABLE `profissionais` DISABLE KEYS */;
INSERT INTO `profissionais` VALUES (1,'João Silva','joao@exemplo.invalid','CONTA_DEMO_DESATIVADA',1),(2,'Maria Costa','maria@exemplo.invalid','CONTA_DEMO_DESATIVADA',2),(3,'Equipe Demonstração','equipe@exemplo.invalid','CONTA_DEMO_DESATIVADA',1);
/*!40000 ALTER TABLE `profissionais` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `solicitacoes`
--

DROP TABLE IF EXISTS `solicitacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitacoes` (
  `id_solicitacao` int NOT NULL AUTO_INCREMENT,
  `protocolo` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_paciente` int NOT NULL,
  `id_especialidade` int NOT NULL,
  `id_unidade` int NOT NULL,
  `data_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Aguardando regulação','Em análise','Aguardando agendamento','Concluída') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aguardando regulação',
  `data_conclusao` datetime DEFAULT NULL,
  PRIMARY KEY (`id_solicitacao`),
  UNIQUE KEY `protocolo` (`protocolo`),
  KEY `id_paciente` (`id_paciente`),
  KEY `id_especialidade` (`id_especialidade`),
  KEY `id_unidade` (`id_unidade`),
  KEY `idx_solicitacoes_status` (`status`,`data_registro`),
  CONSTRAINT `solicitacoes_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_paciente`),
  CONSTRAINT `solicitacoes_ibfk_2` FOREIGN KEY (`id_especialidade`) REFERENCES `especialidades` (`id_especialidade`),
  CONSTRAINT `solicitacoes_ibfk_3` FOREIGN KEY (`id_unidade`) REFERENCES `unidades_saude` (`id_unidade`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitacoes`
--

LOCK TABLES `solicitacoes` WRITE;
/*!40000 ALTER TABLE `solicitacoes` DISABLE KEYS */;
INSERT INTO `solicitacoes` VALUES (1,'CSUS-2026-001',1,1,1,'2026-12-20 13:39:11','Em análise',NULL),(2,'CSUS-2026-002',2,2,2,'2026-12-20 13:39:11','Aguardando regulação',NULL),(3,'CSUS-2026-003',3,3,1,'2026-12-20 13:39:11','Aguardando regulação',NULL),(31,'CSUS-2026-00031',1,1,1,'2026-12-20 14:23:07','Concluída','2026-12-20 18:15:46'),(32,'CSUS-2026-00032',34,1,1,'2026-12-20 14:37:23','Em análise',NULL),(33,'CSUS-2026-00033',3,2,1,'2026-12-20 17:06:54','Aguardando regulação',NULL),(34,'CSUS-2026-00034',35,2,3,'2026-12-20 17:21:21','Aguardando regulação',NULL),(35,'CSUS-2026-00035',3,27,2,'2026-12-20 18:16:30','Aguardando regulação',NULL);
/*!40000 ALTER TABLE `solicitacoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tentativas_acesso`
--

DROP TABLE IF EXISTS `tentativas_acesso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tentativas_acesso` (
  `id_tentativa` int NOT NULL AUTO_INCREMENT,
  `ip_usuario` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `data_tentativa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_tentativa`),
  KEY `idx_tentativas_ip` (`ip_usuario`,`data_tentativa`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tentativas_acesso`
--

LOCK TABLES `tentativas_acesso` WRITE;
/*!40000 ALTER TABLE `tentativas_acesso` DISABLE KEYS */;
/*!40000 ALTER TABLE `tentativas_acesso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `unidades_saude`
--

DROP TABLE IF EXISTS `unidades_saude`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `unidades_saude` (
  `id_unidade` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `municipio` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endereco` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_unidade`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `unidades_saude`
--

LOCK TABLES `unidades_saude` WRITE;
/*!40000 ALTER TABLE `unidades_saude` DISABLE KEYS */;
INSERT INTO `unidades_saude` VALUES (1,'UBS Central','UBS','Canoas','Rua Exemplo, 100'),(2,'UBS Jardim','UBS','Canoas','Rua Exemplo, 200'),(3,'Centro de Especialidades','Especializada','Canoas','Rua Exemplo, 300');
/*!40000 ALTER TABLE `unidades_saude` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-20 19:47:02
