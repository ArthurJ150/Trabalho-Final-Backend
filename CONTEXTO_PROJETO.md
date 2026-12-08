# Contexto do projeto

O **Acervo** é um sistema para organizar os materiais e objetos de uma empresa ou equipe. A ideia é facilitar a consulta do que existe, onde está organizado e em que situação se encontra.

## Funcionalidades

- Entrar no sistema e consultar o próprio perfil.
- Cadastrar, editar e remover usuários, com seus nomes e funções.
- Criar, editar e remover categorias de materiais.
- Cadastrar, editar e remover objetos, informando nome, categoria, quantidade e situação.
- Consultar os objetos por categoria.
- Acompanhar o total de objetos e quantas unidades estão disponíveis, emprestadas ou vendidas.

## Banco de dados

O sistema principal usa o banco `controle_de_estoque`, executado localmente pelo MySQL do XAMPP. Os dados usados pelo Acervo estão organizados em três tabelas:

- **`categoria`**: `id_categoria` identifica a categoria e `categoria` guarda seu nome.
- **`objeto`**: `id_objeto` identifica o objeto; também guarda `nome`, `quantidade`, `situacao` e `id_categoria`.
- **`usuarios`**: `id_Usuario` identifica o usuário; também guarda `nome`, `categoria` (sua função) e `senha`.

Cada objeto pertence a uma categoria por meio de `objeto.id_categoria`, que corresponde a `categoria.id_categoria`. A quantidade de objetos por categoria é calculada a partir dessa relação. A situação de cada objeto é registrada como disponível, emprestado ou vendido.

O cadastro, a edição, a consulta e a remoção de categorias, objetos e usuários leem ou atualizam essas tabelas. O código disponível não inclui um arquivo de criação do banco; por isso, os tipos exatos dos campos e as demais regras definidas no MySQL não estão documentados aqui.

## Orientação para continuar o projeto

Mantenha o foco no controle do acervo: tornar simples cadastrar materiais, organizá-los por categoria e saber suas quantidades e situações. Dê continuidade ao projeto existente e preserve essas funcionalidades ao fazer mudanças.
