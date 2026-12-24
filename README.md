# 🎓 Escolar — Sistema de Gestão Escolar (SaaS)

Sistema web de gestão escolar com arquitetura **multiempresa/multiescola (SaaS)**: uma única instalação atende várias escolas ou empresas cadastradas, cada uma com seus próprios dados, usuários e configurações.

## 🚀 Funcionalidades

- **Autenticação** — login com recuperação de senha por e-mail (link com token de uso único);
- **Gestão de empresas/escolas** — cadastro e controle das unidades atendidas pela plataforma;
- **Alunos** — matrícula, dados cadastrais e histórico;
- **Professores** — cadastro e vinculação a turmas e matérias;
- **Matérias** — grade curricular por escola/série;
- **Notas** — lançamento e acompanhamento de avaliações;
- **Frequência escolar** — registro e controle de presença;
- **Financeiro** — mensalidades, cobranças e controle financeiro por unidade;
- **Relatórios** — consultas e exportações para gestão pedagógica e financeira;
- **Carteirinhas estudantis** — emissão de carteirinha do aluno;
- **Certificados** — emissão de certificados de conclusão.

> 📌 Em desenvolvimento contínuo: novos módulos entram conforme a evolução do projeto.

## 🛠️ Tecnologias

| Camada      | Tecnologia                          |
|-------------|-------------------------------------|
| Backend     | PHP                                 |
| Banco       | MySQL                               |
| Frontend    | HTML, CSS, Bootstrap 5              |
| Assíncrono  | Ajax + jQuery                       |
| E-mails     | PHPMailer (SMTP)                    |
| Ambiente    | XAMPP (desenvolvimento local)       |
| Versionamento | Git / GitHub                      |

## 📋 Requisitos

- PHP 7.4 ou superior
- MySQL 5.7+ / MariaDB
- Servidor web (Apache via XAMPP em desenvolvimento)
- Composer (apenas para as dependências de e-mail)

## ⚙️ Instalação (localhost)

1. Clone o repositório dentro do `htdocs` do XAMPP:
   ```bash
   git clone https://github.com/SEU-USUARIO/escolar.git
   ```
2. Crie o banco de dados e importe o script SQL do projeto;
3. Configure o arquivo `config_local.php` (veja abaixo);
4. Acesse: `http://localhost/escolar`

## 🔐 Configuração — `config_local.php`

Todas as constantes de ambiente ficam em um único arquivo, fora do versionamento:

```php
<?php
    return [
        'db_host'    => 'localhost',
        'db_name'    => 'escolar',
        'db_user'    => 'root',
        'db_pass'    => '',

        // true  = localhost/testes: e-mails caem na caixa local (emails.php)
        // false = produção: envio real via SMTP
        'modo_teste' => true,

        // SMTP (preencher apenas em produção)
        'smtp_host'  => '',
        'smtp_user'  => '',
        'smtp_pass'  => '',
        'mail_from'  => '',
    ];
?>
```

Com `modo_teste => true`, os e-mails de recuperação de senha **não saem para a internet**: ficam disponíveis em `emails.php`, uma caixa de entrada local para testes. Em produção, basta virar a chave para `false` e preencher o SMTP — **sem alterar nenhuma linha de código**.

## 🗺️ Roadmap

- [ ] Módulo de turmas e horários
- [ ] Portal do aluno/responsável
- [ ] Comunicação interna (avisos e circulares)
- [ ] Biblioteca e controle de acervo
- [ ] App mobile / API

## 📄 Licença

Projeto sob licença MIT — veja o arquivo `LICENSE` para detalhes.

## 👤 Autor

**Isaias Lourenço = Vetor256.** — [github.com/IsaiasLourenco](https://github.com/IsaiasLourenco)

**Vetor256.** — [site da Vetor256.](https://vetor256.com/)

