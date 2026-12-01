SOLEVAULT - ARQUIVOS INICIAIS
=============================

Compatibilidade considerada:
- Banco: solemvault (corrija para "solevault" no conexao.php; o nome correto usado no projeto é "solevault")
- Tabelas existentes: produtos e usuarios
- MySQL: porta 3307
- Conexão: arquivo conexao.php já existente na raiz do projeto

COMO INSTALAR
1. Faça uma cópia de segurança da pasta atual e do banco.
2. Extraia os arquivos deste pacote na pasta do projeto.
3. NÃO substitua seu conexao.php. Mantenha o que já funciona.
4. Confira se o banco em conexao.php está como "solevault" e a porta como 3307.
5. Coloque a pasta css e os arquivos PHP na raiz do projeto, ao lado de conexao.php.
6. Abra criar_admin.php pelo navegador, por exemplo:
   http://localhost/solevault/criar_admin.php
7. Crie o primeiro administrador.
8. Depois de criar, APAGUE criar_admin.php do projeto.
9. Entre por login.php. O painel fica em admin.php.

IMPORTANTE SOBRE O ADMINISTRADOR
- A tabela usuarios precisa ter: id, nome, email, senha_hash, perfil, criado_em.
- O perfil do administrador é gravado como "admin".
- O login usa password_verify; a senha nunca é armazenada em texto puro.
- O arquivo criar_admin.php só permite criar administrador quando ainda não existe nenhum perfil "admin".
  Mesmo assim, apague-o depois do primeiro uso.

PRODUTOS
- A tabela produtos precisa ter: id, marca, nome, categoria, preco, tamanho,
  descricao, imagem, criado_em.
- A imagem é informada por URL, não há upload de arquivo neste pacote.
- Valores de categoria usados nos exemplos: tenis e roupas.
- O catálogo existente catalogo.php não é substituído.

ROTAS
- index.php: página inicial
- catalogo.php: seu catálogo existente
- detalhes.php?id=ID: detalhes do produto
- login.php: acesso do administrador
- admin.php: gerenciamento de produtos
- logout.php: sair

Se algum nome de coluna/tabela no seu banco for diferente, será necessário ajustar as consultas.
