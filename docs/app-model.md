# Modelagem de cópia do Trello

## Funcionalidades
- Multiusuário
- CRUD de tarefas

| Usuário | Espaço | Coluna | Tarefa |
| ------- | ------- | ------- | ------- |
| Criar conta | Criar espaço | Criar coluna | Criar tarefa |
| Editar dados | Editar espaço | Editar coluna | Editar tarefa |
| Excluir dados | Excluir espaço | Excluir coluna | Excluir tarefa |
| Ler na tela de perfil |  |  | Adicionar tarefa à coluna |
|  | Dar cor ao espaço | Dar cor às colunas | Dar cor às tarefas |
|  |  |  | Mover tarefa de coluna por `drag` |

## Modelagem do banco
```
Table role {
  id bigint [pk, increment]
  name varchar(50) [not null]
}

Table user {
  id bigint [pk, increment]
  name varchar(100) [not null]
  email varchar(100) [not null]
  password varchar(100) [not null]
  status bool [not null, default: "0"]
  role bigint [ref: > role.id, not null]
}

Table space {
  id bigint [pk, increment]
  name varchar(100) [not null]
  status bool [not null, default: "0"]
  color char(7) [default: "#f5f5f5"]
  user bigint [ref: > user.id, not null]
}

Table column {
  id bigint [pk, increment]
  name varchar(100) [not null]
  status bool [not null, default: "0"]
  color char(7) [default: "#f5f5f5"]
  description varchar(250)
  space bigint [ref: > space.id, not null]
}

Table task {
  id bigint [pk, increment]
  name varchar(100) [not null]
  status bool [not null, default: "0"]
  color char(7) [default: "#f5f5f5"]
  description varchar(250)
  column bigint [ref: > column.id, not null]
}
```
