# PayrollTeamApp — Εκπαιδευτική Έκδοση (SAEK)

Ελαφρύ αντίγραφο της εφαρμογής για εκπαιδευτικούς λόγους.
Διατηρεί το ίδιο γραφικό περιβάλλον, με ενεργή **μόνο την είσοδο/έξοδο χρηστών** και τη **βάση δεδομένων χρηστών** (`MySQL` — βάση `saek_users` στο phpMyAdmin). Όλες οι υπόλοιπες λειτουργίες είναι απενεργοποιημένες.

## Δομή
- `login.html`, `dashboard.html`, κ.λπ. — Το γραφικό περιβάλλον (`css/`, `images/`, `js/`)
- `api/index.php` — Ελαφρύ PHP API (ενεργά: `/auth/login`, `/auth/me`, `/auth/logout`, `/auth/refresh`)
- `database/db.php` — Σύνδεση MySQL και αυτόματη δημιουργία της βάσης `saek_users` με τον πίνακα `users`
- `database/users.sql` — Το SQL σχήμα της βάσης `saek_users` για αναφορά

## Δοκιμαστικοί Χρήστες
| Email | Κωδικός | Ρόλος |
| :--- | :--- | :--- |
| `admin@saek-demo.gr` | `Admin1234` | `ADMIN` |
| `client@saek-demo.gr` | `Client1234` | `CLIENT` |
| `student@saek-demo.gr` | `Student1234` | `CLIENT` |

## Εκτέλεση
1. **Μέσω Laragon (Apache):** Ανοίξτε στον browser `http://localhost/PayrollTeamApp/saek/`
2. **Μέσω PHP built-in server:** Εκτελέστε μέσα στον φάκελο `saek`:
   ```bash
   php -S localhost:8080
   ```
   και ανοίξτε `http://localhost:8080/login.html`.
