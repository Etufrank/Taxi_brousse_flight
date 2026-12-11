rm -f database/database.sqlite
sqlite3 database/database.sqlite < database/schema.sql
sqlite3 database/database.sqlite < database/seed.sql