-- t_favoritos não tinha chave primária nem AUTO_INCREMENT: adicionar um favorito dava sempre erro
-- ("Field 'id' doesn't have a default value"). Os ids existentes (vários a 0) são renumerados primeiro.
SET @n := 0;
UPDATE `t_favoritos` SET `id` = (@n := @n + 1) ORDER BY `data_adicao`, `id_user`, `id_artigo`;
ALTER TABLE `t_favoritos` ADD PRIMARY KEY IF NOT EXISTS (`id`);
ALTER TABLE `t_favoritos` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
