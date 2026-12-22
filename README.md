# Projeto Trello em Laravel e React

## Comandos 
- Subir Laravel
```bash
./vendor/bin/sail up -d
```
- Desligar container
```bash
./vendor/bin/sail down
```
- Subir React
```bash
./vendor/bin/sail npm run dev
```
- Verificar estado das migrations
```bash
./vendor/bin/sail artisan migrate:status
```
- Executar migrations pendentes
```bash
./vendor/bin/sail artisan migrate
```
- (Opcional) Executar seeders
```bash
./vendor/bin/sail artisan mirgate --seed
```
- Recriar banco (desenvolvimento)
```bash
./vendor/bin/sail artisan migrate:fresh
```

## Esquema do banco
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