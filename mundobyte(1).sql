-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 30/11/2026 às 18:50
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `mundobyte`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(200) NOT NULL,
  `tipo_conta` enum('administrador','usuário') NOT NULL,
  `status` enum('ativo','pendente') NOT NULL DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `login`
--

INSERT INTO `login` (`id`, `nome`, `email`, `senha`, `tipo_conta`, `status`) VALUES
(1, 'admin', 'tinf4v2026@gmail.com', '$2b$10$P..b.bCOyN5QCkL1mcv5TuwXzmjttAMt1jHNQKx5xyWOmlhQTgKLe', 'administrador', 'ativo');

-- --------------------------------------------------------

--
-- Estrutura para tabela `paginas`
--

CREATE TABLE `paginas` (
  `id` int(11) NOT NULL,
  `titulo_da_pagina` varchar(150) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `palavras_chave` text NOT NULL,
  `url_pagina` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `paginas`
--

INSERT INTO `paginas` (`id`, `titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`) VALUES
(1, 'Problemas mais comuns em computadores antigos', 'hardware', 'computadores antigos, hardware, superaquecimento, capacitores, poeira, hd, ssd, fonte, memoria ram', 'HARDWARE/computadores_antigos.php'),
(2, 'Visão do computador', 'hardware', 'hardware, placa-mae, cpu, processador, sata, ram, pci express, painel traseiro, atx 24 pinos', 'HARDWARE/hardware.php'),
(3, 'Atalhos do teclado não funcionam', 'software', 'atalhos, teclado, ctrl c, ctrl v, alt tab, tecla windows, super, teclas de aderencia, xev, showkey, gsettings, windows, linux', 'SOFTWARE/atalhos_teclado.php'),
(4, 'Falha na ativação da licença do sistema', 'software', 'ativacao, licenca, windows, office, chave de produto, slmgr, placa-mae, libreoffice, subscription-manager, linux', 'SOFTWARE/ativacao_licenca.php'),
(5, 'Barra de tarefas travada', 'software', 'barra de tarefas, menu iniciar, explorer.exe, gnome shell, sfc, dism, gdm3, extensoes gnome, windows, linux', 'SOFTWARE/barra_tarefas.php'),
(6, 'Espaço em disco ficando cheio sozinho', 'software', 'espaco em disco, disco cheio, cleanmgr, temp, sensor de armazenamento, df, apt clean, apt autoremove, journalctl, windows, linux', 'SOFTWARE/disco_cheio.php'),
(7, 'Erro de biblioteca ausente (DLL) ao iniciar um programa', 'software', 'dll, biblioteca ausente, msvcp140.dll, vcruntime140.dll, visual c++ redistributable, directx, ldd, apt-file, windows, linux', 'SOFTWARE/dll_ausente.php'),
(8, 'Drivers desatualizados ou corrompidos', 'software', 'drivers, driver, gerenciador de dispositivos, id de hardware, ven, dev, lspci, lsusb, ubuntu-drivers, windows, linux', 'SOFTWARE/drivers_desatualizados.php'),
(9, 'Ícones da área de trabalho sumidos ou desorganizados', 'software', 'icones, area de trabalho, desktop, onedrive, explorer, ding, gnome, windows, linux', 'SOFTWARE/icones_area_trabalho.php'),
(10, 'Impressora não imprime', 'software', 'impressora, fila de impressao, spooler de impressao, cups, lpstat, hplip, windows, linux', 'SOFTWARE/impressora.php'),
(11, 'Inicialização lenta do sistema', 'software', 'inicializacao lenta, boot lento, inicializacao, hd, ssd, sfc, dism, systemd-analyze, iotop, windows, linux', 'SOFTWARE/inicializacao_lenta.php'),
(12, 'Como apagar o boot do pendrive e voltar ao normal', 'tutorial', 'pendrive, boot, limpar pendrive, formatar, diskpart, wipefs, parted, mkfs.vfat, rufus, ventoy, dd, windows, linux', 'SOFTWARE/limpar_pendrive.php'),
(13, 'Loop de reinicialização', 'software', 'loop de reinicializacao, reiniciando sozinho, bsod, tela azul, winre, modo de seguranca, grub, journalctl, memtest86, windows, linux', 'SOFTWARE/loop_reinicializacao.php'),
(14, 'Loop de reparo automático', 'software', 'loop de reparo automatico, reparo de inicializacao, bcd, mbr, bootrec, bootsect, chkdsk, initramfs, fsck, grub-install, windows, linux', 'SOFTWARE/loop_reparo.php'),
(15, 'Mouse ou teclado não funciona', 'software', 'mouse, teclado, usb, bluetooth, gerenciador de dispositivos, teclado virtual, lsusb, dmesg, bluetoothctl, windows, linux', 'SOFTWARE/mouse_teclado.php'),
(16, 'Notificações e Central de Ações travadas', 'software', 'notificacoes, central de acoes, nao perturbe, assistente de foco, explorer, gnome shell, notify-send, windows, linux', 'SOFTWARE/notificacoes_travadas.php'),
(17, 'Como criar um pendrive de boot direto com a ISO', 'tutorial', 'pendrive de boot, iso, dd, discos, fat32, uefi, bios legacy, install.wim, windows, linux', 'SOFTWARE/pendrive_iso.php'),
(18, 'Como criar um pendrive de boot com o Rufus', 'tutorial', 'rufus, pendrive de boot, iso, mbr, gpt, tpm 2.0, secure boot, windows, linux', 'SOFTWARE/pendrive_rufus.php'),
(19, 'Como criar um pendrive de boot com o Ventoy', 'tutorial', 'ventoy, multiboot, pendrive de boot, ventoy2disk, mbr, gpt, windows, linux', 'SOFTWARE/pendrive_ventoy.php'),
(20, 'Erro de permissão de administrador', 'software', 'permissao de administrador, acesso negado, uac, proprietario, sudo, usermod, chown, chmod, windows, linux', 'SOFTWARE/permissao_admin.php'),
(21, 'Erro de boot do Windows XP no Rufus e no Ventoy', 'software', 'windows xp, rufus, ventoy, winsetupfromusb, sata, ahci, ide, mbr, bios, tela azul', 'SOFTWARE/problema1.php'),
(22, 'Problemas de software', 'indice', 'problemas de software, windows, linux, ubuntu, tutoriais, manutencao', 'SOFTWARE/problemas_software.php'),
(23, 'Programa não abre ou fecha sozinho', 'software', 'programa fechando, nao esta respondendo, compatibilidade, eventvwr, pkill, xkill, free, apt reinstall, windows, linux', 'SOFTWARE/programa_fecha.php'),
(24, 'Relógio do sistema incorreto', 'software', 'relogio incorreto, data e hora, ntp, w32tm, timedatectl, dual boot, utc, bateria cmos, cr2032, windows, linux', 'SOFTWARE/relogio_incorreto.php'),
(25, 'Sem internet', 'software', 'sem internet, wi-fi, rede, realtek, driver de rede, ipconfig, netsh, nmcli, rfkill, ping, networkmanager, windows, linux', 'SOFTWARE/sem_internet.php'),
(26, 'Sistema operacional corrompido', 'software', 'sistema corrompido, bootmgr, missing operating system, bootrec, sfc, chkdsk, crystaldiskinfo, fsck, dpkg, smartctl, windows, linux', 'SOFTWARE/so_corrompido.php'),
(27, 'Tela preta após o login', 'software', 'tela preta, apos o login, explorer.exe, driver de video, wayland, xorg, gdm3, nvidia, windows, linux', 'SOFTWARE/tela_preta.php'),
(28, 'Vírus ou malware', 'software', 'virus, malware, ransomware, microsoft defender, defender offline, malwarebytes, clamav, clamtk, rkhunter, windows, linux', 'SOFTWARE/virus_malware.php'),
(29, 'Volume baixo ou microfone sem funcionar', 'software', 'volume baixo, microfone, mixer de volume, mmsys.cpl, privacidade, pavucontrol, alsamixer, windows, linux', 'SOFTWARE/volume_microfone.php'),
(30, 'Sistema sem som', 'software', 'sem som, audio, dispositivo de saida, servico de audio, pavucontrol, pipewire, wireplumber, aplay, windows, linux', 'SOFTWARE/windows_sem_som.php'),
(31, 'Erro na atualização do sistema', 'software', 'erro na atualizacao, windows update, softwaredistribution, apt, could not get lock, failed to fetch, dpkg, windows, linux', 'SOFTWARE/windows_update.php'),
(38, 'Aplicativos padrão redefinidos automaticamente', 'software', 'aplicativos padrao, programa padrao, navegador padrao, abrir com, xdg-mime, windows, linux', 'SOFTWARE/aplicativos_padrao.php'),
(39, 'Arquivos ou pastas que não podem ser excluídos', 'software', 'arquivo bloqueado, pasta nao exclui, arquivo em uso, acesso negado, takeown, icacls, lsof, chattr, windows, linux', 'SOFTWARE/arquivos_bloqueados.php'),
(40, 'Atalhos da área de trabalho não funcionam', 'software', 'atalhos, area de trabalho, atalho quebrado, .lnk, .desktop, icones, windows, linux', 'SOFTWARE/atalhos_area_trabalho.php'),
(41, 'Problemas de hardware', 'indice', 'problemas de hardware, computador nao liga, tela, hd, data e hora, fonte, sem imagem, manutencao', 'HARDWARE/problemas_hardware.php'),
(42, 'Fonte defeituosa', 'hardware', 'fonte, fonte de alimentacao, fonte defeituosa, computador nao liga, testador de fonte, energia, tensao', 'HARDWARE/fonte_defeituosa.php'),
(43, 'Problemas mais comuns em computadores gamers', 'hardware', 'computador gamer, placa de video, gpu, superaquecimento, fonte insuficiente, vrm, memoria ram, xmp, sata, m.2, fluxo de ar, usb frontal', 'HARDWARE/computadores_gamers.php');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices de tabela `paginas`
--
ALTER TABLE `paginas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `paginas`
--
ALTER TABLE `paginas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
