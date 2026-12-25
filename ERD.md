# Tazhib database ERD

```mermaid
erDiagram
    PERIODS ||--o{ PERIOD_TRANSLATIONS : has
    PERIODS ||--o{ ARTWORKS : categorizes
    ARTWORKS ||--o{ ARTWORK_TRANSLATIONS : has
    ARTWORKS ||--o{ ARTWORK_IMAGES : contains
    USERS ||--o{ USER_FAVORITES : saves
    ARTWORKS ||--o{ USER_FAVORITES : is_saved_as
    USERS o|--o{ PAGE_VIEWS : generates

    PERIODS {
      int id PK
      varchar name UK
      int sort_order
    }
    PERIOD_TRANSLATIONS {
      int id PK
      int period_id FK
      char language_code
      varchar name
      text description
    }
    ARTWORKS {
      int id PK
      int period_id FK
      varchar title
      text description
      varchar image_path
      boolean is_published
      timestamp created_at
    }
    ARTWORK_TRANSLATIONS {
      int id PK
      int artwork_id FK
      char language_code
      varchar title
      text description
    }
    ARTWORK_IMAGES {
      int id PK
      int artwork_id FK
      varchar image_path
      int sort_order
    }
    USERS {
      int id PK
      varchar display_name
      varchar email UK
      varchar password_hash
      timestamp created_at
      timestamp last_login_at
      boolean is_active
    }
    USER_FAVORITES {
      int user_id PK, FK
      int artwork_id PK, FK
      timestamp created_at
    }
    PAGE_VIEWS {
      bigint id PK
      varchar page_path
      int user_id FK
      timestamp viewed_at
    }
    ADMIN_USERS {
      int id PK
      varchar username UK
      varchar password_hash
    }
    LOGIN_ATTEMPTS {
      bigint id PK
      char ip_hash
      timestamp attempted_at
    }
```

`PAGE_VIEWS.user_id` is nullable so visits by signed-out visitors can be counted without storing their IP address. `USER_FAVORITES` uses a composite primary key to prevent duplicate favourites by the same account.
