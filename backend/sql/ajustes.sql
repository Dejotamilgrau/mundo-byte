-- =====================================================================
-- AJUSTES NO BANCO "mundobyte"  (responsável: Guilherme)
-- ---------------------------------------------------------------------
-- Este arquivo NÃO apaga nada. Ele só ACRESCENTA o que faltava para o
-- backend funcionar. Execute depois de importar o dump original:
--
--   mysql -u root mundobyte < backend/sql/ajustes.sql
--
-- Backup do banco original: backend/sql/backup/mundobyte_original.sql
-- Pode ser executado mais de uma vez sem erro (usa IF NOT EXISTS).
-- =====================================================================

-- 1) Coluna "status" na tabela login.
--    O formulário de cadastro promete que a conta de ADMINISTRADOR fica
--    "pendente" até um operador aprovar. Sem essa coluna não havia onde
--    guardar essa informação. Contas comuns já nascem 'ativo'.
ALTER TABLE `login`
  ADD COLUMN IF NOT EXISTS `status` ENUM('ativo','pendente') NOT NULL DEFAULT 'ativo'
  AFTER `tipo_conta`;

-- 2) Três páginas existiam no site mas não estavam cadastradas na tabela
--    "paginas" e por isso não apareciam na pesquisa da Home.
--    O NOT EXISTS evita duplicar caso o script rode de novo.
INSERT INTO `paginas` (`titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`)
SELECT 'Aplicativos padrão redefinidos automaticamente', 'software',
       'aplicativos padrao, programa padrao, navegador padrao, abrir com, xdg-mime, windows, linux',
       'SOFTWARE/aplicativos_padrao.php'
WHERE NOT EXISTS (SELECT 1 FROM `paginas` WHERE `url_pagina` = 'SOFTWARE/aplicativos_padrao.php');

INSERT INTO `paginas` (`titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`)
SELECT 'Arquivos ou pastas que não podem ser excluídos', 'software',
       'arquivo bloqueado, pasta nao exclui, arquivo em uso, acesso negado, takeown, icacls, lsof, chattr, windows, linux',
       'SOFTWARE/arquivos_bloqueados.php'
WHERE NOT EXISTS (SELECT 1 FROM `paginas` WHERE `url_pagina` = 'SOFTWARE/arquivos_bloqueados.php');

INSERT INTO `paginas` (`titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`)
SELECT 'Atalhos da área de trabalho não funcionam', 'software',
       'atalhos, area de trabalho, atalho quebrado, .lnk, .desktop, icones, windows, linux',
       'SOFTWARE/atalhos_area_trabalho.php'
WHERE NOT EXISTS (SELECT 1 FROM `paginas` WHERE `url_pagina` = 'SOFTWARE/atalhos_area_trabalho.php');

-- Páginas do menu de problemas de hardware (adicionadas na junção dos trabalhos)
INSERT INTO `paginas` (`titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`)
SELECT 'Problemas de hardware', 'indice',
       'problemas de hardware, computador nao liga, tela, hd, data e hora, fonte, sem imagem, manutencao',
       'HARDWARE/problemas_hardware.php'
WHERE NOT EXISTS (SELECT 1 FROM `paginas` WHERE `url_pagina` = 'HARDWARE/problemas_hardware.php');

INSERT INTO `paginas` (`titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`)
SELECT 'Fonte defeituosa', 'hardware',
       'fonte, fonte de alimentacao, fonte defeituosa, computador nao liga, testador de fonte, energia, tensao',
       'HARDWARE/fonte_defeituosa.php'
WHERE NOT EXISTS (SELECT 1 FROM `paginas` WHERE `url_pagina` = 'HARDWARE/fonte_defeituosa.php');

INSERT INTO `paginas` (`titulo_da_pagina`, `tipo`, `palavras_chave`, `url_pagina`)
SELECT 'Problemas mais comuns em computadores gamers', 'hardware',
       'computador gamer, placa de video, gpu, superaquecimento, fonte insuficiente, vrm, memoria ram, xmp, sata, m.2, fluxo de ar, usb frontal',
       'HARDWARE/computadores_gamers.php'
WHERE NOT EXISTS (SELECT 1 FROM `paginas` WHERE `url_pagina` = 'HARDWARE/computadores_gamers.php');
