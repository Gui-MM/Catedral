# Catedral Angelopolitana · Sistema Paroquial

Sistema web da **Catedral Angelopolitana de Santo Ângelo (RS)**, feito em PHP + MySQL.

Ele tem duas partes:

- **Site público:** horários de missa, agenda, pastorais e pedido de intenção.
- **Área administrativa:** intenções, sacramentos, eventos, fiéis, pastorais, dízimo e LGPD.

> Todos os dados de exemplo (nomes, CPFs, e-mails, telefones) são **fictícios**.

---

## 1. Como instalar

**Requisitos:** XAMPP (Apache + MySQL/MariaDB) com PHP 8.0 ou superior.

1. Copie a pasta para dentro do `htdocs`, por exemplo:
   `C:\xampp\htdocs\paina_Web_II\Catedral\crud_catedral_ppi\`
2. Inicie o **Apache** e o **MySQL** no painel do XAMPP.
3. Importe o banco de dados de uma destas formas:
   - **phpMyAdmin:** abra `http://localhost/phpmyadmin`, vá em **Importar** e escolha `banco/catedral_ppi.sql`.
   - **Linha de comando:**
     ```bash
     mysql -u root < banco/catedral_ppi.sql
     ```
   O script cria o banco `catedral_ppi`, as tabelas e os dados de exemplo. Ele **não apaga nada**: pode ser executado de novo sem perder dados.
4. Abra no navegador:
   **http://localhost/paina_Web_II/Catedral/crud_catedral_ppi/**

A conexão fica em `conexao.php`. O padrão do XAMPP é usuário `root`, sem senha, no banco `catedral_ppi`. Ajuste esse arquivo se o seu MySQL for diferente.

---

## 2. Logins para teste

A senha de **todos** os usuários é **`catedral123`**.

| Perfil | E-mail | O que testar com ele |
|---|---|---|
| **Administrador** | `secretaria@catedral.exemplo` | Acesso total: painel, aprovação de intenções, sacramentos, dízimo |
| **Administrador** | `ir.teresinha@exemplo.com` | Segundo administrador, para ver que um admin não exclui nem rebaixa a si mesmo |
| **Fiel** | `maria.kurtz@exemplo.com` | Dizimista, com intenções (inclusive uma aguardando aprovação) |
| **Fiel** | `joao.fagundes@exemplo.com` | Dizimista, com sacramentos registrados e participação em pastorais |
| **Fiel** | `gabi.lemos@exemplo.com` | Ainda **sem consentimento LGPD**: veja o aviso na "Minha área" |

Outros fiéis de exemplo usam o mesmo formato de e-mail: `ana.bertoldo@`, `carlos.dallmann@`, `luciana.bauer@`, `rafael.pires@`, `pedro.lemos@`, `fernanda.kehl@` e `jose.hoffmann@`, todos `@exemplo.com`.

---

## 3. Perfis e permissões

| Quem | Pode acessar |
|---|---|
| **Visitante** (sem login) | Início, A Catedral, Horários, Agenda, Pastorais, Pedir intenção, Política de privacidade |
| **Fiel** | Tudo do visitante, mais a **Minha área**: suas intenções, seus dados (CPF mascarado), seus sacramentos, suas pastorais, seu histórico de dízimo, troca de senha e consentimento LGPD |
| **Administrador** | Tudo, mais o **Painel** e todos os módulos de cadastro |

Regras de acesso:

- Ao abrir uma página restrita sem login, o sistema leva para a tela de entrada e depois volta à página pedida.
- Se um fiel tentar abrir uma página de administrador, é levado para a "Minha área".
- A sessão expira depois de **2 horas** sem uso.
- Depois de **5 tentativas** de login erradas, é preciso esperar **60 segundos**.

---

## 4. Site público

Cada item do menu é uma página própria:

| Menu | Arquivo | Conteúdo |
|---|---|---|
| Início | `index.php` | Apanhado geral de todas as abas: próxima missa, números da comunidade, resumo dos horários, próximos eventos, a história e as pastorais |
| A Catedral | `historia.php` | História da Catedral e das Missões (linha do tempo de 1706 até hoje), a fachada e os Sete Povos, o padroeiro |
| Horários | `horarios.php` | Grade semanal de missas (o dia de hoje fica destacado) e missas especiais |
| Agenda | `agenda.php` | Eventos agrupados por mês, com filtro por tipo (Missa, Encontro, Festa…) |
| Pastorais | `pastorais.php` | Pastorais ativas, dias de encontro e número de participantes |
| Pedir intenção | `pedir_intencao.php` | Formulário para pedir uma intenção em uma missa |
| Minha área | `minha_area.php` | Só para quem está logado |

**Como funciona o pedido de intenção:**

1. O fiel (ou visitante) preenche o formulário e escolhe a missa.
   - Na Agenda, o link "Pedir intenção para esta missa" já abre o formulário com a missa escolhida.
2. É obrigatório aceitar o termo de consentimento. O aceite fica registrado.
3. O pedido entra como **Aguardando**.
4. O administrador **aprova** ou **recusa** o pedido.
5. Só as intenções **aprovadas** aparecem na **lista impressa para o celebrante**.

---

## 5. Área administrativa

Entre com um administrador. O menu fica assim:

- **Painel:** pendências, próximos eventos, dízimo do mês, alertas de LGPD e gráfico de intenções.
- **Intenções**
  - *Todas* e *Aguardando*: aprovar ou recusar pedidos.
  - *Lista para a missa*: escolha a missa, clique em **Imprimir**, e a folha sai pronta para ser lida pelo celebrante.
  - *Nova*: lançar uma intenção recebida na secretaria.
  - *Estatísticas* (topo da lista): cálculo pesado feito num **Web Worker**. Veja a seção 8.
- **Agenda**
  - *Eventos*: cadastro com tipo, data, hora, descrição e local.
  - *Horários fixos*: a grade semanal de missas que aparece no site.
- **Sacramentos:** Batismo, Primeira Eucaristia, Crisma e Matrimônio.
  - Registra pais, padrinhos, celebrante, **livro / folha / termo** e observações.
  - O mesmo livro, folha e termo não podem ser usados duas vezes para o mesmo sacramento.
  - Matrimônio exige o nome do cônjuge.
  - **Certidão:** clique no ícone de certidão, depois em **Imprimir**, e escolha **"Salvar como PDF"**.
- **Comunidade**
  - *Fiéis*: cadastro com validação de CPF, perfil (Admin/Fiel), dizimista e consentimento.
  - *Pastorais*: grupos e seus membros, cada um com sua função (ex.: Coordenador, Membro).
  - *Dízimo*: mapa anual por fiel, com lançamento de contribuições (aceita valores como `1.234,50`). Só pode haver um lançamento por fiel em cada mês.
  - *Endereços*: locais usados em eventos, horários e fiéis.
  - *Privacidade*: política e **registro de consentimentos LGPD** (quem, finalidade, versão do termo, IP e data).

As exclusões pedem confirmação em uma janela. Registros que estão em uso são protegidos: por exemplo, não é possível excluir um fiel que tem intenções.

---

## 6. Acessibilidade e aparência

| Recurso | Como usar |
|---|---|
| Modo noturno | Botão da lua no menu, ou **Alt + T** |
| Modo daltônico | Menu de acessibilidade. Usa a paleta Okabe-Ito, que também funciona para quem tem daltonismo |
| Alto contraste | Menu de acessibilidade |
| Tamanho da fonte | Menu de acessibilidade (A, A+, A++) |
| Busca nas tabelas | Tecla **/** foca o campo de busca nas listagens |

As preferências ficam salvas no navegador e já valem na próxima visita.

---

## 7. Segurança e LGPD

- Senhas guardadas com `password_hash` (bcrypt). O ID da sessão é renovado no login.
- Todos os formulários e exclusões têm **token CSRF**. Exclusões e logout funcionam só por **POST**.
- Todas as consultas ao banco usam **PDO com prepared statements**.
- Todo texto exibido na tela passa por escape (`htmlspecialchars`).
- O **CPF aparece mascarado** (`***.456.789-**`) fora da tela de edição do administrador.
- O consentimento é registrado com finalidade, versão do termo, IP e data. O fiel pode **revogar ou conceder** o consentimento e **pedir a exclusão** dos dados na "Minha área".
- O formulário público tem campo-armadilha contra robôs e aceita no máximo **5 pedidos por hora**.

---

## 8. Estrutura de pastas

```
crud_catedral_ppi/
├── index.php, historia.php, horarios.php,    ← site público
│   agenda.php,
│   pastorais.php, pedir_intencao.php,
│   privacidade.php
├── login.php, logout.php, minha_area.php     ← acesso e área do fiel
├── painel.php                                ← painel do administrador
├── conexao.php                               ← conexão PDO com o MySQL
├── banco/catedral_ppi.sql                    ← estrutura + dados de exemplo
├── classes/                                  ← modelos (Usuario, Evento, Intencao…)
├── includes/
│   ├── funcoes.php                           ← utilidades, CSRF, formatação
│   ├── auth.php                              ← login, perfis e bloqueio de páginas
│   ├── admin.php                             ← proteção das páginas de admin
│   └── layout_topo.php / layout_rodape.php   ← menu, cabeçalho e rodapé
├── assets/ (css, js, img)
│   └── js/estatisticas_calculo.js,           ← cálculo das estatísticas
│       js/estatisticas_worker.js             ← Web Worker (thread separada)
└── módulos de cadastro (CRUD):
    intencao/  evento/  horario/  eclesiastico/  usuario/
    pastoral/  dizimo/  endereco/
```

Cada módulo segue o mesmo padrão:

- `listar.php`: a lista.
- `formulario.php` e `salvar.php`: criar um registro.
- `editar.php` e `update.php`: alterar um registro.
- `excluir.php`: excluir.
- `_campos.php` e `_validar.php`: partes usadas tanto para criar quanto para alterar.

### Estatísticas com Web Worker (thread no navegador)

Na lista de intenções (`intencao/listar.php`), o cartão **Estatísticas das intenções** mostra a diferença entre fazer um cálculo pesado na própria página e fazer o mesmo cálculo numa **thread separada**. O cálculo é simulado com um laço grande, de 3 a 5 segundos.

- **Calcular com Web Worker:** a página envia os dados ao worker (`postMessage`) e continua livre: o relógio "Página respondendo" segue contando, a busca e a janela de exclusão funcionam, e a barra mostra o progresso. O botão **Cancelar** encerra a thread (`worker.terminate()`).
- **Calcular sem worker (trava):** o mesmo cálculo roda na thread da página. O relógio para, nada responde, e no fim aparece o **maior travamento da tela** (em ms).

Detalhes:
- Os dois modos usam a mesma função, em `assets/js/estatisticas_calculo.js`. O worker (`assets/js/estatisticas_worker.js`) só a carrega com `importScripts` e devolve o resultado.
- O worker recebe só tipo, situação, origem, data e missa de cada intenção, **sem nomes nem contatos** (LGPD).
- O tamanho do cálculo fica em `VOLTAS_TRABALHO_PESADO`.
- Abra a página pelo `http://localhost/...`. Aberta direto do disco (`file://`), o navegador bloqueia o worker.
- O PHP do XAMPP não cria threads sem a extensão `parallel`; por isso a thread fica no navegador.

---

## 9. Roteiro rápido de teste

1. **Como visitante**, sem login:
   - Navegue por Início, A Catedral, Horários, Agenda e Pastorais.
   - Na Agenda, clique em "Pedir intenção para esta missa" e envie um pedido.
2. **Como admin** (`secretaria@catedral.exemplo`):
   - No **Painel**, veja o pedido em *Aguardando* e **aprove**.
   - Em *Intenções → Lista para a missa*, escolha a mesma missa e **imprima**.
3. Ainda como admin, vá em **Sacramentos**, abra a **certidão** de um batismo e salve como PDF.
4. Lance um **dízimo** para um fiel. Depois tente lançar de novo no mesmo mês: o sistema recusa.
5. Saia e entre **como fiel** (`maria.kurtz@exemplo.com`):
   - Veja a "Minha área".
   - Tente abrir `painel.php`: o acesso é bloqueado.
6. Entre como `gabi.lemos@exemplo.com` e conceda o consentimento LGPD.
7. Ainda como admin, em **Intenções**, clique em *Calcular sem worker* e tente digitar na busca: a tela trava. Depois clique em *Calcular com Web Worker* e repita: a tela continua respondendo.
8. Ligue o **modo noturno** e o **modo daltônico** e navegue pelas páginas.
