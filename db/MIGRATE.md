Run the migration to add author verification columns

1) Open phpMyAdmin or connect with MySQL client to the `news-portal` database.
2) Run the SQL in `db/migrations/001_add_author_verification.sql`.

Example using MySQL CLI:

```sql
SOURCE db/migrations/001_add_author_verification.sql;
```

Backup your DB before running migrations.
