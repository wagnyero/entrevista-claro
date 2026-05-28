## API - Controle de Pedidos e Produtos

Temos como objetivo expor endpoints para que seja possível realizar um controle de pedidos e produtos, onde 
o ponto principal é não permitir que um produto seja comercializado se não houver estoque o suficiente.

Alguns requisitos:

- Usuários podem comprar produtos 
- Produtos pertencem a categorias
- Pedidos são compostos por itens
- Cada item reduz o estoque do produto 
- O sistema calcula o total do pedido automaticamente

# Fluxo do Pedido

````markdown id="1ebdyh"
## Fluxo do Pedido

```text
+-------------------------+
| Usuário cria pedido     |
+-------------------------+
              |
              v
+-------------------------+
| Adiciona itens          |
+-------------------------+
              |
              v
+-------------------------+
| Sistema valida estoque  |
+-------------------------+
              |
              v
+-------------------------+
| Sistema reduz estoque   |
+-------------------------+
              |
              v
+-------------------------------+
| Sistema calcula subtotais     |
+-------------------------------+
              |
              v
+-----------------------------------+
| Sistema calcula total do pedido   |
+-----------------------------------+
```
````

## MER

```markdown
    User {
        bigint id PK
        string name
        string email
        timestamp created_at
        timestamp updated_at
    }

    Category {
        bigint id PK
        string name
        timestamp created_at
        timestamp updated_at
    }

    Product {
        bigint id PK
        string name
        decimal price
        int stock
        bigint category_id FK
        timestamp created_at
        timestamp updated_at
    }

    Order {
        bigint id PK
        bigint user_id FK
        decimal total
        timestamp created_at
        timestamp updated_at
    }

    OrderItem {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        decimal price
        timestamp created_at
        timestamp updated_at
    }
```