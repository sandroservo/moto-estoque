-- Script para adicionar campos da Reforma Tributária nas tabelas NFE
-- Data: 2025-01-27
-- Campos: eclasstrib, CBS (Contribuição sobre Bens e Serviços) e IBS (Imposto sobre Bens e Serviços)

-- ============================================
-- ALTERAÇÕES NA TABELA itens_nfe_temp
-- ============================================

-- Adicionar campo eclasstrib (Classificação Tributária)
ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `eclasstrib` varchar(10) DEFAULT NULL AFTER `ICEST`;

-- Adicionar campos CBS (Contribuição sobre Bens e Serviços)
-- Seguindo o padrão dos outros impostos (PIS/COFINS)
ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `CCST` varchar(5) DEFAULT NULL AFTER `JtpRest`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `CTipoCalc` int(11) DEFAULT NULL AFTER `CCST`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `CpCBS` double(15,2) DEFAULT NULL AFTER `CTipoCalc`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `CvBC` double(15,2) DEFAULT NULL AFTER `CpCBS`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `CvCBS` double(15,2) DEFAULT NULL AFTER `CvBC`;

-- Adicionar campos IBS (Imposto sobre Bens e Serviços)
-- Seguindo o padrão dos outros impostos (PIS/COFINS)
ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `ICST` varchar(5) DEFAULT NULL AFTER `CvCBS`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `ITipoCalc` int(11) DEFAULT NULL AFTER `ICST`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `IpIBS` double(15,2) DEFAULT NULL AFTER `ITipoCalc`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `IvBC` double(15,2) DEFAULT NULL AFTER `IpIBS`;

ALTER TABLE `itens_nfe_temp` 
ADD COLUMN `IvIBS` double(15,2) DEFAULT NULL AFTER `IvBC`;

-- ============================================
-- ALTERAÇÕES NA TABELA nfe
-- ============================================

-- Adicionar campos de totais CBS e IBS
-- Seguindo o padrão dos outros totais (WvPIS, WvCOFINS, etc.)
ALTER TABLE `nfe` 
ADD COLUMN `WvCBS` double(15,2) DEFAULT NULL AFTER `WvCOFINS`;

ALTER TABLE `nfe` 
ADD COLUMN `WvIBS` double(15,2) DEFAULT NULL AFTER `WvCBS`;

-- ============================================
-- CRIAR TABELAS DE TRIBUTAÇÃO CBS E IBS
-- ============================================

-- Criar tabela tributacao_cbs (Contribuição sobre Bens e Serviços)
CREATE TABLE IF NOT EXISTS `tributacao_cbs` (
  `tributacao_cbs_id` int(11) NOT NULL AUTO_INCREMENT,
  `tributacao_cbs_id_tributacao` int(11) DEFAULT NULL,
  `CCST` varchar(5) DEFAULT NULL,
  `CTipoCalc` int(11) DEFAULT NULL,
  `CpCBS` double(15,2) DEFAULT NULL,
  PRIMARY KEY (`tributacao_cbs_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- Criar tabela tributacao_ibs (Imposto sobre Bens e Serviços)
CREATE TABLE IF NOT EXISTS `tributacao_ibs` (
  `tributacao_ibs_id` int(11) NOT NULL AUTO_INCREMENT,
  `tributacao_ibs_id_tributacao` int(11) DEFAULT NULL,
  `ICST` varchar(5) DEFAULT NULL,
  `ITipoCalc` int(11) DEFAULT NULL,
  `IpIBS` double(15,2) DEFAULT NULL,
  PRIMARY KEY (`tributacao_ibs_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;


