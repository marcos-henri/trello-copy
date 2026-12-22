# Projeto Trello em Laravel e React

## Comandos 
### Container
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

### Banco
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

### Criar arquivos
- Criar controller
```bash
./vendor/bin/sail artisan make:controller Api/BoardController --api
```
- Criar request
```bash
./vendor/bin/sail artisan make:request StoreBoardRequest
```
- Criar resource
```bash
./vendor/bin/sail artisan make:resource BoardResource
```
- Criar resource
```bash
./vendor/bin/sail artisan make:class Services/BoardService
```

### Utilitários
- Lista rotas
```bash
./vendor/bin/sail artisan route:list --path=api
```
