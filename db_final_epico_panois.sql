-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Máquina: localhost
-- Data de Criação: 12-Maio-2026 às 14:57
-- Versão do servidor: 5.6.13
-- versão do PHP: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de Dados: `db_final_epico_panois`
--
CREATE DATABASE IF NOT EXISTS `db_final_epico_panois` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `db_final_epico_panois`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_analise_frequencia_pressao`
--

CREATE TABLE IF NOT EXISTS `tb_analise_frequencia_pressao` (
  `cd_rm` int(5) NOT NULL,
  `qt_frequencia_cardiaca` int(3) NOT NULL,
  `qt_pressao_arterial` text COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`cd_rm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_anamnese`
--

CREATE TABLE IF NOT EXISTS `tb_anamnese` (
  `cd_rm` int(5) NOT NULL,
  `ic_doenca_coracao` text CHARACTER SET latin1 NOT NULL COMMENT 'Pessoal',
  `ic_hipertensao` text CHARACTER SET latin1 NOT NULL COMMENT 'Pessoal',
  `ic_dores_articulares` text CHARACTER SET latin1 NOT NULL COMMENT 'Pessoal',
  `ic_dores_coluna` text CHARACTER SET latin1 NOT NULL COMMENT 'Pessoal',
  `ic_fraturas` text CHARACTER SET latin1 NOT NULL COMMENT 'Pessoal',
  `ic_familar_doenca_coracao` text CHARACTER SET latin1 NOT NULL COMMENT 'Familiar',
  `ic_familiar_hipertensao` text CHARACTER SET latin1 NOT NULL COMMENT 'Familiar',
  `ic_familiar_dores_articulares` text CHARACTER SET latin1 NOT NULL COMMENT 'Familiar',
  `ic_familiar_dores_coluna` text CHARACTER SET latin1 NOT NULL COMMENT 'Familiar',
  `ic_fumante` text CHARACTER SET latin1 NOT NULL COMMENT 'Habitos',
  `ic_ex_fumante` text CHARACTER SET latin1 NOT NULL COMMENT 'Habitos',
  `ic_pratica_atividades` text CHARACTER SET latin1 NOT NULL,
  `ds_atividades_fisicas` text CHARACTER SET latin1 NOT NULL,
  PRIMARY KEY (`cd_rm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_avaliacao_aptidao_fisica`
--

CREATE TABLE IF NOT EXISTS `tb_avaliacao_aptidao_fisica` (
  `cd_rm` int(5) NOT NULL,
  `qt_flexibilidade_tentativa1` int(11) NOT NULL COMMENT 'Flexibilidade',
  `qt_flexibilidade_tentativa2` int(11) NOT NULL COMMENT 'Flexibilidade',
  `ds_flexibilidade_classificacao` text COLLATE utf8_bin NOT NULL COMMENT 'Flexibilidade',
  `qt_impulsao_horizontal` int(11) NOT NULL COMMENT 'Inferiores',
  `qt_impulsao_vertical` int(11) NOT NULL COMMENT 'Inferiores',
  `ds_impulsao_classificacao` text COLLATE utf8_bin NOT NULL COMMENT 'Inferiores',
  `qt_abdominais_por_minuto` int(11) NOT NULL COMMENT 'Tronco_abdominal',
  `ds_abdominal_classificacao` text COLLATE utf8_bin NOT NULL COMMENT 'Tronco_abdominal',
  `qt_flexoes_por_minuto` int(11) NOT NULL COMMENT 'Superiores',
  `ds_superiores_classificacao` text COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`cd_rm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_identificacao`
--

CREATE TABLE IF NOT EXISTS `tb_identificacao` (
  `cd_rm` int(5) NOT NULL,
  `qt_idade` int(3) NOT NULL,
  `nm_avaliado` text COLLATE utf8_bin NOT NULL,
  `sg_sexo` text COLLATE utf8_bin NOT NULL,
  `dt_avaliacao` date NOT NULL,
  `sg_serie` text COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`cd_rm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_imc`
--

CREATE TABLE IF NOT EXISTS `tb_imc` (
  `cd_rm` int(5) NOT NULL,
  `qt_peso` int(11) NOT NULL,
  `qt_altura` int(11) NOT NULL,
  `qt_resultado` float NOT NULL,
  `ds_imc_classificacao` text COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`cd_rm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tb_rcq`
--

CREATE TABLE IF NOT EXISTS `tb_rcq` (
  `cd_rm` int(11) NOT NULL,
  `qt_cintura` int(11) NOT NULL,
  `qt_quadril` int(11) NOT NULL,
  `qt_resultado` float NOT NULL,
  `ds_rcq_classificacao` text COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`cd_rm`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `tb_analise_frequencia_pressao`
--
ALTER TABLE `tb_analise_frequencia_pressao`
  ADD CONSTRAINT `fk_rm_analise` FOREIGN KEY (`cd_rm`) REFERENCES `tb_identificacao` (`cd_rm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_anamnese`
--
ALTER TABLE `tb_anamnese`
  ADD CONSTRAINT `fk_rm_anamnese` FOREIGN KEY (`cd_rm`) REFERENCES `tb_identificacao` (`cd_rm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_avaliacao_aptidao_fisica`
--
ALTER TABLE `tb_avaliacao_aptidao_fisica`
  ADD CONSTRAINT `fk_rm_avaliacao` FOREIGN KEY (`cd_rm`) REFERENCES `tb_identificacao` (`cd_rm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_imc`
--
ALTER TABLE `tb_imc`
  ADD CONSTRAINT `fk_rm_imc` FOREIGN KEY (`cd_rm`) REFERENCES `tb_identificacao` (`cd_rm`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `tb_rcq`
--
ALTER TABLE `tb_rcq`
  ADD CONSTRAINT `fk_rm_rcq` FOREIGN KEY (`cd_rm`) REFERENCES `tb_identificacao` (`cd_rm`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
