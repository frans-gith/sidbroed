
import sqlite3
import shutil
from datetime import datetime

target = r"database\database.sqlite"
source = r"C:\Users\Lenovo\SIPENA\database\database.sqlite"

backup = target.replace(
    ".sqlite", "-backup-" + datetime.now().strftime("%Y%m%d-%H%M%S") + ".sqlite"
)
shutil.copy2(target, backup)
print("Backup dibuat:", backup)

db = sqlite3.connect(target)
db.execute("PRAGMA foreign_keys=OFF")
db.execute("ATTACH DATABASE ? AS src", (source,))

tables = [
    "users", "academic_years", "class_rooms", "subjects",
    "teachers", "semesters", "students", "teacher_subjects",
    "schedules", "attendances", "grades", "announcements",
    "student_class_histories", "school_events",
    "account_imports", "activity_logs"
]

try:
    db.execute("BEGIN")

    for table in tables:
        exists = db.execute(
            "SELECT 1 FROM main.sqlite_master WHERE type='table' AND name=?",
            (table,)
        ).fetchone()

        if exists and db.execute(
            f'SELECT COUNT(*) FROM main."{table}"'
        ).fetchone()[0] > 0:
            raise Exception(f"Tabel {table} sudah berisi data. Import dibatalkan.")

    for table in tables:
        if not db.execute(
            "SELECT 1 FROM main.sqlite_master WHERE type='table' AND name=?",
            (table,)
        ).fetchone():
            continue

        if not db.execute(
            "SELECT 1 FROM src.sqlite_master WHERE type='table' AND name=?",
            (table,)
        ).fetchone():
            continue

        target_info = db.execute(
            f'PRAGMA main.table_info("{table}")'
        ).fetchall()

        source_cols = {
            r[1] for r in db.execute(
                f'PRAGMA src.table_info("{table}")'
            )
        }

        cols = [r[1] for r in target_info if r[1] in source_cols]
        expressions = [f's."{c}"' for c in cols]

        # Konversi tingkat kelas SIPENA ke grade_level SIDBROED
        if table == "class_rooms" and "grade_level" not in cols:
            cols.append("grade_level")
            expressions.append("""
                CASE
                    WHEN UPPER(TRIM(s.name)) LIKE 'XII%' THEN 12
                    WHEN UPPER(TRIM(s.name)) LIKE 'XI%' THEN 11
                    WHEN UPPER(TRIM(s.name)) LIKE 'X%' THEN 10
                    ELSE 10
                END
            """)

        if not cols:
            continue

        column_list = ",".join(f'"{c}"' for c in cols)
        select_list = ",".join(expressions)

        db.execute(
            f'INSERT INTO main."{table}" ({column_list}) '
            f'SELECT {select_list} FROM src."{table}" AS s'
        )

        count = db.execute(
            f'SELECT COUNT(*) FROM main."{table}"'
        ).fetchone()[0]

        print(f"{table}: {count} data")

    db.commit()
    print("\nPEMULIHAN SELESAI!")

except Exception as e:
    db.rollback()
    print("\nIMPORT DIBATALKAN:", e)
    print("Database tetap aman.")

finally:
    db.close()
