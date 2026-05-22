# MediSync Entity Relationship Diagram

## Mermaid ER Diagram

```mermaid
erDiagram
    USERS ||--o| PATIENTS : "has profile"
    USERS ||--o| DOCTORS : "has profile"
    USERS ||--o{ NOTIFICATIONS : receives

    DOCTORS ||--o{ DOCTOR_SCHEDULES : has
    DOCTORS ||--o{ APPOINTMENTS : receives
    PATIENTS ||--o{ APPOINTMENTS : books

    APPOINTMENTS ||--o| PRESCRIPTIONS : may_have
    APPOINTMENTS ||--o{ PAYMENTS : generates

    DOCTORS ||--o{ PRESCRIPTIONS : writes
    PATIENTS ||--o{ PRESCRIPTIONS : receives
    PATIENTS ||--o{ REPORTS : uploads

    USERS {
        int id PK
        string email UK
        string password
        enum role
        string full_name
        string phone
        string profile_image
        datetime created_at
    }

    PATIENTS {
        int id PK
        int user_id FK
        date date_of_birth
        enum gender
        string blood_group
        text address
    }

    DOCTORS {
        int id PK
        int user_id FK
        string specialization
        string qualification
        decimal consultation_fee
        boolean is_available
    }

    APPOINTMENTS {
        int id PK
        int patient_id FK
        int doctor_id FK
        date appointment_date
        time appointment_time
        enum status
        decimal fee
    }

    PRESCRIPTIONS {
        int id PK
        int appointment_id FK
        int doctor_id FK
        int patient_id FK
        text diagnosis
        text medicines
        string file_path
    }

    REPORTS {
        int id PK
        int patient_id FK
        string title
        string file_path
    }

    PAYMENTS {
        int id PK
        int appointment_id FK
        int patient_id FK
        decimal amount
        enum status
    }

    NOTIFICATIONS {
        int id PK
        int user_id FK
        string title
        text message
        boolean is_read
    }

    DOCTOR_SCHEDULES {
        int id PK
        int doctor_id FK
        enum day_of_week
        time start_time
        time end_time
    }
```

## Relationships Summary

| Parent | Child | Relationship |
|--------|-------|--------------|
| users | patients | 1:1 |
| users | doctors | 1:1 |
| users | notifications | 1:N |
| doctors | doctor_schedules | 1:N |
| patients | appointments | 1:N |
| doctors | appointments | 1:N |
| appointments | prescriptions | 1:0..1 |
| appointments | payments | 1:N |
| patients | reports | 1:N |
| patients | prescriptions | 1:N |

## Normalization

- **3NF** applied: user authentication separated from role-specific profiles
- Foreign keys with `ON DELETE CASCADE` for dependent records
- Unique constraints on email and doctor schedule per day
