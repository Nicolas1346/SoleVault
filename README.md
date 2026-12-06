# SoleVault — Catálogo Streetwear

\<p align="center">   \*\*Sistema Web de Catálogo e Gerenciamento de Produtos Streetwear\*\* \</p>

O **SoleVault** é uma aplicação web desenvolvida para apresentar e gerenciar produtos do segmento streetwear, incluindo tênis e roupas. O sistema permite que visitantes pesquisem produtos, utilizem filtros e consultem informações detalhadas. Também possui um painel administrativo para gerenciamento do catálogo e um assistente virtual com inteligência artificial.

---

## Sobre o projeto

O projeto foi desenvolvido como Trabalho de Conclusão de Curso (TCC) do curso Técnico em Desenvolvimento de Sistemas.

Seu objetivo é oferecer uma plataforma simples e organizada para a apresentação de produtos streetwear, facilitando a consulta de informações e o gerenciamento dos produtos.

## Funcionalidades

- Catálogo de tênis e roupas streetwear.
- Pesquisa de produtos por nome ou marca.
- Filtros por categoria, marca, tamanho e preço.
- Página de detalhes dos produtos.
- Cadastro, edição e exclusão de produtos.
- Sistema de cadastro e login de usuários.
- Controle de acesso administrativo.
- Armazenamento de informações em banco de dados MySQL.
- Assistente virtual com inteligência artificial Gemini.
- Consulta de informações dos produtos do catálogo pelo assistente.

## Tecnologias utilizadas

| Tecnologia        | Utilização                                    |
| ----------------- | --------------------------------------------- |
| HTML5             | Estrutura das páginas                         |
| CSS3              | Estilização e responsividade                  |
| JavaScript        | Interatividade e comunicação com o assistente |
| PHP               | Processamento e regras do sistema             |
| MySQL             | Armazenamento dos dados                       |
| PDO               | Comunicação segura com o banco de dados       |
| Google Gemini API | Inteligência artificial do assistente         |

## Assistente virtual com IA

O SoleVault possui um assistente virtual integrado à API do **Google Gemini**.

O assistente foi desenvolvido para ajudar os visitantes com dúvidas sobre streetwear, combinações de roupas, estilos e informações dos produtos cadastrados.

### Como funciona

1. O visitante envia uma mensagem pela interface do chat.
2. O JavaScript envia a mensagem ao arquivo PHP responsável pelo assistente.
3. O PHP consulta os produtos cadastrados no banco de dados.
4. As informações do catálogo são enviadas junto às instruções para a API Gemini.
5. O Gemini gera uma resposta.
6. O PHP recebe a resposta e a devolve ao JavaScript para exibição na página.

### Configuração da API Gemini

Para utilizar o assistente, é necessário possuir uma chave de API do Google AI Studio.

Documentação e acesso:

- Google AI Studio: [https://aistudio.google.com/](https://aistudio.google.com/)
- Documentação Gemini API: [https://ai.google.dev/gemini-api/docs](https://ai.google.dev/gemini-api/docs)

Crie uma chave de API e configure o arquivo:

`config/gemini.php`

Exemplo de configuração:

```php
<?php

return [
    'api_key' => 'AQ.Ab8RN6JgHhq_5ntVCT5y9cOudKrpSu2mOm_OmBDy9VI9eAkJ6A',
    'model' => 'gemini-3.8-flash',
];
```

**Importante:** substitua `AQ.Ab8RN6JgHhq_5ntVCT5y9cOudKrpSu2mOm_OmBDy9VI9eAkJ6A` pela sua chave pessoal. Nunca publique a chave no GitHub.

A utilização da API depende dos limites, das condições e da disponibilidade do modelo na conta Google.

## Estrutura do projeto

```text
SoleVault/
│
├── admin/
├── backend/
│   └── assistente.php
│
├── config/
│   └── gemini.php
│
├── css/
├── js/
├── imagens/
│
├── conexao.php
├── protecao.php
├── index.php
├── catalogo.php
├── detalhes.php
├── login.php
├── cadastro.php
└── README.md
```

*Observação: a estrutura acima representa uma organização geral. Os nomes e diretórios devem corresponder aos arquivos presentes na versão atual do projeto.*

## Instalação e execução

### Requisitos

- XAMPP ou ambiente equivalente.
- PHP com extensão PDO e cURL habilitadas.
- MySQL.
- Navegador atualizado.
- Conexão com a internet para utilizar o assistente Gemini.

### Passo a passo

1. Instale o XAMPP.
2. Inicie os serviços Apache e MySQL.
3. Baixe ou clone o repositório do SoleVault.
4. Coloque a pasta do projeto dentro do diretório `htdocs`.
5. Acesse o phpMyAdmin.
6. Crie um banco de dados chamado `solevault`.
7. Execute o script SQL de criação das tabelas `produtos` e `usuarios`.
8. Configure o arquivo `conexao.php` com os dados do seu banco de dados.
9. Configure o arquivo `config/gemini.php` com sua chave de API.
10. Acesse o projeto pelo navegador:

```text
http://localhost/solevault/
```

**Observação:** no ambiente de desenvolvimento utilizado no projeto, o MySQL foi configurado na porta 3307. Caso utilize outra porta, ajuste a conexão.

## Segurança

O sistema possui mecanismos de segurança para proteger suas operações, incluindo:

- Consultas preparadas com PDO.
- Validação e tratamento de informações recebidas.
- Proteção contra requisições CSRF.
- Controle de acesso às funcionalidades administrativas.
- Proteção de senhas utilizando hash.
- Uso de `htmlspecialchars` para reduzir riscos de inserção de conteúdo HTML malicioso.
- Chave da API armazenada no servidor, fora do JavaScript.

Não publique credenciais do banco de dados, senhas ou chaves de API no repositório.

## Equipe de desenvolvimento

**Curso:** Técnico em Desenvolvimento de Sistemas
**Instituição:** Proz Educação
**Turma:** 251BTTDS
**Professor:** Luciano Rocha

**Integrantes:**

- Nicolas Borges
- Marcos Vinicius

**Local:** Montes Claros — MG
**Ano:** 2026

## Repositório

GitHub: [https://github.com/Nicolas1346/SoleVault](https://github.com/Nicolas1346/SoleVault)

---

\<p align="center">
&#x20; \*\*SoleVault — Streetwear em um só lugar.\*\*
\</p>
